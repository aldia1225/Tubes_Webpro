@extends('layouts.app')

@section('title', 'Masuk · EventHub')

@section('content')
    <main class="max-w-6xl mx-auto px-5 py-14 md:py-20 grid gap-12 md:grid-cols-[1fr_400px] items-start">
        <div class="hidden md:block pt-2">
            <h1 class="text-4xl font-extrabold tracking-tight leading-tight max-w-[16ch]">Masuk untuk mendaftar dan mengajukan kegiatan.</h1>
            <ul class="mt-8 space-y-4 text-muted max-w-[44ch]">
                <li class="flex gap-3">
                    <i data-lucide="calendar-check" class="w-5 h-5 text-ink shrink-0 mt-0.5"></i>
                    <span>Daftar event, lomba, beasiswa, dan magang, lalu pantau semuanya dari satu akun.</span>
                </li>
                <li class="flex gap-3">
                    <i data-lucide="star" class="w-5 h-5 text-ink shrink-0 mt-0.5"></i>
                    <span>Beri penilaian, saran, dan kritik setelah mengikuti kegiatan.</span>
                </li>
                <li class="flex gap-3">
                    <i data-lucide="send" class="w-5 h-5 text-ink shrink-0 mt-0.5"></i>
                    <span>Ajukan kegiatan organisasi Anda dan lihat siapa saja yang mendaftar.</span>
                </li>
            </ul>
        </div>

        <div class="bg-white border border-line rounded-lg p-6 sm:p-8">
            <h2 class="text-2xl font-extrabold tracking-tight md:text-xl">Masuk</h2>
            <p class="text-sm text-muted mt-1">Gunakan nama atau email yang terdaftar.</p>

            @error('username')
                <div role="alert" class="mt-5 flex items-start gap-2 text-sm bg-brand-50 text-brand-800 rounded-md px-3 py-2.5">
                    <i data-lucide="circle-alert" class="w-4 h-4 mt-0.5 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="username" class="text-sm font-semibold">Nama atau email</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                           class="mt-1.5 w-full h-11 px-3 rounded-md border border-line bg-white focus:border-ink focus:outline-none">
                </div>
                <div>
                    <label for="password" class="text-sm font-semibold">Password</label>
                    <div class="relative mt-1.5">
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"
                               class="w-full h-11 pl-3 pr-11 rounded-md border border-line bg-white focus:border-ink focus:outline-none">
                        <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 w-11 grid place-items-center text-muted hover:text-ink" aria-label="Tampilkan password" title="Tampilkan password">
                            <i data-lucide="eye" class="w-5 h-5 ikon-lihat"></i>
                            <i data-lucide="eye-off" class="w-5 h-5 ikon-sembunyi hidden"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="w-full h-11 rounded-md bg-brand-600 text-white font-semibold hover:bg-brand-700">Masuk</button>
            </form>

            <p class="text-sm text-muted mt-6">Belum punya akun? Hubungi admin EventHub.</p>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.getElementById('toggle-password').addEventListener('click', function () {
            const input = document.getElementById('password');
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            this.querySelector('.ikon-lihat').classList.toggle('hidden', tampil);
            this.querySelector('.ikon-sembunyi').classList.toggle('hidden', ! tampil);
            const label = tampil ? 'Sembunyikan password' : 'Tampilkan password';
            this.setAttribute('aria-label', label);
            this.setAttribute('title', label);
            input.focus();
        });
    </script>
@endpush
