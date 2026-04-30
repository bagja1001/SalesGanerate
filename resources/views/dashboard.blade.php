@extends('layouts.app')

@section('title', 'Dashboard — SalesAI')

@section('content')
<div class="container-app py-10 md:py-16">
    <!-- Header -->
    <div class="mb-12 animate-slide-up">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <p class="text-meta mb-2">Workspace</p>
                <h1 class="heading-2">Dashboard</h1>
            </div>
            <a href="{{ route('generate.form') }}" class="btn btn-primary px-8">
                <span>Create New Page</span>
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-16 animate-slide-up" style="animation-delay: 0.1s;">
        <div class="card p-5">
            <p class="text-meta mb-1">Total</p>
            <p class="text-2xl font-bold">{{ $pages->total() }}</p>
        </div>
        <div class="card p-5">
            <p class="text-meta mb-1">Active</p>
            <p class="text-2xl font-bold">{{ $pages->total() }}</p>
        </div>
        <div class="card p-5">
            <p class="text-meta mb-1">Views</p>
            <p class="text-2xl font-bold text-slate-400">—</p>
        </div>
        <div class="card p-5">
            <p class="text-meta mb-1">Status</p>
            <p class="text-[0.7rem] font-bold text-emerald-500 uppercase tracking-widest mt-2 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Connected
            </p>
        </div>
    </div>

    <!-- Content -->
    <div class="animate-slide-up" style="animation-delay: 0.2s;">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400">Recent Projects</h3>
            
            <form method="GET" action="{{ route('dashboard') }}" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="form-input py-1.5 pl-8 pr-4 text-[0.85rem] w-48 md:w-64 bg-transparent border-transparent hover:border-slate-200 focus:bg-white focus:border-slate-200 transition-all" 
                       placeholder="Filter by name...">
                <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 group-focus-within:text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>
        </div>

        @if($pages->isEmpty())
            <div class="card p-16 text-center">
                <p class="text-slate-400 text-sm mb-6">No pages found in this workspace.</p>
                <a href="{{ route('generate.form') }}" class="text-slate-900 dark:text-white font-bold text-sm hover:underline underline-offset-4">Create your first page &rarr;</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pages as $page)
                    <div class="card p-5 hover:border-slate-300 dark:hover:border-slate-700 transition-all group">
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-10 h-10 rounded-lg bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-900 dark:text-white font-bold text-sm">
                                {{ substr($page->product_name, 0, 1) }}
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('pages.preview', $page->id) }}" class="p-1.5 rounded-md hover:bg-slate-50 text-slate-400 hover:text-slate-900 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <form id="form-destroy-{{ $page->id }}" action="{{ route('pages.destroy', $page->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="handleDestroy({{ $page->id }})" class="p-1.5 rounded-md hover:bg-red-50 text-slate-400 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <h4 class="font-bold text-[1rem] text-slate-900 dark:text-white mb-1 truncate">{{ $page->product_name }}</h4>
                        <p class="text-[0.75rem] text-slate-400 font-medium mb-4">{{ $page->created_at->diffForHumans() }} &middot; {{ ucfirst($page->tone) }}</p>

                        <div class="flex items-center gap-2 pt-4 border-t border-slate-50 dark:border-slate-800">
                            <a href="{{ route('pages.export', $page->id) }}" class="text-[0.75rem] font-bold text-slate-400 hover:text-slate-900 transition-colors flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Export HTML
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($pages->hasPages())
                <div class="mt-12">
                    {{ $pages->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
@push('scripts')
<script>
async function handleDestroy(id) {
    const confirmed = await showCustomConfirm(
        'Hapus Project', 
        'Apakah Anda yakin ingin menghapus project ini secara permanen? Tindakan ini tidak dapat dibatalkan.',
        'danger',
        'Ya, Hapus'
    );
    
    if (confirmed) {
        document.getElementById('form-destroy-' + id).submit();
    }
}
</script>
@endpush
