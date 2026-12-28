import { useCallback, useEffect, useRef, useState } from 'react';

export interface PesanChat {
    id: number;
    peran: 'user' | 'assistant';
    isi: string;
    /** Set when the answer failed or was cut off; such a turn is not sent back as history. */
    galat?: string;
}

export interface BatasChat {
    maksKarakter: number;
    maksPertanyaan: number;
}

type Status = 'siap' | 'menunggu' | 'menjawab';

const KUNCI = 'gd-chatbot';
const JEDA_KATA = 28;
/** The server sends something at least every 20 seconds or gives up, so a longer silence means a dead connection. */
const BATAS_DIAM = 50_000;

const GALAT_UMUM = 'Maaf, asisten sedang mengalami gangguan. Silakan coba lagi atau chat lewat WhatsApp.';

/** Error codes from ChatbotService (streamed after the response has started). */
const PESAN_GALAT: Record<string, string> = {
    ditolak: 'Maaf, saya tidak bisa membantu untuk pertanyaan itu. Silakan tanyakan hal lain atau chat lewat WhatsApp.',
    terpotong: 'Jawaban terputus sebelum selesai. Silakan coba lagi atau chat lewat WhatsApp.',
    gangguan: GALAT_UMUM,
};

/** Kept in memory too, so closing the popup never loses the chat when storage is blocked. */
let ingatan: PesanChat[] | null = null;

function pesanSah(nilai: unknown): nilai is PesanChat {
    const pesan = nilai as PesanChat | null;

    return typeof pesan === 'object' && pesan !== null && typeof pesan.id === 'number' && typeof pesan.isi === 'string' && (pesan.peran === 'user' || pesan.peran === 'assistant');
}

function baca(): PesanChat[] {
    if (ingatan) return ingatan;

    try {
        const data: unknown = JSON.parse(window.sessionStorage.getItem(KUNCI) ?? '[]');

        return Array.isArray(data) ? data.filter(pesanSah) : [];
    } catch {
        return [];
    }
}

function simpan(pesan: PesanChat[]): void {
    ingatan = pesan;

    try {
        window.sessionStorage.setItem(KUNCI, JSON.stringify(pesan));
    } catch {
        // Penyimpanan diblokir atau penuh: chat tetap jalan dari memori.
    }
}

function tokenXsrf(): string {
    const cookie = document.cookie.split('; ').find((satu) => satu.startsWith('XSRF-TOKEN='));

    return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : '';
}

/** Finished question and answer pairs only: failed turns would confuse the model. */
function riwayat(pesan: PesanChat[]): { role: PesanChat['peran']; content: string }[] {
    return pesan.flatMap((satu, urutan) => {
        const jawaban = pesan[urutan + 1];

        return satu.peran === 'user' && jawaban?.peran === 'assistant' && !jawaban.galat && jawaban.isi.trim() !== ''
            ? [
                  { role: 'user' as const, content: satu.isi },
                  { role: 'assistant' as const, content: jawaban.isi },
              ]
            : [];
    });
}

async function pesanDariRespons(respons: Response): Promise<string> {
    if (respons.status === 419) return 'Sesi halaman sudah berakhir. Muat ulang halaman, lalu coba lagi.';

    try {
        const data = (await respons.json()) as { message?: string; error?: string };

        return data.error && data.message ? data.message : GALAT_UMUM;
    } catch {
        return GALAT_UMUM;
    }
}

