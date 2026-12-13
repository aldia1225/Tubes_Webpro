@extends('layouts.app')

@section('title', 'Pengajuan saya · EventHub')

@php
    $tabAktif = 'border-ink text-ink';
    $tabBiasa = 'border-transparent text-muted hover:text-ink';
    $tabs = [
        '' => ['Semua', $jumlah->sum()],
        'pending' => ['Menunggu review', $jumlah['pending'] ?? 0],
        'accepted' => ['Disetujui', $jumlah['accepted'] ?? 0],
        'declined' => ['Ditolak', $jumlah['declined'] ?? 0],
    ];
@endphp

@section('content')
    <div class="bg-white border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight">Pengajuan saya</h1>
                    <p class="text-muted mt-2 max-w-[60ch]">Pantau status review, daftar peserta, dan penilaian untuk kegiatan yang Anda ajukan.</p>
                </div>
            </div>

            <nav class="relative mt-8 flex gap-1 overflow-x-auto tanpa-scrollbar" aria-label="Filter status" data-tab-bar="kelola">
                @foreach($tabs as $kunci => [$teks, $n])
                    <a href="{{ route('events.mine', array_filter(['status' => $kunci])) }}"
                       class="px-3 pb-3 border-b-2 text-sm font-semibold whitespace-nowrap {{ ($status ?? '') === $kunci ? $tabAktif : $tabBiasa }}" @if(($status ?? '') === $kunci) data-aktif aria-current="page" @endif>
                        {{ $teks }} <span class="text-muted font-medium tabular-nums">{{ $n }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-5 pt-8">
        @error('poster_baru')
            <div role="alert" class="mb-5 bg-white border border-line border-l-4 border-l-brand-600 rounded-md p-4 text-sm">{{ $message }}</div>
        @enderror

        @if($events->isEmpty())
            <div class="bg-white border border-line rounded-lg px-6 py-12 text-center">
                <p class="font-semibold">{{ $status ? 'Tidak ada pengajuan dengan status ini.' : 'Anda belum mengajukan kegiatan.' }}</p>
                <p class="text-sm text-muted mt-1">Ajukan event, lomba, beasiswa, atau lowongan magang. Admin akan meninjau sebelum ditampilkan.</p>
                <a href="{{ route('events.create') }}" class="inline-flex mt-5 h-10 items-center px-4 rounded-md bg-ink text-white text-sm font-semibold hover:bg-black">Ajukan kegiatan</a>
            </div>
        @else
            <div class="bg-white border border-line rounded-lg">
                <div class="hidden md:grid grid-cols-[120px_minmax(0,1fr)_150px_80px_120px_96px] gap-4 px-4 py-3 border-b border-line text-xs font-semibold text-muted">
                    <span class="col-span-2">Kegiatan</span>
                    <span>Status</span>
                    <span>Peserta</span>
                    <span>Penilaian</span>
                    <span></span>
                </div>

                <ul class="divide-y divide-line">
                    @foreach($events as $event)
                        @php
                            $disetujui = $event->status === 'accepted';
                        @endphp
                        <li class="p-4">
                            <div class="grid grid-cols-[96px_minmax(0,1fr)] md:grid-cols-[120px_minmax(0,1fr)_150px_80px_120px_96px] gap-x-4 gap-y-3 md:items-center">
                                <div class="poster-memuat w-full aspect-[16/9] rounded-md overflow-hidden bg-paper border border-line"><img data-poster src="{{ $event->posterUrl() }}" alt="" loading="lazy" class="w-full h-full object-cover"></div>

                                <div class="min-w-0">
                                    @include('partials.badge-kategori')
                                    <p class="font-semibold leading-snug truncate">
                                        @if($disetujui)
                                            <a href="{{ route('events.show', $event) }}" class="hover:text-brand-700">{{ $event->nama_event }}</a>
                                        @else
                                            {{ $event->nama_event }}
                                        @endif
                                    </p>
                                    @php
                                        $jadwal = $event->tanggal_mulai->translatedFormat('j M Y');
                                        if (! $event->tanggal_mulai->isSameDay($event->tanggal_selesai)) {
                                            $jadwal .= ' sampai '.$event->tanggal_selesai->translatedFormat('j M Y');
                                        }
                                    @endphp
                                    <p class="text-sm text-muted truncate">{{ $jadwal }}, {{ $event->isOnline() ? 'online' : $event->alamat_fisik }}</p>
                                </div>

                                <div class="col-start-2 md:col-start-auto flex flex-wrap items-center gap-x-4 gap-y-1 md:contents">
                                    <div>@include('partials.status-pengajuan', ['status' => $event->status])</div>

                                    <div class="text-sm">
                                        @if($disetujui)
                                            <span class="font-semibold tabular-nums">{{ $event->pendaftar_count }}</span>
                                            <span class="text-muted md:hidden">peserta</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>

                                    <div class="text-sm">
                                        @if($disetujui && $event->bisaDinilai() && $event->ulasan_count > 0)
                                            <span class="inline-flex items-center gap-1">
                                                <span class="text-yellow-400" aria-hidden="true">★</span>
                                                <span class="font-semibold tabular-nums">{{ number_format($event->ulasan_avg_rating, 1) }}</span>
                                                <span class="text-muted">({{ $event->ulasan_count }})</span>
                                            </span>
                                        @elseif($disetujui && $event->bisaDinilai())
                                            <span class="text-muted">Belum ada</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>

                                    <div class="md:text-right">
                                        <button type="button" data-panel="panel-{{ $event->id }}" aria-expanded="false" aria-controls="panel-{{ $event->id }}"
                                                data-label-buka="Kelola" data-label-tutup="Tutup"
                                                class="h-9 px-3 rounded-md border border-line text-sm font-semibold hover:bg-paper">
                                            <span data-label>Kelola</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @if($event->status === 'declined' && $event->alasan_tolak)
                                <div class="mt-3 md:ml-[136px] flex items-start gap-2 text-sm bg-brand-50 text-brand-800 rounded-md px-3 py-2.5">
                                    <i data-lucide="message-square-warning" class="w-4 h-4 mt-0.5 shrink-0"></i>
                                    <p><span class="font-semibold">Alasan ditolak:</span> {{ $event->alasan_tolak }}</p>
                                </div>
                            @endif

                            <div id="panel-{{ $event->id }}" class="panel-geser md:ml-[136px]" data-terbuka="false"><div><div class="pt-4">
                                @if($disetujui)
                                    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_280px]">
                                        <section class="border border-line rounded-md">
                                            <div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-line">
                                                <h2 class="text-sm font-bold">Peserta terdaftar <span class="text-muted font-medium">{{ $event->pendaftar_count }}</span></h2>
                                                @if($event->pendaftar->isNotEmpty())
                                                    <button type="button" class="salin-email inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline"
                                                            data-email="{{ $event->pendaftar->pluck('email')->implode(', ') }}">
                                                        <i data-lucide="copy" class="w-4 h-4"></i> <span>Salin semua email</span>
                                                    </button>
                                                @endif
                                            </div>
                                            @if($event->pendaftar->isEmpty())
                                                <p class="px-4 py-6 text-sm text-muted">Belum ada yang mendaftar.</p>
                                            @else
                                                <div class="max-h-64 overflow-auto">
                                                    <table class="w-full text-sm">
                                                        <thead class="text-left text-xs text-muted">
                                                            <tr>
                                                                <th class="font-semibold px-4 py-2">Nama</th>
                                                                <th class="font-semibold px-4 py-2 hidden sm:table-cell">Email</th>
                                                                <th class="font-semibold px-4 py-2 text-right">Mendaftar</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-line">
                                                            @foreach($event->pendaftar as $peserta)
                                                                <tr>
                                                                    <td class="px-4 py-2 font-medium">{{ $peserta->nama }}<span class="block sm:hidden text-xs text-muted font-normal break-all">{{ $peserta->email }}</span></td>
                                                                    <td class="px-4 py-2 text-muted hidden sm:table-cell">{{ $peserta->email }}</td>
                                                                    <td class="px-4 py-2 text-muted text-right whitespace-nowrap">{{ $peserta->pivot->created_at?->translatedFormat('j M Y') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </section>

                                        <section class="space-y-4">
                                            <form action="{{ route('events.poster', $event) }}" method="POST" enctype="multipart/form-data" class="border border-line rounded-md p-4">
                                                @csrf
                                                <label for="poster-{{ $event->id }}" class="text-sm font-bold">Ganti poster</label>
                                                <input id="poster-{{ $event->id }}" type="file" name="poster_baru" accept="image/*" required data-fokus
                                                       class="mt-2 block w-full text-sm file:mr-3 file:h-9 file:px-3 file:rounded-md file:border file:border-line file:bg-paper file:text-sm file:font-semibold">
                                                <button type="submit" class="mt-3 h-9 px-3 rounded-md bg-ink text-white text-sm font-semibold hover:bg-black">Simpan poster</button>
                                            </form>
                                            <div class="flex flex-col gap-2 text-sm">
                                                <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline">
                                                    <i data-lucide="eye" class="w-4 h-4"></i> Lihat halaman publik
                                                </a>
                                                @if($event->bisaDinilai() && $event->ulasan_count > 0)
                                                    <a href="{{ route('events.show', $event) }}#ulasan" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline">
                                                        <i data-lucide="message-square-text" class="w-4 h-4"></i> Baca {{ $event->ulasan_count }} ulasan peserta
                                                    </a>
                                                @endif
                                            </div>
                                        </section>
                                    </div>
                                @else
                                    <div class="border border-line rounded-md p-4 text-sm flex flex-wrap items-center justify-between gap-3">
                                        <p class="text-muted max-w-[60ch]">
                                            @if($event->status === 'pending')
                                                Pengajuan ini sedang ditinjau admin. Daftar peserta dan penggantian poster tersedia setelah disetujui.
                                            @else
                                                Perbaiki sesuai alasan di atas, lalu kirim sebagai pengajuan baru.
                                            @endif
                                        </p>
                                        <div class="flex items-center gap-4">
                                            <a href="{{ $event->dokumenUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline">
                                                <i data-lucide="file-text" class="w-4 h-4"></i> Dokumen yang dikirim
                                            </a>
                                            @if($event->status === 'declined')
                                                <a href="{{ route('events.create', ['kategori' => $event->kategori]) }}" class="h-9 px-3 inline-flex items-center rounded-md bg-ink text-white font-semibold hover:bg-black">Ajukan ulang</a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </main>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.salin-email').forEach(function (tombol) {
            tombol.addEventListener('click', async function () {
                const label = tombol.querySelector('span');
                try {
                    await navigator.clipboard.writeText(tombol.dataset.email);
                    label.textContent = 'Email tersalin';
                } catch (e) {
                    label.textContent = 'Gagal menyalin';
                }
                setTimeout(function () { label.textContent = 'Salin semua email'; }, 2000);
            });
        });
    </script>
@endpush
