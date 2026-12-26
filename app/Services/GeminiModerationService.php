<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class GeminiModerationService
{
    public function isContentSafe(?string $name, ?string $bio, ?string $absen, ?string $kelas, ?UploadedFile $avatar = null): array
    {
       $api = config('servicses.gemini.api_key');    
     
       $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
       

            $parts = [];

        // Instruksi (Prompt) agar Gemini menjawab dalam format JSON yang pasti
        $prompt = "Periksa apakah teks bio atau gambar foto profil ini mengandung kata-kata kasar, umpatan, ujaran kebencian, atau konten tidak pantas untuk lingkungan sekolah. "
                . "Teks bio: \"" . ($bio ?? 'Kosong') . "\". "
                . "Balas HANYA dengan format JSON valid tanpa markdown seperti ini: {\"is_safe\": true/false, \"reason\": \"alasan singkat dalam bahasa Indonesia jika tidak aman\"}";

        $parts[] = ['text' =>$prompt];

        // Jika user meng-upload foto profil baru, ikutkan gambarnya ke Gemini
          if ($avatar) {
           
            $imageData = base64_encode(file_get_contents($avatar->getRealPath()));
             $parts[] = [
        'inline_data' => [
            'mime_type' => $avatar->getMimeType(),
            'data' => $imageData,
        ],
        ];
          
        }

          $response = Http::withHeaders([
      'x-goog-api-key' => $api,
       ])->post($url, [
      'contents' => [
          ['parts' => $parts],
      ],
    ]);

        if ($response->failed()) {
            // Jika API gagal dihubungi, Anda bisa memilih menolak atau meloloskan sementara
            return ['is_safe' => true, 'reason' => ''];
        }

        $resultText = $response->json('candidates.0.content.parts.0.text', '{"is_safe": true}');
        // Bersihkan format markdown ```json jika ada
        $cleanJson = trim(str_replace(['```json', '```'], '', $resultText));
        
        return json_decode($cleanJson, true) ?? ['is_safe' => true, 'reason' => ''];
    }
    
}

