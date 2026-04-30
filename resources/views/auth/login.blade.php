@extends('layouts.app')

@section('hide_footer', true)

@section('content')
<div class="h-[calc(100vh-56px)] md:h-[calc(100vh-64px)] flex items-center justify-center p-4">
    <div class="w-full max-w-[380px] animate-slide-up">
        <!-- Logo -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xl font-bold mb-4 shadow-sm">
                ✦
            </div>
            <h1 class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">Sign in to SalesAI</h1>
            <p class="text-[0.8rem] text-slate-400 font-medium">Welcome back, please enter your details.</p>
        </div>

        <!-- Card -->
        <div class="card p-8">
            @if($errors->any())
                <div class="mb-6 p-3 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 rounded-lg text-[0.75rem] text-red-600 dark:text-red-400 font-bold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="name@company.com" required autofocus>
                </div>

                <div class="form-group">
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="form-label mb-0" for="password">Password</label>
                        <a href="#" class="text-[0.7rem] font-bold text-slate-400 hover:text-slate-900 transition-colors">Forgot?</a>
                    </div>
                    <input id="password" type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3">
                    Sign In
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-[0.8rem] text-slate-400 font-medium">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-slate-900 dark:text-white font-bold hover:underline underline-offset-4 ml-1">Join Free</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
