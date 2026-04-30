<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title>@yield('title', 'AI Sales Page Generator')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/x-icon" href="{{ asset('sales.png') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-white dark:bg-slate-950 min-h-screen flex flex-col antialiased">
    <!-- Loading Overlay -->
    <div id="loading-overlay"
        class="hidden fixed inset-0 bg-white/90 dark:bg-slate-950/90 backdrop-blur-sm z-[100] flex items-center justify-center p-6">
        <div class="text-center">
            <div class="relative w-16 h-16 mx-auto mb-6">
                <div class="absolute inset-0 rounded-full border-2 border-slate-100 dark:border-slate-800"></div>
                <div
                    class="absolute inset-0 rounded-full border-2 border-transparent border-t-slate-900 dark:border-t-white animate-spin">
                </div>
            </div>
            <p class="text-[0.8rem] font-bold uppercase tracking-[0.2em] text-slate-500">Generating Excellence</p>
        </div>
    </div>

    <!-- Flash Messages (Ensured Visibility) -->
    <div class="fixed top-6 right-6 z-[200] flex flex-col gap-3 max-w-sm w-full pointer-events-none">
        @if(session('success'))
            <div class="alert alert-success pointer-events-auto animate-slide-up shadow-2xl">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger pointer-events-auto animate-slide-up shadow-2xl">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold text-sm">{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <!-- Navigation -->
    <nav
        class="sticky top-0 z-50 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-slate-100 dark:border-slate-900">
        <div class="container-app h-14 md:h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <div
                    class="w-8 h-8 rounded-lg bg-slate-900 dark:bg-white flex items-center justify-center text-white dark:text-slate-900 text-lg">
                    <span>✦</span>
                </div>
                <span class="font-display text-lg font-bold tracking-tight">Sales<span
                        class="text-slate-400">AI</span></span>
            </a>

            @auth
                <div class="hidden md:flex items-center gap-2">
                    <a href="{{ route('dashboard') }}"
                        class="px-3 py-1.5 rounded-lg text-[0.85rem] font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-white' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white' }}">Dashboard</a>
                    <a href="{{ route('generate.form') }}"
                        class="px-3 py-1.5 rounded-lg text-[0.85rem] font-semibold transition-all {{ request()->routeIs('generate.form') ? 'bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-white' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white' }}">Generate</a>
                    <a href="{{ route('profile.edit') }}"
                        class="px-3 py-1.5 rounded-lg text-[0.85rem] font-semibold transition-all {{ request()->routeIs('profile.edit') ? 'bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-white' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white' }}">Profile</a>
                </div>
                <div class="hidden md:flex items-center gap-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="text-[0.75rem] font-bold text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">Sign
                            Out</button>
                    </form>
                </div>
            @else
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('login') }}"
                        class="text-[0.85rem] font-semibold text-slate-500 hover:text-slate-900 transition-colors">Sign
                        In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-5">Join Free</a>
                </div>
            @endauth

            <button id="mobile-menu-toggle" class="md:hidden p-2 text-slate-500">
                <svg id="menu-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu"
            class="hidden md:hidden border-t border-slate-100 dark:border-slate-900 bg-white dark:bg-slate-950 transition-all duration-300">
            <div class="p-4 space-y-1">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="block px-4 py-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-slate-50 font-bold' : 'text-slate-500' }} text-[0.9rem]">Dashboard</a>
                    <a href="{{ route('generate.form') }}"
                        class="block px-4 py-3 rounded-xl {{ request()->routeIs('generate.form') ? 'bg-slate-50 font-bold' : 'text-slate-500' }} text-[0.9rem]">Generate</a>
                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 rounded-xl {{ request()->routeIs('profile.edit') ? 'bg-slate-50 font-bold' : 'text-slate-500' }} text-[0.9rem]">Profile</a>
                    <form action="{{ route('logout') }}" method="POST" class="pt-4 mt-2 border-t border-slate-50">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-red-500 font-bold text-[0.9rem]">Sign
                            Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-3 text-slate-500 text-[0.9rem]">Sign In</a>
                    <a href="{{ route('register') }}" class="block px-4 py-3 font-bold text-slate-900 text-[0.9rem]">Join
                        Free</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    @unless(View::hasSection('hide_footer'))
        <footer class="bg-white dark:bg-slate-950 border-t border-slate-100 dark:border-slate-900">
            <div class="container-app py-12 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-2">
                    <div
                        class="w-6 h-6 rounded-md bg-slate-900 dark:bg-white flex items-center justify-center text-white dark:text-slate-900 text-xs">
                        ✦</div>
                    <span
                        class="font-display text-sm font-bold tracking-tight text-slate-900 dark:text-white">SalesAI</span>
                </div>
                <div class="flex gap-6 text-[0.8rem] text-slate-400">
                    <a href="#" class="hover:text-slate-900 transition-colors">Privacy</a>
                    <a href="#" class="hover:text-slate-900 transition-colors">Terms</a>
                    <a href="#" class="hover:text-slate-900 transition-colors">Support</a>
                </div>
                <p class="text-[0.7rem] text-slate-400 font-medium uppercase tracking-widest">&copy; 2024 SalesAI</p>
            </div>
        </footer>
    @endunless

    <!-- Custom Confirmation Modal -->
    <div id="custom-confirm-modal" style="display:none;" class="fixed inset-0 z-[300] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
        <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 w-full max-w-sm p-6 transform transition-all">
            <div class="text-center">
                <div id="confirm-icon-container" class="w-12 h-12 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                    <svg id="confirm-icon-svg" class="w-6 h-6 text-slate-900 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 id="confirm-title" class="text-lg font-bold text-slate-900 dark:text-white mb-2">Konfirmasi</h3>
                <p id="confirm-message" class="text-sm text-slate-500 dark:text-slate-400 mb-6">Apakah Anda yakin ingin melanjutkan?</p>
                <div class="flex gap-3" style="display: flex; gap: 12px; margin-top: 24px;">
                    <button id="confirm-cancel-btn" type="button" style="flex: 1; padding: 10px; border-radius: 12px; font-weight: bold; font-size: 14px; background: #f1f5f9; color: #475569; border: none; cursor: pointer;">Batal</button>
                    <button id="confirm-success-btn" type="button" style="flex: 1; padding: 10px; border-radius: 12px; font-weight: bold; font-size: 14px; background: #e11d48; color: #ffffff; border: none; cursor: pointer;">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let confirmPromiseResolve;

        function showCustomConfirm(title, message, type = 'warning', successText = 'Ya, Lanjutkan') {
            const modal = document.getElementById('custom-confirm-modal');
            const titleEl = document.getElementById('confirm-title');
            const messageEl = document.getElementById('confirm-message');
            const iconContainer = document.getElementById('confirm-icon-container');
            const successBtn = document.getElementById('confirm-success-btn');

            titleEl.innerText = title;
            messageEl.innerText = message;
            successBtn.innerText = successText;

            if (type === 'danger') {
                iconContainer.style.background = '#fef2f2';
                successBtn.style.background = '#e11d48';
                successBtn.style.color = '#ffffff';
            } else {
                iconContainer.style.background = '#eff6ff';
                successBtn.style.background = '#0f172a';
                successBtn.style.color = '#ffffff';
            }

            modal.style.display = 'flex';
            
            return new Promise((resolve) => {
                confirmPromiseResolve = resolve;
            });
        }

        document.getElementById('confirm-cancel-btn').addEventListener('click', () => {
            document.getElementById('custom-confirm-modal').style.display = 'none';
            if (confirmPromiseResolve) confirmPromiseResolve(false);
        });

        document.getElementById('confirm-success-btn').addEventListener('click', () => {
            document.getElementById('custom-confirm-modal').style.display = 'none';
            if (confirmPromiseResolve) confirmPromiseResolve(true);
        });

        const toggle = document.getElementById('mobile-menu-toggle');
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');

        if (toggle && menu) {
            toggle.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                const isOpen = !menu.classList.contains('hidden');
                icon.innerHTML = isOpen
                    ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>'
                    : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>';
            });
        }

        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', () => {
                if (form.checkValidity() && form.method.toUpperCase() === 'POST' && !form.hasAttribute('data-no-loader')) {
                    document.getElementById('loading-overlay').classList.remove('hidden');
                }
            });
        });

        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>

</html>