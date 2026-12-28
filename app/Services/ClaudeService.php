<?php

namespace App\Services;

use Anthropic\Beta\Messages\BetaRawContentBlockDeltaEvent;
use Anthropic\Beta\Messages\BetaRawMessageDeltaEvent;
use Anthropic\Beta\Messages\BetaTextDelta;
use Anthropic\Client;
use Generator;

/**
 * Pembungkus SDK Anthropic untuk chatbot, satu-satunya kelas yang memanggil API
 * Claude. Di test, kelas ini diganti tiruan karena permintaan SDK tidak lewat
 * Http::fake(). API key hanya dibaca dari konfigurasi.
 */
class ClaudeService
{
    public function aktif(): bool
    {
        return trim((string) config('chatbot.api_key')) !== '';
    }

    /**
     * Jawaban sepotong demi sepotong. "detak" dikirim untuk kejadian tanpa teks
     * (ping, berpikir) supaya pemanggil sempat memeriksa apakah pengunjung masih
     * tersambung. "selesai" membawa stop_reason. Kalau pemanggil berhenti
     * membaca, sambungan ke API langsung ditutup.
     *
     * Kalau model menolak karena kebijakan keamanan, server Anthropic mencoba
     * model cadangan bawaannya (fallbacks) di permintaan yang sama.
     *
     * @param  array<int, array{role: string, content: string}>  $pesan
     * @return Generator<int, array{jenis: 'teks'|'detak'|'selesai', isi: string|null}>
     */
    public function jawab(string $instruksi, array $pesan): Generator
    {
        $klien = new Client(
            apiKey: (string) config('chatbot.api_key'),
            requestOptions: [
                'timeout' => (float) config('chatbot.batas_waktu_sambung'),
                'streamIdleTimeout' => (float) config('chatbot.batas_waktu_sambung'),
                'maxRetries' => 1,
            ],
            openTelemetry: false,
        );

        $aliran = $klien->beta->messages->createStream(
            maxTokens: (int) config('chatbot.maks_token'),
            messages: $pesan,
            model: (string) config('chatbot.model'),
            // Penanda pertama menyimpan instruksi untuk semua pengunjung, penanda
            // otomatis menyimpan percakapan yang sedang berjalan.
            cacheControl: ['type' => 'ephemeral'],
            fallbacks: 'default',
            outputConfig: ['effort' => (string) config('chatbot.effort')],
            system: [['type' => 'text', 'text' => $instruksi, 'cacheControl' => ['type' => 'ephemeral']]],
            betas: ['server-side-fallback-2026-07-01'],
        );

        $alasan = null;

        try {
            foreach ($aliran as $kejadian) {
                if ($kejadian instanceof BetaRawContentBlockDeltaEvent && $kejadian->delta instanceof BetaTextDelta) {
                    yield ['jenis' => 'teks', 'isi' => $kejadian->delta->text];

                    continue;
                }

                if ($kejadian instanceof BetaRawMessageDeltaEvent) {
                    $alasan = $kejadian->delta->stopReason ?? $alasan;
                }

                yield ['jenis' => 'detak', 'isi' => null];
            }
        } finally {
            $aliran->close();
        }

        yield ['jenis' => 'selesai', 'isi' => $alasan];
    }
}
