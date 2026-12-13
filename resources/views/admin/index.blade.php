@extends('layouts.app')

@section('title', 'Tinjau pengajuan · EventHub')

@php
    $tabAktif = 'border-ink text-ink';
    $tabBiasa = 'border-transparent text-muted hover:text-ink';
    $tabs = [
        'pending' => ['Menunggu review', $jumlah['pending'] ?? 0],
        'accepted' => ['Disetujui', $jumlah['accepted'] ?? 0],
        'declined' => ['Ditolak', $jumlah['declined'] ?? 0],
        'semua' => ['Semua', $jumlah->sum()],
    ];
@endphp

@section('content')
    <div class="bg-white border-b border-line">
        <div class="max-w-6xl mx-auto px-5 pt-10">
            <h1 class="text-3xl font-extrabold tracking-tight">Tinjau pengajuan</h1>
            <p class="text-muted mt-2 max-w-[60ch]">
                @if(($jumlah['pending'] ?? 0) > 0)
                    {{ $jumlah['pending'] }} pengajuan menunggu keputusan Anda. Pengajuan yang disetujui langsung tampil untuk mahasiswa.
                @else
                    Tidak ada pengajuan yang menunggu. Pengajuan baru akan muncul di tab pertama.
                @endif
            </p>

            <nav class="relative mt-8 flex gap-1 overflow-x-auto tanpa-scrollbar" aria-label="Filter status" data-tab-bar="admin">
                @foreach($tabs as $kunci => [$teks, $n])
                    <a href="{{ route('admin.index', ['status' => $kunci]) }}"
                       class="px-3 pb-3 border-b-2 text-sm font-semibold whitespace-nowrap {{ $status === $kunci ? $tabAktif : $tabBiasa }}" @if($status === $kunci) data-aktif aria-current="page" @endif>
                        {{ $teks }}
                        <span class="{{ $kunci === 'pending' && $n > 0 ? 'ml-0.5 inline-grid place-items-center min-w-5 h-5 px-1.5 rounded-full bg-brand-600 text-white text-xs' : 'text-muted font-medium' }} tabular-nums">{{ $n }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-5 pt-8">
        @error('alasan')
            <div role="alert" class="mb-5 bg-white border border-line border-l-4 border-l-brand-600 rounded-md p-4 text-sm">{{ $message }}</div>
        @enderror

        @if($events->isEmpty())
            <div class="bg-white border border-line rounded-lg px-6 py-12 text-center">
                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-muted"></i>
                <p class="font-semibold mt-3">Tidak ada pengajuan di sini.</p>
                <p class="text-sm text-muted mt-1">Pilih tab lain untuk melihat pengajuan dengan status berbeda.</p>
            </div>
        @else
            <div class="bg-white border border-line rounded-lg">
                <div class="hidden md:grid grid-cols-[120px_minmax(0,1fr)_190px_150px_104px] gap-4 px-4 py-3 border-b border-line text-xs font-semibold text-muted">
                    <span class="col-span-2">Pengajuan</span>
                    <span>Jadwal</span>
                    <span>Status</span>
                    <span></span>
                </div>

                <ul class="divide-y divide-line">
                    @foreach($events as $event)
                        @php
                            $menunggu = $event->status === 'pending';
                        @endphp
                        <li class="p-4 {{ $menunggu ? 'bg-amber-50/40' : '' }}">
                            <div class="grid grid-cols-[96px_minmax(0,1fr)] md:grid-cols-[120px_minmax(0,1fr)_190px_150px_104px] gap-x-4 gap-y-3 md:items-center">
                                <div class="poster-memuat w-full aspect-[16/9] rounded-md overflow-hidden bg-paper border border-line"><img data-poster src="{{ $event->posterUrl() }}" alt="" loading="lazy" class="w-full h-full object-cover"></div>

                                <div class="min-w-0">
                                    @include('partials.badge-kategori')
                                    <p class="font-semibold leading-snug truncate">{{ $event->nama_event }}</p>
                                    <p class="text-sm text-muted truncate">{{ $event->user->nama }}{{ $event->penyelenggara ? ' untuk '.$event->penyelenggara : '' }}, diajukan {{ $event->created_at->diffForHumans() }}</p>
                                </div>

                                <div class="col-start-2 md:col-start-auto flex flex-wrap items-center gap-x-4 gap-y-1 md:contents">
                                    <p class="text-sm">
                                        <span class="font-medium">{{ $event->tanggal_mulai->translatedFormat('j M Y, H:i') }}</span>
                                        <span class="block text-muted">{{ $event->isOnline() ? 'Online' : \Illuminate\Support\Str::limit($event->alamat_fisik, 28) }}</span>
                                    </p>

                                    <div>
                                        @include('partials.status-pengajuan', ['status' => $event->status])
                                        @if($event->status === 'accepted')
                                            <span class="block text-xs text-muted mt-0.5">{{ $event->pendaftar_count }} peserta</span>
                                        @endif
                                    </div>

                                    <div class="md:text-right">
                                        <button type="button" data-panel="tinjau-{{ $event->id }}" aria-expanded="false" aria-controls="tinjau-{{ $event->id }}"
                                                data-label-buka="{{ $menunggu ? 'Tinjau' : 'Detail' }}" data-label-tutup="Tutup"
                                                class="h-9 px-3 rounded-md text-sm font-semibold {{ $menunggu ? 'bg-ink text-white hover:bg-black' : 'border border-line hover:bg-paper' }}">
                                            <span data-label>{{ $menunggu ? 'Tinjau' : 'Detail' }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @if($event->status === 'declined' && $event->alasan_tolak)
                                <p class="mt-3 md:ml-[136px] text-sm text-brand-800"><span class="font-semibold">Alasan ditolak:</span> {{ $event->alasan_tolak }}</p>
                            @endif

                            <div id="tinjau-{{ $event->id }}" class="panel-geser md:ml-[136px]" data-terbuka="false"><div><div class="pt-4">
                                <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_300px]">
                                <div class="border border-line rounded-md bg-white divide-y divide-line text-sm">
                                    <dl class="grid sm:grid-cols-2 gap-4 p-4">
                                        <div>
                                            <dt class="text-muted">{{ $event->isProgram() ? 'Periode pendaftaran' : 'Pelaksanaan' }}</dt>
                                            <dd class="font-medium mt-0.5">{{ $event->tanggal_mulai->translatedFormat('j M Y, H:i') }} sampai {{ $event->tanggal_selesai->translatedFormat('j M Y, H:i') }}</dd>
                                        </div>
                                        @unless($event->isProgram())
                                            <div>
                                                <dt class="text-muted">Batas pendaftaran</dt>
                                                <dd class="font-medium mt-0.5">{{ $event->batasPendaftaran()->translatedFormat('j M Y, H:i') }}{{ $event->batas_daftar ? '' : ' (otomatis H-1)' }}</dd>
                                            </div>
                                        @endunless
                                        <div>
                                            <dt class="text-muted">Lokasi</dt>
                                            <dd class="font-medium mt-0.5">
                                                @if($event->isOnline())
                                                    Online
                                                @else
                                                    {{ $event->alamat_fisik }}
                                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->koordinat_gmaps) }}" target="_blank" rel="noopener" class="block text-brand-700 font-semibold hover:underline mt-0.5">Cek titik di Google Maps</a>
                                                @endif
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="text-muted">Pengaju</dt>
                                            <dd class="font-medium mt-0.5">{{ $event->user->nama }} <span class="block text-muted font-normal">{{ $event->user->email }}</span></dd>
                                        </div>
                                    </dl>
                                    <div class="p-4">
                                        <p class="text-muted">Deskripsi</p>
                                        <p class="mt-1 leading-relaxed whitespace-pre-line max-h-56 overflow-y-auto">{{ $event->rundown }}</p>
                                    </div>
                                    @if($event->benefit)
                                        <div class="p-4">
                                            <p class="text-muted">Benefit atau hadiah</p>
                                            <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $event->benefit }}</p>
                                        </div>
                                    @endif
                                    <div class="p-4 flex flex-wrap gap-x-5 gap-y-2">
                                        <a href="{{ $event->posterUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline"><i data-lucide="image" class="w-4 h-4"></i> Poster ukuran penuh</a>
                                        <a href="{{ $event->dokumenUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline"><i data-lucide="file-text" class="w-4 h-4"></i> Dokumen pendukung (PDF)</a>
                                        @if($event->link_eksternal)
                                            <a href="{{ $event->link_eksternal }}" target="_blank" rel="noopener nofollow" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline"><i data-lucide="external-link" class="w-4 h-4"></i> Link pendaftaran</a>
                                        @endif
                                        @if($event->status === 'accepted')
                                            <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:underline"><i data-lucide="eye" class="w-4 h-4"></i> Halaman publik</a>
                                        @endif
                                    </div>
                                </div>

                                @if($menunggu)
                                    <div class="border border-line rounded-md bg-white p-4 space-y-4 self-start">
                                        <p class="text-sm font-bold">Keputusan</p>
                                        <form action="{{ route('admin.accept', $event) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full h-10 rounded-md bg-kat-magang text-white text-sm font-semibold hover:brightness-95">Setujui dan tampilkan</button>
                                        </form>
                                        <form action="{{ route('admin.decline', $event) }}" method="POST" class="pt-4 border-t border-line">
                                            @csrf
                                            <label for="alasan-{{ $event->id }}" class="text-sm font-semibold">Alasan penolakan</label>
                                            <textarea id="alasan-{{ $event->id }}" name="alasan" rows="3" required maxlength="1000"
                                                      class="mt-1.5 w-full border border-line rounded-md p-2.5 text-sm focus:border-ink focus:outline-none"
                                                      placeholder="Contoh: Poster belum mencantumkan tanggal dan narahubung."></textarea>
                                            <button type="submit" class="mt-2 w-full h-10 rounded-md border border-brand-200 text-brand-700 text-sm font-semibold hover:bg-brand-50">Tolak pengajuan</button>
                                        </form>
                                    </div>
                                @endif
                                </div>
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
@endpush
