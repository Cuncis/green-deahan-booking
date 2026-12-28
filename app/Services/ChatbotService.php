<?php

namespace App\Services;

use Anthropic\Core\Exceptions\APIStatusException;
use App\Models\Tenant;
use Generator;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Chatbot situs korporat: menyusun instruksi dari config/chatbot_fakta.php,
 * menghitung batas pemakaian, dan meneruskan jawaban ClaudeService ke browser.
 * Tidak membaca data pesanan, pelanggan, booking, atau tenant, dan tidak pernah
 * menulis isi percakapan ke log.
 */
class ChatbotService
{
    private const ZONA_WAKTU = 'Asia/Jakarta';

    public function __construct(private ClaudeService $claude, private PaketSistemBookingService $paket) {}

    /**
     * Pengunjung dikenali lewat hash yang berganti tiap hari, sama seperti
     * CatatKunjungan. IP tidak pernah disimpan.
     */
    public static function hashPengunjung(Request $request): string
    {
        return hash('sha256', implode('|', [
            'chatbot',
            $request->ip(),
            (string) $request->userAgent(),
            now(self::ZONA_WAKTU)->toDateString(),
            config('app.key'),
        ]));
    }

    public function siap(): bool
    {
        return $this->claude->aktif();
    }

    /**
     * Ambil satu tempat jawaban. Null kalau semua sedang dipakai. Kunci lepas
     * sendiri setelah batas waktu, jadi proses yang mati tidak menahan tempat.
     */
    public function ambilTempat(): ?Lock
    {
        for ($nomor = 1; $nomor <= (int) config('chatbot.maks_bersamaan'); $nomor++) {
            $kunci = Cache::lock('chatbot_tempat:'.$nomor, $this->batasProses());

            if ($kunci->get()) {
                return $kunci;
            }
        }

        return null;
    }

    /**
     * Hitung satu pertanyaan. Pemeriksaan dan penambahan ada di dalam satu kunci
     * supaya permintaan yang datang bersamaan tidak bisa melewati batas.
     *
     * @return 'pengunjung'|'situs'|null batas yang sudah habis, null kalau boleh lanjut
     *
     * @throws LockTimeoutException
     */
    public function catatPertanyaan(string $pengunjung): ?string
    {
        return Cache::lock('chatbot_hitung', 5)->block(3, function () use ($pengunjung): ?string {
            $hari = now(self::ZONA_WAKTU);
            $kunciPengunjung = 'chatbot_pengunjung:'.$hari->toDateString().':'.$pengunjung;
            $kunciSitus = 'chatbot_situs:'.$hari->toDateString();

            if ((int) Cache::get($kunciPengunjung, 0) >= (int) config('chatbot.per_hari_pengunjung')) {
                return 'pengunjung';
            }

            if ((int) Cache::get($kunciSitus, 0) >= (int) config('chatbot.per_hari_situs')) {
                return 'situs';
            }

            foreach ([$kunciPengunjung, $kunciSitus] as $kunci) {
                // Bukan Cache::increment(): di SQLite transaksi baca lalu tulisnya langsung
                // gagal "database is locked" kalau proses lain (misalnya antrean) sedang menulis.
                Cache::put($kunci, (int) Cache::get($kunci, 0) + 1, $hari->copy()->endOfDay()->addHour());
            }

            return null;
        });
    }

    /**
     * Baris JSON untuk browser: {"t":"teks"}, {"done":true}, atau {"error":"kode"}.
     * Baris kosong hanya memancing PHP mengetahui pengunjung sudah pergi.
     *
     * @param  array<int, array{role: string, content: string}>  $pesan
     * @return Generator<int, string>
     */
    public function alirkan(array $pesan, Lock $tempat): Generator
    {
        // Tanpa ini PHP mati mendadak saat pengunjung menekan Stop, sebelum
        // sambungan ke API ditutup dan tempatnya dilepas.
        ignore_user_abort(true);
        set_time_limit($this->batasProses());

        $mulai = microtime(true);
        $adaTeks = false;

        try {
            yield "\n";

            foreach ($this->claude->jawab($this->instruksi(), $pesan) as $potongan) {
                if (connection_aborted()) {
                    return;
                }

                if ($potongan['jenis'] === 'selesai') {
                    yield $this->baris($this->penutup($potongan['isi'], $adaTeks));

                    return;
                }

                if (microtime(true) - $mulai > (int) config('chatbot.batas_waktu')) {
                    Log::warning('Chatbot: jawaban melewati batas waktu');

                    yield $this->baris(['error' => 'terpotong']);

                    return;
                }

                if ($potongan['jenis'] === 'teks' && $potongan['isi'] !== '') {
                    $adaTeks = true;

                    yield $this->baris(['t' => $potongan['isi']]);

                    continue;
                }

                yield "\n";
            }

            yield $this->baris(['error' => 'terpotong']);
        } catch (Throwable $galat) {
            $this->catatGalat($galat);

            yield $this->baris(['error' => $adaTeks ? 'terpotong' : 'gangguan']);
        } finally {
            $tempat->release();
        }
    }

