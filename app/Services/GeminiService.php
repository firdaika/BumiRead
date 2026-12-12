<?php

namespace App\Services;

// Http digunakan untuk mengirim permintaan HTTP ke Gemini API.
use Illuminate\Support\Facades\Http;

// RuntimeException digunakan untuk menangani kegagalan komunikasi dengan Gemini.
use RuntimeException;

class GeminiService
{
    /**
     * Mengirim pertanyaan ke Gemini dan mengambil jawaban teksnya.
     *
     * Fungsi ini menjadi penghubung antara Laravel dan Gemini API.
     * API key tetap disimpan di server melalui file .env.
     */
    public function generate(string $prompt): string
    {
        // Mengambil API key dan nama model dari konfigurasi Laravel.
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        // Memastikan API key tersedia sebelum menghubungi Gemini.
        if (!$apiKey || !$model) {
            throw new RuntimeException(
                'Konfigurasi Gemini belum lengkap.'
            );
        }

        // Mengirim permintaan ke Gemini menggunakan Interactions API.
        $response = Http::timeout(30)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
            ->post(
                'https://generativelanguage.googleapis.com/v1beta/interactions',
                [
                    // Menentukan model Gemini yang digunakan.
                    'model' => $model,

                    // Mengirim instruksi dasar agar jawaban sesuai karakter Mikas.
                    'system_instruction' => 'Kamu adalah Mikas, asisten AI BumiRead. Jawab menggunakan bahasa Indonesia yang natural, ramah, dan mudah dipahami. Fokus pada buku, membaca, dan literasi. Jika pertanyaan tidak berkaitan dengan topik tersebut, arahkan pengguna kembali ke topik buku dan literasi.',

                    // Mengirim pertanyaan pengguna ke Gemini.
                    'input' => $prompt,

                    // Tidak menyimpan interaksi sebagai riwayat percakapan di API.
                    'store' => false,
                ]
            );

        // Menghentikan proses jika Gemini mengembalikan HTTP error.
        $response->throw();

        // Mengambil daftar langkah dari respons Gemini.
        $steps = $response->json('steps', []);

        // Mengumpulkan teks jawaban dari langkah model_output.
        $answer = '';

        foreach ($steps as $step) {
            if (($step['type'] ?? null) !== 'model_output') {
                continue;
            }

            foreach (($step['content'] ?? []) as $content) {
                if (($content['type'] ?? null) === 'text') {
                    $answer .= $content['text'] ?? '';
                }
            }
        }

        // Memastikan Gemini benar-benar memberikan jawaban.
        if (trim($answer) === '') {
            throw new RuntimeException(
                'Gemini tidak memberikan jawaban teks.'
            );
        }

        return trim($answer);
    }
}
