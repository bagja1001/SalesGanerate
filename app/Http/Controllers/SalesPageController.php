<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class SalesPageController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    // =====================
    // DASHBOARD - Daftar semua halaman user
    // =====================
    public function index(Request $request)
    {
        $query = SalesPage::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        // Fitur search
        if ($request->filled('search')) {
            $query->where('product_name', 'like', '%' . $request->search . '%');
        }

        $pages = $query->paginate(9);

        return view('dashboard', compact('pages'));
    }

    // =====================
    // FORM GENERATE
    // =====================
    public function create()
    {
        return view('generate');
    }

    // =====================
    // PROSES GENERATE (kirim ke Claude AI)
    // =====================
    public function generate(Request $request)
    {
        $request->validate([
            'product_name'   => 'required|string|max:150',
            'description'    => 'required|string',
            'features'       => 'required|string',
            'target_audience'=> 'required|string|max:200',
            'price'          => 'required|string|max:100',
            'usp'            => 'nullable|string|max:500',
            'tone'            => 'required|in:professional,casual,luxury,energetic,minimalist,storytelling',
        ], [
            'product_name.required'    => 'Nama produk wajib diisi.',
            'description.required'     => 'Deskripsi produk wajib diisi.',
            'description.min'          => 'Deskripsi minimal 20 karakter.',
            'features.required'        => 'Fitur produk wajib diisi.',
            'target_audience.required' => 'Target audiens wajib diisi.',
            'price.required'           => 'Harga wajib diisi.',
            'tone.required'            => 'Pilih gaya bahasa.',
        ]);

        // Kirim ke Gemini AI
        try {
            $generatedContent = $this->gemini->generateSalesPage($request->all());
            if (empty($generatedContent)) {
                throw new \Exception('AI return empty content.');
            }
        } catch (\Exception $e) {
            \Log::error('Generation Failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menghubungi AI: ' . $e->getMessage());
        }

        // Simpan ke database
        $page = SalesPage::create([
            'user_id'         => auth()->id(),
            'product_name'    => $request->product_name,
            'description'     => $request->description,
            'features'        => $request->features,
            'target_audience' => $request->target_audience,
            'price'           => $request->price,
            'usp'             => $request->usp,
            'tone'            => $request->tone,
            'generated_html'  => $generatedContent,
        ]);

        return redirect()->route('pages.preview', $page->id)
            ->with('success', 'Sales page berhasil di-generate!');
    }

    // =====================
    // DETAIL PAGE (data mentah)
    // =====================
    public function show($id)
    {
        $page = SalesPage::where('user_id', auth()->id())->findOrFail($id);
        return view('pages.show', compact('page'));
    }

    // =====================
    // PREVIEW - Tampilkan seperti landing page nyata
    // =====================
    public function preview($id)
    {
        $page = SalesPage::where('user_id', auth()->id())->findOrFail($id);
        return view('pages.preview', compact('page'));
    }

    public function render($id)
    {
        $page = SalesPage::where('user_id', auth()->id())->findOrFail($id);
        
        if (empty($page->generated_html)) {
            return response('Konten belum digenerate.', 404);
        }

        return response($page->generated_html)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->header('X-Frame-Options', 'ALLOWALL');
    }

    // =====================
    // HAPUS PAGE
    // =====================
    public function destroy($id)
    {
        $page = SalesPage::where('user_id', auth()->id())->findOrFail($id);
        $page->delete();
        return redirect()->route('dashboard')->with('success', 'Sales page berhasil dihapus.');
    }

    // =====================
    // EXPORT sebagai file HTML
    // =====================
    public function export($id)
    {
        $page = SalesPage::where('user_id', auth()->id())->findOrFail($id);
        $filename = 'salespage-' . str()->slug($page->product_name) . '.html';

        return response($page->generated_html, 200)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    // =====================
    // REGENERATE - Generate ulang dengan data yang sama
    // =====================
    public function regenerate($id)
    {
        $page = SalesPage::where('user_id', auth()->id())->findOrFail($id);

        try {
            $rawContent = $this->gemini->generateSalesPage([
                'product_name'    => $page->product_name,
                'description'     => $page->description,
                'features'        => $page->features,
                'target_audience' => $page->target_audience,
                'price'           => $page->price,
                'usp'             => $page->usp,
                'tone'            => $page->tone,
                'generationConfig' => [
                    'maxOutputTokens' => 4000,
                    'temperature'     => 0.8,
                ]
            ]);

            $generatedContent = $rawContent;
            
        } catch (\Exception $e) {
            \Log::error('Regeneration Failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal regenerate: ' . $e->getMessage());
        }

        $page->update(['generated_html' => $generatedContent]);

        return redirect()->route('pages.preview', $page->id)
            ->with('success', 'Sales page berhasil di-regenerate!');
    }
}