    /**
     * Instruksi lengkap untuk model. Harus selalu sama persis selama konfigurasi
     * tidak berubah (jangan masukkan jam atau data pengunjung), supaya cache
     * prompt terpakai.
     */
    public function instruksi(): string
    {
        $toko = (bool) config('toko.publik');
        $sistemBooking = (bool) config('situs.sistem_booking_publik');

        return implode("\n", [
            config('chatbot_fakta.aturan'),
            config($toko ? 'chatbot_fakta.aturan_toko_buka' : 'chatbot_fakta.aturan_toko_tutup'),
            config($sistemBooking ? 'chatbot_fakta.aturan_sistem_booking_buka' : 'chatbot_fakta.aturan_sistem_booking_tutup'),
            '',
            'FAKTA',
            '',
            config('chatbot_fakta.fakta'),
            '',
            ...$this->kalkulator(),
            ...($toko ? ['', config('chatbot_fakta.fakta_toko')] : []),
            ...($sistemBooking ? ['', config('chatbot_fakta.fakta_sistem_booking'), ...$this->hargaPaket()] : []),
        ]);
    }

    /**
     * Rumus yang sama dengan kalkulator balik modal di halaman utama
     * (KalkulatorSec.tsx), dihitung di sini supaya model tidak menghitung sendiri.
     *
     * @return array<int, string>
     */
    private function kalkulator(): array
    {
        /** @var array{jam_per_hari: int, operasional_persen: int, hari_per_bulan: int, lapangan: array<string, array{biaya: int, sewa: int}>} $kalkulator */
        $kalkulator = config('chatbot_fakta.kalkulator');

        $baris = [
            'KALKULATOR (perkiraan, sama dengan kalkulator di greendeahan.com/#kalkulator)',
            sprintf(
                '- Asumsi: terisi %d jam per hari, %d hari per bulan, biaya operasional %d%% dari pendapatan (listrik, gaji penjaga, sewa lahan, perawatan). Biaya bangun belum termasuk membeli tanah.',
                $kalkulator['jam_per_hari'],
                $kalkulator['hari_per_bulan'],
                $kalkulator['operasional_persen'],
            ),
        ];

        foreach ($kalkulator['lapangan'] as $jenis => $angka) {
            $laba = intdiv($angka['sewa'] * $kalkulator['jam_per_hari'] * $kalkulator['hari_per_bulan'] * (100 - $kalkulator['operasional_persen']), 100);

            $baris[] = sprintf(
                '- %s: biaya bangun sekitar %s per lapangan, sewa %s per jam, laba bersih sekitar %s per bulan per lapangan, balik modal sekitar %d bulan.',
                $jenis,
                $this->rupiah($angka['biaya']),
                $this->rupiah($angka['sewa']),
                $this->rupiah($laba),
                (int) ceil($angka['biaya'] / $laba),
            );
        }

        return [
            ...$baris,
            '- Balik modal tidak berubah karena jumlah lapangan, tapi berubah kalau harga sewa, jam terisi, atau biaya operasionalnya beda. Untuk asumsi lain, arahkan ke greendeahan.com/#kalkulator.',
        ];
    }

    /**
     * @return array<int, string>
     */
    private function hargaPaket(): array
    {
        return array_map(fn (array $paket): string => sprintf(
            '- Harga paket %s: %s per tahun, %s. Perpanjangan tahun berikutnya %s per tahun.',
            $paket['nama'],
            $this->rupiah($paket['harga']),
            $paket['batasLapangan'] === null ? 'tanpa batas jumlah lapangan' : 'sampai '.$paket['batasLapangan'].' lapangan',
            $this->rupiah(Tenant::hitungHargaPerpanjangan($paket['kunci'])),
        ), $this->paket->semua());
    }

    private function rupiah(int $jumlah): string
    {
        return 'Rp'.number_format($jumlah, 0, ',', '.');
    }

    /**
     * @return array{done: true}|array{error: string}
     */
    private function penutup(?string $alasan, bool $adaTeks): array
    {
        if ($alasan === 'refusal') {
            Log::info('Chatbot: model menolak menjawab');

            return ['error' => 'ditolak'];
        }

        if (in_array($alasan, ['end_turn', 'stop_sequence'], true) && $adaTeks) {
            return ['done' => true];
        }

        Log::warning('Chatbot: jawaban tidak lengkap', ['alasan' => $alasan]);

        return ['error' => $adaTeks ? 'terpotong' : 'gangguan'];
    }

    /**
     * Pesan galat SDK bisa memuat potongan permintaan, jadi yang dicatat hanya
     * jenis dan statusnya.
     */
    private function catatGalat(Throwable $galat): void
    {
        Log::error('Chatbot: gagal menghubungi AI', array_filter([
            'jenis' => $galat::class,
            'status' => $galat instanceof APIStatusException ? $galat->status : null,
            'tipe' => $galat instanceof APIStatusException ? $galat->getType() : null,
            'permintaan' => $galat instanceof APIStatusException ? $galat->getRequestID() : null,
        ]));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function baris(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR)."\n";
    }

    private function batasProses(): int
    {
        return (int) config('chatbot.batas_waktu') + 2 * (int) config('chatbot.batas_waktu_sambung') + 10;
    }
}
