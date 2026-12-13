<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#FFFFFF">
    <title>@yield('title', 'EventHub · Info event, lomba, beasiswa, dan magang')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: { 50: '#FDF1F1', 100: '#FADCDD', 200: '#F3B5B7', 600: '#C4161C', 700: '#A3121A', 800: '#7E0F14' },
                        ink: '#1F2328',
                        muted: '#5B616B',
                        line: '#E3E5E9',
                        paper: '#F5F6F8',
                        kat: { event: '#C4161C', lomba: '#B7791F', beasiswa: '#1D5FA8', magang: '#2F7D4F' },
                    },
                },
            },
        };
    </script>
    <style>
        :focus-visible { outline: 2px solid #C4161C; outline-offset: 2px; }
        summary::-webkit-details-marker { display: none; }
        @keyframes balik-kalender { from { transform: perspective(400px) rotateX(-90deg); opacity: 0; } to { transform: perspective(400px) rotateX(0); opacity: 1; } }
        .balik-kalender { transform-origin: top center; animation: balik-kalender .55s cubic-bezier(.2, .7, .2, 1) both; }
        .panel-geser { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .28s cubic-bezier(.2, .7, .2, 1), opacity .2s ease; }
        .panel-geser[data-terbuka="true"] { grid-template-rows: 1fr; opacity: 1; }
        .panel-geser > div { min-height: 0; overflow: hidden; }
        @keyframes denyut { 50% { background-color: #E6E8EC; } }
        .poster-memuat { animation: denyut 1.4s ease-in-out infinite; }
        img[data-poster] { opacity: 0; transition: opacity .4s ease; }
        img[data-poster].termuat { opacity: 1; }
        @keyframes pantul { 0% { transform: scale(1); } 40% { transform: scale(1.35); } 100% { transform: scale(1); } }
        .bintang { transition: color .15s ease; }
        .bintang.pantul { animation: pantul .35s ease; }
        @keyframes gambar-centang { to { stroke-dashoffset: 0; } }
        .centang path { stroke-dasharray: 24; stroke-dashoffset: 24; animation: gambar-centang .45s .1s ease forwards; }
        .toast { transition: transform .3s cubic-bezier(.2, .7, .2, 1), opacity .3s ease; }
        .toast[data-tampil="false"] { transform: translateX(24px); opacity: 0; }
        [data-tab-bar] .indikator-tab { transition: left .3s cubic-bezier(.2, .7, .2, 1), width .3s cubic-bezier(.2, .7, .2, 1); }
        [data-tab-bar].siap [data-aktif] { border-color: transparent; }
        .tanpa-scrollbar { scrollbar-width: none; -webkit-overflow-scrolling: touch; }
        .tanpa-scrollbar::-webkit-scrollbar { display: none; }
        html { -webkit-tap-highlight-color: transparent; }
        @media (max-width: 640px) {
            input, select, textarea { font-size: 16px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; animation: none !important; }
            .centang path { stroke-dashoffset: 0 !important; }
        }
    </style>
    <noscript><style>img[data-poster] { opacity: 1; } .panel-geser { grid-template-rows: 1fr; opacity: 1; }</style></noscript>
    @stack('head')
</head>
<body class="@yield('body_class', 'bg-paper') text-ink font-sans antialiased min-h-screen flex flex-col">

    @php
        $kategoriAktif = request()->routeIs('events.explore') ? request('kategori') : null;
        $linkNav = 'px-3 py-2 rounded-md text-sm font-semibold transition-colors';
    @endphp

    <header class="bg-white border-b border-line sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-5 h-16 flex items-center gap-3 sm:gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0" aria-label="EventHub, ke beranda">
                @include('partials.logo', ['kelas' => 'w-8 h-8'])
                <span class="font-extrabold text-[1.15rem] tracking-[-0.03em]">EventHub</span>
                @if(request()->routeIs('admin.*'))
                    <span class="ml-1 text-xs font-semibold text-muted border border-line rounded px-1.5 py-0.5">Admin</span>
                @endif
            </a>

            <nav class="hidden md:flex items-center gap-1" aria-label="Kategori">
                @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                    <a href="{{ route('events.explore', ['kategori' => $kunci]) }}"
                       class="{{ $linkNav }} {{ $kategoriAktif === $kunci ? 'text-brand-700 bg-brand-50' : 'text-muted hover:text-ink hover:bg-paper' }}">
                        {{ $info['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="ml-auto flex items-center gap-2">
                @guest
                    @unless(request()->routeIs('login'))
                        <a href="{{ route('login') }}" class="inline-flex items-center h-9 px-4 rounded-md bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Masuk</a>
                    @endunless
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="{{ $linkNav }} {{ request()->routeIs('admin.*') ? 'text-brand-700 bg-brand-50' : 'text-muted hover:text-ink hover:bg-paper' }}">Panel admin</a>
                    @else
                        <a href="{{ route('events.mine') }}" class="{{ $linkNav }} hidden sm:inline-flex {{ request()->routeIs('events.mine') ? 'text-brand-700 bg-brand-50' : 'text-muted hover:text-ink hover:bg-paper' }}">Pengajuan saya</a>
                        <a href="{{ route('events.create') }}" class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-md bg-ink text-white text-sm font-semibold hover:bg-black">
                            <i data-lucide="plus" class="w-4 h-4"></i> Ajukan
                        </a>
                    @endif
                    <details class="relative">
                        <summary class="list-none cursor-pointer w-9 h-9 rounded-full bg-paper border border-line grid place-items-center text-sm font-bold" title="{{ auth()->user()->nama }}">
                            {{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
                        </summary>
                        <div class="absolute right-0 mt-2 w-56 bg-white border border-line rounded-lg shadow-lg py-2 text-sm">
                            <p class="px-4 pb-2 mb-1 border-b border-line">
                                <span class="block font-semibold truncate">{{ auth()->user()->nama }}</span>
                                <span class="block text-muted text-xs truncate">{{ auth()->user()->email }}</span>
                            </p>
                            @unless(auth()->user()->isAdmin())
                                <a href="{{ route('events.mine') }}" class="block px-4 py-2 hover:bg-paper">Pengajuan saya</a>
                            @endunless
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-brand-700 hover:bg-brand-50">Keluar</button>
                            </form>
                        </div>
                    </details>
                @endguest
            </div>
        </div>

        <nav class="md:hidden border-t border-line overflow-x-auto tanpa-scrollbar" aria-label="Kategori">
            <div class="flex gap-1 px-3 py-2 w-max">
                @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                    <a href="{{ route('events.explore', ['kategori' => $kunci]) }}"
                       class="{{ $linkNav }} whitespace-nowrap {{ $kategoriAktif === $kunci ? 'text-brand-700 bg-brand-50' : 'text-muted' }}">{{ $info['label'] }}</a>
                @endforeach
            </div>
        </nav>
    </header>

    <div id="wadah-toast" class="fixed top-[7.5rem] md:top-20 right-4 z-[60] flex flex-col gap-2 w-[min(380px,calc(100vw-2rem))]" aria-live="polite"></div>

    <div class="flex-1">
        @yield('content')
    </div>

    <footer class="bg-white border-t border-line mt-16">
        <div class="max-w-6xl mx-auto px-5 py-10 grid gap-8 md:grid-cols-[2fr_1fr_1fr]">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="EventHub, ke beranda">
                    @include('partials.logo', ['kelas' => 'w-7 h-7'])
                    <span class="font-extrabold tracking-[-0.03em]">EventHub</span>
                </a>
                <p class="text-sm text-muted mt-3 leading-relaxed">Info event, lomba, beasiswa, dan magang untuk mahasiswa. Setiap pengajuan diperiksa admin sebelum tayang.</p>
            </div>
            <div>
                <p class="text-sm font-bold mb-3">Jelajahi</p>
                <ul class="space-y-1 text-sm text-muted">
                    @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                        <li><a href="{{ route('events.explore', ['kategori' => $kunci]) }}" class="inline-block py-1 hover:text-ink">{{ $info['label'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('events.explore', ['status' => 'selesai']) }}" class="inline-block py-1 hover:text-ink">Arsip yang sudah selesai</a></li>
                </ul>
            </div>
            <div>
                <p class="text-sm font-bold mb-3">Penyelenggara</p>
                <ul class="space-y-1 text-sm text-muted">
                    <li><a href="{{ auth()->check() ? route('events.create') : route('login') }}" class="inline-block py-1 hover:text-ink">Ajukan kegiatan</a></li>
                    <li><a href="{{ auth()->check() ? route('events.mine') : route('login') }}" class="inline-block py-1 hover:text-ink">Pantau pengajuan</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-line">
            <p class="max-w-6xl mx-auto px-5 py-4 text-xs text-muted">&copy; {{ now()->year }} EventHub, Tugas Besar Kelompok 09.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @include('partials.interaksi')
    @stack('scripts')
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
