<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Validator;

/**
 * Riwayat percakapan dari browser. Hanya pesan "user" dan "assistant" yang
 * diterima; instruksi sistem selalu disusun di server (ChatbotService).
 */
class ChatbotRequest extends FormRequest
{
    public function authorize(): bool
    {
        abort_unless((bool) config('chatbot.aktif'), 404);

        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'pesan' => ['bail', 'required', 'list', 'max:'.(2 * (int) config('chatbot.maks_pertanyaan'))],
            'pesan.*' => ['array:role,content'],
            'pesan.*.role' => ['required', 'string', 'in:user,assistant'],
            'pesan.*.content' => ['bail', 'required', 'string', $this->batasPertanyaan(...)],
        ];
    }

    /**
     * @return array<int, Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $pesan = collect($this->input('pesan'));

                if ($pesan->first()['role'] !== 'user' || $pesan->last()['role'] !== 'user') {
                    $validator->errors()->add('pesan', 'Percakapan tidak valid. Silakan mulai chat baru.');
                }

                if ($pesan->where('role', 'user')->count() > (int) config('chatbot.maks_pertanyaan')
                    || $pesan->sum(fn (array $satu): int => mb_strlen($satu['content'])) > (int) config('chatbot.maks_karakter_riwayat')) {
                    $validator->errors()->add('pesan', 'Percakapan ini sudah terlalu panjang. Silakan mulai chat baru.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $tidakValid = 'Percakapan tidak valid. Silakan mulai chat baru.';

        return [
            'pesan.required' => $tidakValid,
            'pesan.list' => $tidakValid,
            'pesan.max' => 'Percakapan ini sudah terlalu panjang. Silakan mulai chat baru.',
            'pesan.*.content.required' => 'Tulis pertanyaan Anda dulu.',
            'pesan.*.content.string' => $tidakValid,
            'pesan.*.array' => $tidakValid,
            'pesan.*.role.required' => $tidakValid,
            'pesan.*.role.string' => $tidakValid,
            'pesan.*.role.in' => $tidakValid,
        ];
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    public function pesan(): array
    {
        return array_map(
            fn (array $satu): array => ['role' => $satu['role'], 'content' => $satu['content']],
            $this->validated('pesan'),
        );
    }

    /**
     * Galat validasi di luar api/* biasanya berupa redirect, padahal chat
     * memanggil lewat fetch dan butuh JSON.
     */
    protected function failedValidation(ValidatorContract $validator): never
    {
        throw new HttpResponseException(response()->json([
            'error' => 'tidak_valid',
            'message' => $validator->errors()->first(),
        ], 422));
    }

    private function batasPertanyaan(string $atribut, mixed $nilai, Closure $gagal): void
    {
        $maks = (int) config('chatbot.maks_karakter');

        if ($this->input(str_replace('.content', '.role', $atribut)) === 'user' && mb_strlen($nilai) > $maks) {
            $gagal('Pertanyaan maksimal '.$maks.' karakter.');
        }
    }
}
