@extends('layouts.app')

@section('title', 'Profil Saya — SalesAI')

@section('content')
<div class="container-app py-8 md:py-12">
    <!-- Header -->
    <div class="max-w-4xl mx-auto mb-10 animate-slide-up">
        <h1 class="heading-2 mb-2">Pengaturan Profil</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium">Kelola informasi akun dan keamanan Anda.</p>
    </div>

    <div class="max-w-4xl mx-auto space-y-8">
        <!-- Profile Information -->
        <div class="card-elevated p-8 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold shadow-lg shadow-blue-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Informasi Profil</h2>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" 
                               class="form-input" required>
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" 
                               class="form-input" required>
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button type="submit" class="btn btn-primary px-8 shadow-glow">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="card-elevated p-8 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center font-bold shadow-lg shadow-violet-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Ganti Password</h2>
            </div>

            <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="form-group">
                        <label class="form-label" for="current_password">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-input" required>
                        @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-input" required>
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button type="submit" class="btn btn-secondary px-8">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Danger Zone -->
        <div class="card-elevated border border-red-100 dark:border-red-900/30 p-8 animate-slide-up" style="animation-delay: 0.3s;">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h2 class="text-xl font-bold text-red-600 mb-2">Hapus Akun</h2>
                    <p class="text-sm text-slate-500">Setelah akun Anda dihapus, semua sumber daya dan data di dalamnya akan dihapus secara permanen.</p>
                </div>
                <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-full md:w-auto">
                        Hapus Akun
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
