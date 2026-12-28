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

        $model = (string) config('chatbot.model');

        $aliran = $klien->beta->messages->createStream(
            ...$this->cadangan($model),
            maxTokens: (int) config('chatbot.maks_token'),
            messages: $pesan,
            model: $model,
            // Penanda pertama menyimpan instruksi untuk semua pengunjung, penanda
            // otomatis menyimpan percakapan yang sedang berjalan.
            cacheControl: ['type' => 'ephemeral'],
            outputConfig: ['effort' => (string) config('chatbot.effort')],
            system: [['type' => 'text', 'text' => $instruksi, 'cacheControl' => ['type' => 'ephemeral']]],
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

    /**
     * Kalau model menolak karena kebijakan keamanan, server Anthropic mencoba
     * model cadangan di permintaan yang sama. Haiku tidak punya cadangan, jadi
     * penolakannya langsung ditampilkan sebagai pesan sopan.
     *
     * @return array{fallbacks?: 'default', betas?: array<int, string>}
     */
    public function cadangan(string $model): array
    {
        return str_contains($model, 'haiku')
            ? []
            : ['fallbacks' => 'default', 'betas' => ['server-side-fallback-2026-07-01']];
    }
}
