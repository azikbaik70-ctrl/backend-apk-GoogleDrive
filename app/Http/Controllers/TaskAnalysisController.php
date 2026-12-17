<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TaskAnalysisController extends Controller
{
    public function analyzeTask(Request $request)
    {
        $request->validate([
            'task_text' => 'required|string',
        ]);

        // Ambil API Key dari file .env Laravel
        $apiKey = config('services.gemini.api_key');

        // Panggil API Gemini secara internal dari Laravel
        $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => "Analisislah tugas sekolah berikut apakah sesuai: " . $request->task_text]
                    ]
                ]
            ]
        ]);

        $result = $response->json();
        $aiAnalysis = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Gagal menganalisis tugas.';

        return response()->json([
            'status' => 'success',
            'analysis' => $aiAnalysis
        ]);
    }
}