<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatbotRequest;
use App\Services\ChatbotService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Chatbot AI situs korporat dan toko. Jawaban dikirim bertahap, satu objek JSON
 * per baris (lihat ChatbotService::alirkan()).
 */
class ChatbotController extends Controller
{
    public function __invoke(ChatbotRequest $request, ChatbotService $chatbot): StreamedResponse|JsonResponse
    {
        if (! $chatbot->siap()) {
            return $this->tolak('gangguan', 'Asisten sedang tidak tersedia. Silakan hubungi kami lewat WhatsApp.', 503);
        }

        $tempat = $chatbot->ambilTempat();

        if ($tempat === null) {
            return $this->tolak('sibuk', 'Asisten sedang melayani banyak pengunjung. Coba lagi sebentar lagi atau chat lewat WhatsApp.', 503);
        }

        try {
            $habis = $chatbot->catatPertanyaan($chatbot::hashPengunjung($request));
        } catch (LockTimeoutException) {
            $tempat->release();

            return $this->tolak('sibuk', 'Asisten sedang melayani banyak pengunjung. Coba lagi sebentar lagi atau chat lewat WhatsApp.', 503);
        }

        if ($habis !== null) {
            $tempat->release();

            return $this->tolak('batas_harian', $habis === 'pengunjung'
                ? 'Anda sudah mencapai batas pertanyaan hari ini. Silakan lanjutkan lewat WhatsApp.'
                : 'Asisten sudah mencapai batas pertanyaan hari ini. Silakan lanjutkan lewat WhatsApp.', 429);
        }

        $pesan = $request->pesan();

        return response()->stream(fn () => yield from $chatbot->alirkan($pesan, $tempat), 200, [
            'Content-Type' => 'application/x-ndjson; charset=utf-8',
            'Cache-Control' => 'no-cache, no-store, no-transform',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function tolak(string $kode, string $pesan, int $status): JsonResponse
    {
        return response()->json(['error' => $kode, 'message' => $pesan], $status);
    }
}
