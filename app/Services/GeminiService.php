<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    private string $apiKey;
    private string $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    public function generateSalesPage(array $data): string
    {
        $prompt = $this->buildPrompt($data);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->withoutVerifying() // Bypass SSL issues locally on Windows
          ->timeout(60)
          ->post($this->apiUrl . '?key=' . $this->apiKey, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'maxOutputTokens' => 4000,
                'temperature'     => 0.8,
            ]
        ]);

        if (!$response->successful()) {
            throw new \Exception('Gemini API error: ' . $response->body());
        }

        $content = $response->json('candidates.0.content.parts.0.text');

        if (!$content) {
            throw new \Exception('Gemini tidak mengembalikan konten.');
        }

        // Safer content cleaning
        $content = trim($content);
        
        // Extract HTML if wrapped in code blocks
        if (preg_match('/```html\s*(.*?)```/is', $content, $matches)) {
            $content = $matches[1];
        } elseif (preg_match('/```\s*(.*?)```/is', $content, $matches)) {
            $content = $matches[1];
        }

        // Final safety: ensure we have only from <html> or <!DOCTYPE to the end
        if (preg_match('/(<!DOCTYPE|<html)[\s\S]*(<\/html>)/i', $content, $matches)) {
            $content = $matches[0];
        }
        
        // Final trim to ensure no stray characters
        $content = trim($content);

        return $content;
    }

    private function buildPrompt(array $data): string
    {
        $toneMap = [
            'professional' => 'profesional, berwibawa, dan terpercaya',
            'casual'       => 'santai, akrab, dan menggunakan bahasa sehari-hari yang sopan',
            'luxury'       => 'mewah, eksklusif, dan elegan',
            'storytelling' => 'bercerita (storytelling), emosional, dan menggugah empati',
        ];

        $toneDesc = $toneMap[$data['tone']] ?? 'profesional';

        $usp = $data['usp'] ?? '-';

        return <<<PROMPT
Anda adalah Pakar Digital Marketing & Copywriter kelas dunia. 
Tugas Anda adalah membuat Full HTML Sales Page yang sangat premium, modern, dan memiliki tingkat konversi tinggi.

DATA PRODUK:
- Nama: {$data['product_name']}
- Harga: {$data['price']}
- Deskripsi: {$data['description']}
- Fitur: {$data['features']}
- Target: {$data['target_audience']}
- USP: {$usp}
- Tone: {$toneDesc}

STRUKTUR HALAMAN (WAJIB ADA):
1. HERO: Headline yang provokatif dan emosional + Sub-headline yang menjanjikan hasil + CTA Button mewah.
2. PROBLEM: Visualisasikan masalah audiens dengan kata-kata yang mendalam.
3. SOLUTION: Perkenalkan produk sebagai "hero" dalam cerita mereka.
4. SOCIAL PROOF: Placeholder 3 testimoni dengan nama dan jabatan profesional.
5. FEATURES: Grid dengan ikon yang relevan dan penjelasan manfaat (bukan sekadar fitur).
6. CLOSING CTA: Urgency/Scarcity + Penawaran terakhir yang sangat menarik.

KRITERIA TEKNIS (SANGAT PENTING):
- HTML5: Doctype lengkap, head, dan body.
- TYPOGRAPHY: Gunakan Google Fonts 'Plus Jakarta Sans' atau 'Inter'.
- DESIGN: Minimalis, mewah, modern, dan 100% Mobile Responsive.
- CSS: Internal CSS dalam <style>. Gunakan gradien halus dan shadow premium.
- GAMBAR: WAJIB gunakan tag `<img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80">` untuk Hero. Pastikan tag <img> ada di dalam kode HTML!
- NO EXTERNAL LIBS: Jangan gunakan Bootstrap/Tailwind CDN. Gunakan Vanilla CSS.
- NO MARKDOWN: Kirimkan kode HTML murni saja.
- BAHASA: Gunakan Bahasa Indonesia yang persuasif sesuai tone.
PROMPT;
    }
}