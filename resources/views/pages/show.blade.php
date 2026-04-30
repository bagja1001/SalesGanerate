@extends('layouts.app')

@section('title', 'Detail: ' . $page->product_name)

@section('content')
<div class="container-app py-8 md:py-12">
    <!-- Breadcrumbs -->
    <nav class="flex mb-8 animate-slide-up" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm font-medium">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400">Dashboard</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-slate-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <span class="text-slate-400 ml-1 md:ml-2">Sales Page Detail</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Details & Inputs -->
        <div class="lg:col-span-2 space-y-8 animate-slide-up" style="animation-delay: 0.1s;">
            <!-- Header Card -->
            <div class="card-elevated p-8">
                <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="badge badge-primary">{{ ucfirst($page->tone) }}</span>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-widest">ID: #{{ str_pad($page->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h1 class="heading-2 mb-2">{{ $page->product_name }}</h1>
                        <p class="text-slate-500 dark:text-slate-400">Dibuat pada {{ $page->created_at->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                    <div class="flex gap-2 w-full md:w-auto">
                        <a href="{{ route('pages.preview', $page->id) }}" class="btn btn-primary flex-1 md:flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Preview
                        </a>
                        <a href="{{ route('pages.export', $page->id) }}" class="btn btn-secondary flex-1 md:flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Export
                        </a>
                    </div>
                </div>
            </div>

            <!-- Input Data Card -->
            <div class="card-elevated p-8">
                <h2 class="text-xl font-bold mb-8 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-sm">📝</span>
                    Data Input AI
                </h2>
                
                <div class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Target Audiens</h4>
                            <p class="text-slate-800 dark:text-slate-200 font-medium">{{ $page->target_audience }}</p>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Harga Produk</h4>
                            <p class="text-slate-800 dark:text-slate-200 font-medium">{{ $page->price }}</p>
                        </div>
                    </div>

                    <div class="separator"></div>

                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Deskripsi Produk</h4>
                        <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4 text-slate-700 dark:text-slate-300 leading-relaxed italic border-l-4 border-blue-500">
                            "{{ $page->description }}"
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Fitur-fitur Utama</h4>
                        <div class="flex flex-wrap gap-2 mt-3">
                            @foreach(explode(',', $page->features) as $feature)
                                <span class="px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full text-xs font-semibold border border-slate-200 dark:border-slate-700">
                                    ✦ {{ trim($feature) }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    @if($page->usp)
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Unique Selling Point (USP)</h4>
                        <p class="text-slate-800 dark:text-slate-200 font-medium">{{ $page->usp }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: Actions & Meta -->
        <div class="space-y-8 animate-slide-up" style="animation-delay: 0.2s;">
            <!-- Mini Preview Card -->
            <div class="card-elevated p-6 text-center">
                <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-xl mb-6 flex items-center justify-center border border-slate-200 dark:border-slate-700 relative group overflow-hidden">
                    <svg class="w-12 h-12 text-slate-300 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <a href="{{ route('pages.preview', $page->id) }}" class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <span class="bg-white text-blue-600 px-4 py-2 rounded-lg font-bold shadow-lg">Buka Pratinjau</span>
                    </a>
                </div>
                <h3 class="font-bold text-slate-800 dark:text-white mb-2">Siap untuk Dipublikasi?</h3>
                <p class="text-sm text-slate-500 mb-6">Sales page ini telah dioptimasi untuk gaya bahasa <strong>{{ $page->tone }}</strong>.</p>
                <div class="space-y-3">
                    <a href="{{ route('pages.export', $page->id) }}" class="btn btn-secondary w-full">
                        Unduh File HTML
                    </a>
                    <form action="{{ route('pages.regenerate', $page->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-ghost w-full text-slate-500 hover:text-blue-600" onclick="return confirm('Generate ulang konten ini?')">
                            Minta Revisi AI
                        </button>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card border-red-100 dark:border-red-900/30 p-6">
                <h4 class="text-sm font-bold text-red-600 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Area Berbahaya
                </h4>
                <p class="text-xs text-slate-500 mb-6">Menghapus sales page ini akan menghilangkan data secara permanen dari server kami.</p>
                <form action="{{ route('pages.destroy', $page->id) }}" method="POST" onsubmit="return confirm('Hapus permanently?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-full">
                        Hapus Data Selamanya
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