/** Chat state, the streamed answer, and its word-by-word reveal. */
export function useChatbot(batas: BatasChat) {
    const [pesan, setPesan] = useState<PesanChat[]>(baca);
    const [status, setStatus] = useState<Status>('siap');
    /** Text for screen readers, set once an answer is complete. */
    const [pengumuman, setPengumuman] = useState('');
    const kini = useRef(pesan);
    const batalkan = useRef<(() => void) | null>(null);

    /** `tersimpan` differs only while an answer is running, see `tulisSementara`. */
    const ubah = useCallback((baru: PesanChat[], tersimpan = baru) => {
        kini.current = baru;
        simpan(tersimpan);
        setPesan(baru);
    }, []);

    const jumlahPertanyaan = riwayat(pesan).length / 2;
    const penuh = jumlahPertanyaan >= batas.maksPertanyaan;

    const kirim = useCallback(
        async (teks: string) => {
            const pertanyaan = teks.trim();

            if (pertanyaan === '' || pertanyaan.length > batas.maksKarakter || batalkan.current) return;

            const sebelumnya = kini.current;
            const kiriman = [...riwayat(sebelumnya), { role: 'user' as const, content: pertanyaan }];
            const id = (sebelumnya[sebelumnya.length - 1]?.id ?? 0) + 1;
            const dasar: PesanChat[] = [...sebelumnya, { id, peran: 'user', isi: pertanyaan }];
            const tulis = (isi: string, galat?: string) => ubah([...dasar, { id: id + 1, peran: 'assistant', isi, ...(galat ? { galat } : {}) }]);

            // Stored as interrupted until it is done: the menu links reload the page, which cuts the answer off.
            const tulisSementara = (isi: string) => {
                const jawaban: PesanChat = { id: id + 1, peran: 'assistant', isi };
                ubah(isi === '' ? dasar : [...dasar, jawaban], [...dasar, { ...jawaban, galat: 'Jawaban terhenti karena halaman berganti.' }]);
            };

            const pengendali = new AbortController();
            const tanpaAnimasi = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let diterima = '';
            let tampil = 0;
            let selesaiTampil: (() => void) | null = null;
            let berakhir = false;

            const pewaktuKata = window.setInterval(() => {
                if (tampil < diterima.length) {
                    // One word at a time, faster when the answer is far ahead of the screen.
                    const jumlahKata = tanpaAnimasi ? Infinity : Math.max(1, Math.ceil((diterima.length - tampil) / 120));

                    for (let kata = 0; kata < jumlahKata && tampil < diterima.length; kata++) {
                        const spasi = diterima.slice(tampil + 1).search(/\s/);
                        tampil = spasi === -1 ? diterima.length : tampil + 1 + spasi;
                    }

                    setStatus('menjawab');
                    tulisSementara(diterima.slice(0, tampil));
                } else {
                    selesaiTampil?.();
                }
            }, JEDA_KATA);

            let pewaktuDiam = 0;
            const pantauDiam = () => {
                window.clearTimeout(pewaktuDiam);
                pewaktuDiam = window.setTimeout(() => pengendali.abort('diam'), BATAS_DIAM);
            };

            const akhiri = () => {
                berakhir = true;
                window.clearInterval(pewaktuKata);
                window.clearTimeout(pewaktuDiam);
                batalkan.current = null;
                setStatus('siap');
            };

            const gagal = (keterangan: string, isi = diterima) => {
                akhiri();
                tulis(isi, keterangan);
                setPengumuman(keterangan);
            };

            batalkan.current = () => {
                // Keep what is already on screen as the answer.
                const terlihat = diterima.slice(0, tampil);
                akhiri();
                pengendali.abort();
                tulis(terlihat, terlihat.trim() === '' ? 'Jawaban dihentikan.' : undefined);
            };

            setPengumuman('');
            setStatus('menunggu');
            tulisSementara('');
            pantauDiam();

            try {
                const respons = await fetch('/chatbot', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/x-ndjson, application/json', 'X-XSRF-TOKEN': tokenXsrf() },
                    body: JSON.stringify({ pesan: kiriman }),
                    signal: pengendali.signal,
                });

                if (berakhir) return;

                if (!respons.ok || !respons.body) {
                    const keterangan = await pesanDariRespons(respons);
                    if (!berakhir) gagal(keterangan);

                    return;
                }

                const pembaca = respons.body.getReader();
                const dekoder = new TextDecoder();
                let sisa = '';
                let kode: string | null = 'terpotong';

                baca: for (;;) {
                    const { done, value } = await pembaca.read();
                    if (berakhir) return;
                    if (done) break;

                    pantauDiam();
                    sisa += dekoder.decode(value, { stream: true });
                    const baris = sisa.split('\n');
                    sisa = baris.pop() ?? '';

                    for (const satu of baris) {
                        if (satu.trim() === '') continue;

                        const data = JSON.parse(satu) as { t?: string; done?: boolean; error?: string };

                        if (data.t) diterima += data.t;
                        if (data.done || data.error) {
                            kode = data.error ?? null;
                            break baca;
                        }
                    }
                }

                window.clearTimeout(pewaktuDiam);

                // A refused answer is dropped whole, also when part of it already arrived.
                if (kode === 'ditolak') return gagal(PESAN_GALAT.ditolak, '');

                await new Promise<void>((lanjut) => {
                    selesaiTampil = lanjut;
                });
                if (berakhir) return;
                if (kode) return gagal(PESAN_GALAT[kode] ?? GALAT_UMUM);

                akhiri();
                tulis(diterima);
                setPengumuman(diterima);
            } catch {
                if (berakhir) return;

                gagal(navigator.onLine ? (diterima ? PESAN_GALAT.terpotong : GALAT_UMUM) : 'Anda sedang offline. Periksa koneksi internet, lalu coba lagi.');
            }
        },
        [batas.maksKarakter, ubah],
    );

    const berhenti = useCallback(() => batalkan.current?.(), []);

    const mulaiBaru = useCallback(() => {
        batalkan.current?.();
        ubah([]);
        setPengumuman('');
    }, [ubah]);

    // Closing the popup, or moving to a page without the chat, stops the running answer.
    useEffect(() => () => batalkan.current?.(), []);

    return { pesan, status, penuh, pengumuman, kirim, berhenti, mulaiBaru };
}
