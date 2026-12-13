@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-line">
        <div class="max-w-6xl mx-auto px-5 py-10 md:py-12 grid gap-8 lg:gap-12 lg:grid-cols-[1.15fr_1fr] items-center">
            <div>
                <h1 class="text-[2.25rem] md:text-5xl font-extrabold tracking-tight leading-[1.08] max-w-[14ch]">
                    Cari kegiatan kampus, daftar sebelum ditutup.
                </h1>
                <p class="mt-5 text-lg text-muted max-w-[46ch] leading-relaxed">
                    Event, lomba, beasiswa, dan magang yang sudah diperiksa admin, lengkap dengan jadwal dan batas pendaftarannya.
                </p>

                <form action="{{ route('events.explore') }}" method="GET" class="mt-8 flex flex-col sm:flex-row gap-2 max-w-xl" role="search">
                    <label for="cari-beranda" class="sr-only">Kata kunci</label>
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-5 h-5 text-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input id="cari-beranda" type="search" name="q" placeholder="Nama kegiatan, penyelenggara, atau lokasi"
                               class="w-full h-12 pl-11 pr-3 rounded-md border border-line bg-white focus:border-ink focus:outline-none">
                    </div>
                    <label for="kategori-beranda" class="sr-only">Kategori</label>
                    <select id="kategori-beranda" name="kategori" class="h-12 px-3 rounded-md border border-line bg-white text-sm font-medium focus:border-ink focus:outline-none">
                        <option value="">Semua kategori</option>
                        @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                            <option value="{{ $kunci }}">{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="h-12 px-6 rounded-md bg-brand-600 text-white font-semibold hover:bg-brand-700">Cari</button>
                </form>
                <div class="mt-8" aria-labelledby="judul-kategori">
                    <h2 id="judul-kategori" class="text-sm font-semibold text-muted mb-3">Telusuri per kategori</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                            @php
                                $n = $jumlahPerKategori[$kunci] ?? 0;
                            @endphp
                            <a href="{{ route('events.explore', ['kategori' => $kunci]) }}"
                               class="inline-flex items-center gap-2 h-10 pl-3 pr-3.5 rounded-md bg-white border border-line hover:border-ink">
                                <i data-lucide="{{ $info['ikon'] }}" class="w-[18px] h-[18px] {{ $info['teks'] }}"></i>
                                <span class="font-semibold text-sm">{{ $info['label'] }}</span>
                                <span class="text-sm tabular-nums {{ $n > 0 ? 'text-ink' : 'text-muted' }}">{{ $n }}</span>
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('events.explore', ['status' => 'selesai']) }}" class="inline-block mt-3 text-sm font-semibold text-muted hover:text-ink">Lihat arsip kegiatan yang sudah selesai</a>
                </div>
            </div>

            <aside class="border border-line rounded-lg overflow-hidden">
                <div class="flex items-center justify-between gap-3 px-5 py-3.5 bg-brand-600 text-white">
                    <h2 class="font-bold">Segera ditutup</h2>
                    <a href="{{ route('events.explore') }}" class="inline-flex items-center h-9 px-3.5 rounded-md bg-brand-800 text-white text-sm font-semibold hover:bg-[#5E0B0F] focus-visible:outline-white">Lihat semua</a>
                </div>
                @forelse($segeraDitutup as $item)
                    <a href="{{ route('events.show', $item) }}" class="flex items-center gap-4 px-5 py-4 hover:bg-paper {{ $loop->last ? '' : 'border-b border-line' }}">
                        @include('partials.tanggal', ['tanggal' => $item->batasPendaftaran(), 'warna' => $item->infoKategori()['latar'], 'animasi' => $loop->index])
                        <div class="min-w-0 flex-1">
                            @include('partials.badge-kategori', ['event' => $item])
                            <p class="font-semibold leading-snug truncate">{{ $item->nama_event }}</p>
                            <p class="text-sm tabular-nums {{ $item->batasMendesak() ? 'text-brand-700 font-semibold' : 'text-muted' }}" @if($item->batasDalamSehari()) data-hitung-mundur="{{ $item->batasPendaftaran()->toIso8601String() }}" @endif>{{ $item->labelBatas() }}</p>
                        </div>
                    </a>
                @empty
                    <p class="px-5 py-8 text-sm text-muted">Tidak ada pendaftaran yang sedang dibuka. Cek lagi nanti, atau lihat arsip kegiatan yang sudah lewat.</p>
                @endforelse
            </aside>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-5 pt-12" aria-labelledby="judul-mendatang">
        <div class="flex items-end justify-between gap-4 mb-5">
            <h2 id="judul-mendatang" class="text-2xl font-extrabold tracking-tight">Akan datang</h2>
            <a href="{{ route('events.explore') }}" class="text-sm font-semibold text-brand-700 hover:underline">Jelajahi semua</a>
        </div>

        @if($mendatang->isEmpty())
            <div class="bg-white border border-line rounded-lg p-10 text-center">
                <p class="font-semibold">Belum ada kegiatan yang dijadwalkan.</p>
                <p class="text-sm text-muted mt-1">Punya acara, lomba, atau lowongan? Ajukan agar mahasiswa lain bisa ikut.</p>
                <a href="{{ auth()->check() ? route('events.create') : route('login') }}" class="inline-flex mt-4 h-10 items-center px-4 rounded-md bg-ink text-white text-sm font-semibold">Ajukan kegiatan</a>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($mendatang as $event)
                    @include('partials.kartu-event')
                @endforeach
            </div>
        @endif
    </section>

    @if($baruSelesai->isNotEmpty())
        <section class="max-w-6xl mx-auto px-5 pt-14" aria-labelledby="judul-selesai">
            <div class="flex items-end justify-between gap-4 mb-1">
                <h2 id="judul-selesai" class="text-2xl font-extrabold tracking-tight">Baru selesai</h2>
                <a href="{{ route('events.explore', ['status' => 'selesai']) }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat arsip</a>
            </div>
            <p class="text-sm text-muted mb-5">Peserta bisa memberi penilaian, saran, dan kritik. Kegiatan tampil di sini selama {{ \App\Models\Event::HARI_TAMPIL_SETELAH_SELESAI }} hari setelah selesai.</p>

            <div class="bg-white border border-line rounded-lg divide-y divide-line">
                @foreach($baruSelesai as $item)
                    @php($ikut = in_array($item->id, $terdaftar))
                    @php($dinilai = in_array($item->id, $sudahDinilai))
                    <div class="flex flex-wrap items-center gap-4 px-5 py-4">
                        @include('partials.tanggal', ['tanggal' => $item->selesaiPada(), 'warna' => 'bg-zinc-500'])
                        <div class="min-w-0 flex-1">
                            @include('partials.badge-kategori', ['event' => $item])
                            <a href="{{ route('events.show', $item) }}" class="block font-semibold hover:text-brand-700 truncate">{{ $item->nama_event }}</a>
                            <p class="text-sm text-muted flex items-center gap-2">
                                @if($item->ulasan_count > 0)
                                    @include('partials.bintang', ['nilai' => $item->ulasan_avg_rating, 'ukuran' => 'text-sm'])
                                    <span>{{ number_format($item->ulasan_avg_rating, 1) }} dari {{ $item->ulasan_count }} penilaian</span>
                                @else
                                    Belum ada penilaian
                                @endif
                            </p>
                        </div>
                        @if($ikut)
                            <a href="{{ route('events.show', $item) }}#ulasan"
                               class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-md text-sm font-semibold {{ $dinilai ? 'border border-line text-muted hover:bg-paper' : 'bg-ink text-white hover:bg-black' }}">
                                <i data-lucide="{{ $dinilai ? 'pencil' : 'star' }}" class="w-4 h-4"></i>
                                {{ $dinilai ? 'Ubah penilaian' : 'Beri penilaian' }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
