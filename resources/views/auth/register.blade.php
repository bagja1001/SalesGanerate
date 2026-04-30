@extends('layouts.app')

@section('hide_footer', true)

@section('content')
<div class="h-[calc(100vh-56px)] md:h-[calc(100vh-64px)] flex items-center justify-center p-4">
    <div class="w-full max-w-[420px] animate-slide-up">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-lg font-bold mb-4 shadow-sm">
                ✦
            </div>
            <h1 class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">Create your account</h1>
            <p class="text-[0.8rem] text-slate-400 font-medium">Join thousands of entrepreneurs using SalesAI.</p>
        </div>

        <!-- Card -->
        <div class="card p-8">
            @if($errors->any())
                <div class="mb-4 p-2.5 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 rounded-lg text-[0.7rem] text-red-600 dark:text-red-400 font-bold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Please correct the errors below.
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div class="form-group mb-0">
                    <label class="form-label" for="name">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="John Doe" required autofocus>
                    @error('name') <p class="text-[0.65rem] text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label" for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="john@example.com" required>
                    @error('email') <p class="text-[0.65rem] text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group mb-0">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label" for="password_confirmation">Confirm</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" placeholder="••••••••" required>
                    </div>
                </div>
                @error('password') <p class="text-[0.65rem] text-red-500 font-bold mt-1">{{ $message }}</p> @enderror

                <div class="pt-2">
                    <button type="submit" class="btn btn-primary w-full py-3">
                        Create Free Account
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-[0.75rem] text-slate-400 font-medium">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-slate-900 dark:text-white font-bold hover:underline underline-offset-4 ml-1">Sign In</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
