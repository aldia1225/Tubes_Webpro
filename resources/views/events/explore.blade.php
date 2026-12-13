@extends('layouts.app')

@php
    $judul = $kategori ? \App\Models\Event::KATEGORI[$kategori]['label'] : 'Semua kegiatan';
    $total = $jumlah->sum();
    $tautan = fn (array $ubah) => route('events.explore', array_filter(array_merge(['q' => $cari, 'kategori' => $kategori, 'status' => $status === 'selesai' ? 'selesai' : null], $ubah)));
@endphp

@section('title', $judul.' · EventHub')

@section('content')
    <div class="bg-white border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pt-10 pb-0">
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $judul }}</h1>
            <p class="text-muted mt-2 max-w-[60ch]">
                {{ $kategori ? \App\Models\Event::KATEGORI[$kategori]['deskripsi'] : 'Semua info yang sudah disetujui admin, diurutkan dari yang paling dekat.' }}
            </p>

            <form action="{{ route('events.explore') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-2 max-w-2xl" role="search">
                @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
                @if($status === 'selesai')<input type="hidden" name="status" value="selesai">@endif
                <label for="cari" class="sr-only">Kata kunci</label>
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-5 h-5 text-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input id="cari" type="search" name="q" value="{{ $cari }}" placeholder="Nama kegiatan, penyelenggara, atau lokasi"
                           class="w-full h-11 pl-11 pr-3 rounded-md border border-line bg-white focus:border-ink focus:outline-none">
                </div>
                <button type="submit" class="h-11 px-5 rounded-md bg-ink text-white font-semibold hover:bg-black">Cari</button>
            </form>

            <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
                <nav class="relative flex gap-1 overflow-x-auto tanpa-scrollbar -mb-px" aria-label="Filter kategori" data-tab-bar="jelajahi">
                    @php($tabAktif = 'border-ink text-ink')
                    @php($tabBiasa = 'border-transparent text-muted hover:text-ink')
                    <a href="{{ $tautan(['kategori' => null]) }}" class="px-3 pb-3 border-b-2 text-sm font-semibold whitespace-nowrap {{ $kategori ? $tabBiasa : $tabAktif }}" @unless($kategori) data-aktif aria-current="page" @endunless>
                        Semua <span class="text-muted font-medium">{{ $total }}</span>
                    </a>
                    @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                        <a href="{{ $tautan(['kategori' => $kunci]) }}" class="px-3 pb-3 border-b-2 text-sm font-semibold whitespace-nowrap {{ $kategori === $kunci ? $tabAktif : $tabBiasa }}" @if($kategori === $kunci) data-aktif aria-current="page" @endif>
                            {{ $info['label'] }} <span class="text-muted font-medium">{{ $jumlah[$kunci] ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="inline-flex mb-3 rounded-md border border-line p-0.5 text-sm font-semibold" role="group" aria-label="Status">
                    <a href="{{ $tautan(['status' => null]) }}" class="px-3 py-1.5 rounded {{ $status === 'aktif' ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">Masih berjalan</a>
                    <a href="{{ $tautan(['status' => 'selesai']) }}" class="px-3 py-1.5 rounded {{ $status === 'selesai' ? 'bg-ink text-white' : 'text-muted hover:text-ink' }}">Sudah selesai</a>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-5 pt-8">
        @if($cari !== '')
            <p class="text-sm text-muted mb-5">
                {{ $events->total() }} hasil untuk "<span class="text-ink font-semibold">{{ $cari }}</span>".
                <a href="{{ $tautan(['q' => null]) }}" class="text-brand-700 font-semibold hover:underline">Hapus pencarian</a>
            </p>
        @endif

        @if($events->isEmpty())
            <div class="bg-white border border-line rounded-lg p-10 text-center">
                <i data-lucide="search-x" class="w-8 h-8 mx-auto text-muted"></i>
                <p class="font-semibold mt-3">
                    {{ $status === 'selesai' ? 'Belum ada kegiatan yang selesai di sini.' : 'Belum ada yang dibuka di kategori ini.' }}
                </p>
                <p class="text-sm text-muted mt-1">Coba kata kunci lain, pilih kategori berbeda, atau lihat yang {{ $status === 'selesai' ? 'masih berjalan' : 'sudah selesai' }}.</p>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($events as $event)
                    @include('partials.kartu-event')
                @endforeach
            </div>

            <div class="mt-10">
                {{ $events->links() }}
            </div>
        @endif
    </main>
@endsection
