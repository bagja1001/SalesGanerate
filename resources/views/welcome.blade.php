@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden bg-white dark:bg-slate-950">
    <!-- Subtle Background Decor -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[600px] pointer-events-none z-0">
        <div class="absolute top-[-5%] left-[-5%] w-[30%] h-[30%] bg-blue-500/5 blur-[100px] rounded-full"></div>
        <div class="absolute top-[5%] right-[-2%] w-[25%] h-[25%] bg-violet-500/5 blur-[80px] rounded-full"></div>
    </div>

    <!-- Hero Section -->
    <section class="relative z-10 pt-16 pb-24 md:pt-24 md:pb-32">
        <div class="container-app">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 text-slate-500 text-[0.75rem] font-bold uppercase tracking-widest mb-8 animate-slide-up">
                    <span class="flex h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                    Next-Gen Copywriting AI
                </div>
                
                <h1 class="heading-1 mb-6 animate-slide-up" style="animation-delay: 0.1s;">
                    Generate Sales Pages that <br class="hidden sm:block">
                    Actually <span class="text-blue-600">Convert.</span>
                </h1>
                
                <p class="text-body text-lg max-w-xl mx-auto mb-10 animate-slide-up" style="animation-delay: 0.2s;">
                    Stop staring at a blank page. Create high-converting sales copy in seconds with our advanced AI tailored for modern businesses.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 animate-slide-up" style="animation-delay: 0.3s;">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary px-8 shadow-glow">
                            Go to Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary px-8 shadow-glow">
                            Get Started Free
                        </a>
                        <a href="#features" class="btn btn-ghost px-6">
                            See How it Works
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Dashboard Preview (Refined) -->
            <div class="mt-20 relative animate-slide-up" style="animation-delay: 0.4s;">
                <div class="relative mx-auto max-w-4xl">
                    <div class="rounded-2xl border border-slate-100 dark:border-slate-800 bg-white/50 p-2 shadow-[0_20px_50px_rgba(0,0,0,0.05)]">
                        <div class="rounded-xl overflow-hidden border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 aspect-video flex items-center justify-center">
                             <div class="text-center p-8">
                                <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/20">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <h3 class="font-bold text-slate-900 dark:text-white mb-1">Interactive Demo</h3>
                                <p class="text-small">Experience the power of SalesAI in 30 seconds.</p>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section (Refined) -->
    <section id="features" class="py-24 border-t border-slate-50 dark:border-slate-900">
        <div class="container-app">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="space-y-4">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">01</div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Smart Templates</h3>
                    <p class="text-small">Choose from dozens of proven copywriting frameworks designed to sell.</p>
                </div>
                <div class="space-y-4">
                    <div class="w-10 h-10 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center font-bold">02</div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Multi-Tone AI</h3>
                    <p class="text-small">From professional to storytelling, our AI adapts to your brand voice perfectly.</p>
                </div>
                <div class="space-y-4">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">03</div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Export Anywhere</h3>
                    <p class="text-small">Download your sales page as a clean, responsive HTML file ready to host.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
