@extends('layouts.app')

@section('title', 'Generate — SalesAI')

@section('content')
<div class="container-app py-10 md:py-16">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-12 animate-slide-up">
            <p class="text-meta mb-2">AI Generator</p>
            <h1 class="heading-2">Create Sales Page</h1>
            <p class="text-body mt-2">Provide the details below and our AI will craft a high-converting sales page for you.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-8 animate-slide-up">
                <ul class="list-disc list-inside text-[0.8rem] font-bold">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('generate') }}" method="POST" id="generate-form" class="space-y-12 animate-slide-up" style="animation-delay: 0.1s;">
            @csrf

            <!-- Section 1: Product Core -->
            <div class="space-y-6">
                <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400 pb-2 border-b border-slate-100">01. Product Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label" for="product_name">Product Name</label>
                        <input type="text" name="product_name" id="product_name" class="form-input" placeholder="e.g. UltraFit Smartwatch" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="price">Price Point</label>
                        <input type="text" name="price" id="price" class="form-input" placeholder="e.g. Rp 499.000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Core Value Proposition</label>
                    <textarea name="description" id="description" rows="3" class="form-input" placeholder="What problem does it solve? What is the main benefit?" required></textarea>
                </div>
            </div>

            <!-- Section 2: Strategy -->
            <div class="space-y-6">
                <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400 pb-2 border-b border-slate-100">02. Market Strategy</h3>
                
                <div class="form-group">
                    <label class="form-label" for="target_audience">Target Audience</label>
                    <input type="text" name="target_audience" id="target_audience" class="form-input" placeholder="e.g. Busy professionals aged 25-40" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="features">Key Features (Comma separated)</label>
                    <textarea name="features" id="features" rows="2" class="form-input" placeholder="Waterproof, 7-day battery, Sleep tracking..." required></textarea>
                </div>
            </div>

            <!-- Section 3: Tone -->
            <div class="space-y-6">
                <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-slate-400 pb-2 border-b border-slate-100">03. Brand Voice</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @php
                        $tones = [
                            'professional' => ['💼', 'Corporate'],
                            'casual' => ['👋', 'Friendly'],
                            'luxury' => ['✨', 'Premium'],
                            'storytelling' => ['📖', 'Narrative']
                        ];
                    @endphp

                    @foreach($tones as $value => $info)
                        <label class="relative group cursor-pointer">
                            <input type="radio" name="tone" value="{{ $value }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }}>
                            <div class="p-4 border border-slate-100 dark:border-slate-800 rounded-xl peer-checked:border-slate-900 dark:peer-checked:border-white peer-checked:bg-slate-50 dark:peer-checked:bg-slate-900 transition-all text-center">
                                <span class="text-xl mb-2 block">{{ $info[0] }}</span>
                                <span class="text-[0.75rem] font-bold uppercase tracking-widest text-slate-400 peer-checked:text-slate-900 dark:peer-checked:text-white">{{ $info[1] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-8 border-t border-slate-100">
                <button type="submit" class="btn btn-primary w-full md:w-auto px-12 py-4">
                    Generate My Sales Page
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
