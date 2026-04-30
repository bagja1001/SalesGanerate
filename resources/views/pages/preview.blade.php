@extends('layouts.app')

@section('title', 'Preview: ' . $page->product_name)

@section('content')
<div class="bg-slate-50 dark:bg-slate-950 min-h-screen">
    {{-- Top Action Bar --}}
    <div class="sticky top-0 z-40 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="max-w-[1600px] mx-auto px-4 h-16 flex items-center justify-between gap-4">
            {{-- Left: Back & Info --}}
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ route('dashboard') }}" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-600 dark:text-slate-400" title="Kembali ke Dashboard">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div class="hidden sm:block min-w-0">
                    <h1 class="font-bold text-slate-800 dark:text-white truncate text-sm md:text-base">{{ $page->product_name }}</h1>
                    <p class="text-[10px] md:text-xs text-slate-500 uppercase tracking-widest font-bold">Generated {{ $page->created_at->diffForHumans() }}</p>
                </div>
            </div>

            {{-- Center: Device Toggle (Hidden on Mobile) --}}
            <div class="hidden lg:flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
                <button onclick="setPreviewSize('desktop')" id="btn-desktop" class="px-3 py-1.5 rounded-lg bg-white dark:bg-slate-700 shadow-sm text-blue-600 dark:text-blue-400 flex items-center gap-2 text-xs font-bold transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Desktop
                </button>
                <button onclick="setPreviewSize('mobile')" id="btn-mobile" class="px-3 py-1.5 rounded-lg hover:bg-white/50 dark:hover:bg-slate-700/50 text-slate-500 dark:text-slate-400 flex items-center gap-2 text-xs font-bold transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Mobile
                </button>
            </div>

            {{-- Right: Actions --}}
            <div class="flex items-center gap-2">
                <form id="form-regenerate" action="{{ route('pages.regenerate', $page->id) }}" method="POST" class="hidden md:block">
                    @csrf
                    <button type="button" class="btn btn-secondary btn-sm" onclick="handleRegenerate()">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Regenerate
                    </button>
                </form>
                <a href="{{ route('pages.export', $page->id) }}" class="btn btn-primary btn-sm shadow-glow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Preview Container --}}
    <div class="py-6 flex justify-center items-start">
        <div id="preview-wrapper" class="w-full transition-all duration-500 ease-in-out">
            <div class="mx-auto bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                {{-- Browser Chrome Decoration --}}
                <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 px-4 py-2 flex items-center justify-between">
                    <div class="flex gap-1.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-red-400"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-md px-3 py-0.5 text-[10px] text-slate-400 font-mono flex items-center gap-2 w-1/2">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        https://sales-ai.com/preview/{{ Str::slug($page->product_name) }}
                    </div>
                    <div class="w-10"></div>
                </div>

                {{-- Actual Preview Iframe --}}
                @if(!empty($page->generated_html))
                    <iframe id="preview-frame"
                            srcdoc="{{ $page->generated_html }}"
                            class="w-full h-[calc(100vh-180px)] border-none block bg-white">
                    </iframe>
                @else
                    <div class="w-full h-[calc(100vh-180px)] flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900 text-slate-500">
                        <svg class="w-12 h-12 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <p class="font-bold">Konten tidak ditemukan</p>
                        <p class="text-xs">AI gagal menggenerasi konten untuk halaman ini.</p>
                        <form action="{{ route('pages.regenerate', $page->id) }}" method="POST" class="mt-6">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Coba Generate Ulang</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleView() {
    const visual = document.getElementById('visual-view');
    const code = document.getElementById('code-view');
    const text = document.getElementById('text-toggle');
    const iconCode = document.getElementById('icon-code');
    const iconVisual = document.getElementById('icon-visual');

    if (visual.classList.contains('hidden')) {
        visual.classList.remove('hidden');
        code.classList.add('hidden');
        text.innerText = 'Lihat Kode';
        iconCode.classList.remove('hidden');
        iconVisual.classList.add('hidden');
    } else {
        visual.classList.add('hidden');
        code.classList.remove('hidden');
        text.innerText = 'Lihat Visual';
        iconCode.classList.add('hidden');
        iconVisual.classList.remove('hidden');
    }
}

async function handleRegenerate() {
    const confirmed = await showCustomConfirm(
        'Regenerate Konten', 
        'Apakah Anda yakin ingin membuat ulang konten ini? Hasil sebelumnya akan diganti dengan yang baru.',
        'warning',
        'Ya, Regenerate'
    );
    
    if (confirmed) {
        document.getElementById('form-regenerate').submit();
    }
}

function setPreviewSize(type) {
    const wrapper = document.getElementById('preview-wrapper');
    const btnDesktop = document.getElementById('btn-desktop');
    const btnMobile = document.getElementById('btn-mobile');

    if (type === 'mobile') {
        wrapper.style.maxWidth = '375px';
        btnMobile.classList.add('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
        btnMobile.classList.remove('hover:bg-white/50', 'dark:hover:bg-slate-700/50', 'text-slate-500', 'dark:text-slate-400');
        
        btnDesktop.classList.remove('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
        btnDesktop.classList.add('hover:bg-white/50', 'dark:hover:bg-slate-700/50', 'text-slate-500', 'dark:text-slate-400');
    } else {
        wrapper.style.maxWidth = '100%';
        btnDesktop.classList.add('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
        btnDesktop.classList.remove('hover:bg-white/50', 'dark:hover:bg-slate-700/50', 'text-slate-500', 'dark:text-slate-400');
        
        btnMobile.classList.remove('bg-white', 'dark:bg-slate-700', 'shadow-sm', 'text-blue-600', 'dark:text-blue-400');
        btnMobile.classList.add('hover:bg-white/50', 'dark:hover:bg-slate-700/50', 'text-slate-500', 'dark:text-slate-400');
    }
}
</script>
@endpush
