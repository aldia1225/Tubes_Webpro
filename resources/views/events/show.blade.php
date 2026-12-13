@extends('layouts.app')

@php
    $info = $event->infoKategori();
    $program = $event->isProgram();
    $adalahAdmin = auth()->check() && auth()->user()->isAdmin();
    $bukaDaftar = ! $event->sudahSelesai() && ! $event->pendaftaranTutup() && ! $sudahDaftar && ! $adalahAdmin;
    $tampilBarAksi = $bukaDaftar || $bolehNilai;
@endphp

@section('title', $event->nama_event.' · EventHub')

@push('head')
    @if($tampilBarAksi)
        <style>@media (max-width: 1023px) { body { padding-bottom: calc(76px + env(safe-area-inset-bottom)); } }</style>
    @endif
    @unless($event->isOnline())
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endunless
@endpush

@section('content')
    <div class="bg-white border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-5 py-6 sm:py-8">
            <nav class="text-sm text-muted flex items-center gap-1.5" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <a href="{{ route('events.explore', ['kategori' => $event->kategori]) }}" class="hover:text-ink">{{ $info['label'] }}</a>
            </nav>

            <div class="mt-5 flex gap-5 items-start">
                @include('partials.tanggal', ['tanggal' => $event->tanggal_mulai, 'warna' => $info['latar'], 'besar' => true])
                <div class="min-w-0">
                    @include('partials.badge-kategori')
                    <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight leading-tight mt-1 break-words">{{ $event->nama_event }}</h1>
                    <p class="text-muted mt-2">
                        Diselenggarakan oleh <span class="text-ink font-semibold">{{ $event->namaPenyelenggara() }}</span>
                        @if($event->penyelenggara)
                            <span class="text-sm">(diajukan {{ $event->user->nama }})</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-5 py-8 grid grid-cols-[minmax(0,1fr)] gap-8 lg:grid-cols-[minmax(0,1fr)_340px] items-start">
        <div class="space-y-8 min-w-0">
            <div class="poster-memuat rounded-lg border border-line bg-zinc-100 overflow-hidden min-h-[160px] sm:min-h-[240px] grid place-items-center"><img data-poster src="{{ $event->posterUrl() }}" alt="Poster {{ $event->nama_event }}" class="w-full max-h-[480px] object-contain mx-auto"></div>

            <section>
                <h2 class="text-xl font-bold mb-3">{{ $program ? 'Deskripsi dan persyaratan' : 'Deskripsi dan susunan acara' }}</h2>
                <div class="bg-white border border-line rounded-lg p-5 text-[15px] leading-7 whitespace-pre-line">{{ $event->rundown }}</div>
            </section>

            @if($event->benefit)
                <section>
                    <h2 class="text-xl font-bold mb-3">
                        {{ ['event' => 'Fasilitas peserta', 'lomba' => 'Hadiah', 'beasiswa' => 'Cakupan beasiswa', 'magang' => 'Benefit magang'][$event->kategori] ?? 'Benefit' }}
                    </h2>
                    <div class="bg-white border border-line rounded-lg p-5 text-[15px] leading-7 whitespace-pre-line">{{ $event->benefit }}</div>
                </section>
            @endif

            @unless($event->isOnline())
                <section>
                    <h2 class="text-xl font-bold mb-3">Lokasi</h2>
                    <div class="bg-white border border-line rounded-lg overflow-hidden">
                        <div id="map" class="w-full h-64 z-0"></div>
                        <div class="p-4 flex flex-wrap items-center justify-between gap-3 border-t border-line">
                            <p class="text-sm">{{ $event->alamat_fisik }}</p>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->koordinat_gmaps) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline">
                                <i data-lucide="navigation" class="w-4 h-4"></i> Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </section>
            @endunless

            @if($event->bisaDinilai())
                <section id="ulasan" class="scroll-mt-24">
                    <div class="flex flex-wrap items-end justify-between gap-3 mb-3">
                        <h2 class="text-xl font-bold">Penilaian peserta</h2>
                        @if($event->ulasan->isNotEmpty())
                            <p class="flex items-center gap-2 text-sm">
                                @include('partials.bintang', ['nilai' => $event->ulasan->avg('rating'), 'ukuran' => 'text-lg'])
                                <span class="font-bold text-base">{{ number_format($event->ulasan->avg('rating'), 1) }}</span>
                                <span class="text-muted">dari {{ $event->ulasan->count() }} penilaian</span>
                            </p>
                        @endif
                    </div>

                    <div class="bg-white border border-line rounded-lg">
                        @if($bolehNilai)
                            <form action="{{ route('events.review', $event) }}" method="POST" class="p-5 border-b border-line space-y-4">
                                @csrf
                                <p class="font-semibold">{{ $ulasanSaya ? 'Ubah penilaian Anda' : 'Bagaimana kegiatan ini menurut Anda?' }}</p>

                                @if($errors->any())
                                    <p class="text-sm text-brand-700">{{ $errors->first() }}</p>
                                @endif

                                @php
                                    $nilaiAwal = (int) old('rating', $ulasanSaya?->rating ?? 0);
                                @endphp
                                <fieldset>
                                    <legend class="sr-only">Jumlah bintang</legend>
                                    <div class="flex gap-1 text-3xl leading-none" id="pilih-bintang">
                                        @for($i = 1; $i <= 5; $i++)
                                            <label class="cursor-pointer select-none">
                                                <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" {{ $nilaiAwal === $i ? 'checked' : '' }}>
                                                <span data-nilai="{{ $i }}" class="bintang inline-block rounded peer-focus-visible:ring-2 peer-focus-visible:ring-brand-600 {{ $i <= $nilaiAwal ? 'text-yellow-400' : 'text-zinc-300' }}" aria-hidden="true">★</span>
                                                <span class="sr-only">{{ $i }} bintang</span>
                                            </label>
                                        @endfor
                                    </div>
                                </fieldset>

                                <div>
                                    <label for="komentar" class="text-sm font-semibold">Saran dan kritik <span class="text-muted font-normal">(opsional)</span></label>
                                    <textarea id="komentar" name="komentar" rows="4" maxlength="1000" class="mt-1.5 w-full border border-line rounded-md p-3 text-sm focus:border-ink focus:outline-none" placeholder="Apa yang sudah baik, dan apa yang perlu diperbaiki penyelenggara?">{{ old('komentar', $ulasanSaya?->komentar) }}</textarea>
                                </div>

                                <button type="submit" class="h-10 px-5 rounded-md bg-ink text-white text-sm font-semibold hover:bg-black">
                                    {{ $ulasanSaya ? 'Simpan perubahan' : 'Kirim penilaian' }}
                                </button>
                            </form>
                        @elseif(! $event->sudahSelesai())
                            <p class="p-5 border-b border-line text-sm text-muted">Penilaian dibuka untuk peserta setelah kegiatan selesai, {{ $event->selesaiPada()->translatedFormat('j F Y, H:i') }} WIB.</p>
                        @elseif(auth()->check() && ! auth()->user()->isAdmin())
                            <p class="p-5 border-b border-line text-sm text-muted">Hanya peserta yang terdaftar yang bisa memberi penilaian.</p>
                        @elseif(! auth()->check())
                            <p class="p-5 border-b border-line text-sm text-muted"><a href="{{ route('login') }}" class="text-brand-700 font-semibold hover:underline">Masuk</a> sebagai peserta untuk memberi penilaian.</p>
                        @endif

                        @forelse($event->ulasan as $ulasan)
                            <div class="p-5 {{ $loop->last ? '' : 'border-b border-line' }}">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-paper border border-line grid place-items-center font-bold text-sm">{{ mb_strtoupper(mb_substr($ulasan->user->nama, 0, 1)) }}</span>
                                        <div>
                                            <p class="font-semibold text-sm">{{ $ulasan->user->nama }}</p>
                                            @include('partials.bintang', ['nilai' => $ulasan->rating, 'ukuran' => 'text-sm'])
                                        </div>
                                    </div>
                                    <time class="text-xs text-muted" datetime="{{ $ulasan->updated_at->toDateString() }}">{{ $ulasan->updated_at->translatedFormat('j M Y') }}</time>
                                </div>
                                @if($ulasan->komentar)
                                    <p class="text-sm mt-3 leading-relaxed whitespace-pre-line">{{ $ulasan->komentar }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="p-5 text-sm text-muted">Belum ada penilaian untuk kegiatan ini.</p>
                        @endforelse
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-4 lg:sticky lg:top-24 min-w-0">
            <div class="bg-white border border-line rounded-lg">
                <dl class="divide-y divide-line text-sm">
                    <div class="p-4 flex gap-3">
                        <i data-lucide="calendar-days" class="w-5 h-5 text-muted shrink-0"></i>
                        <div>
                            <dt class="text-muted">{{ $program ? 'Periode pendaftaran' : 'Waktu pelaksanaan' }}</dt>
                            <dd class="font-semibold mt-0.5">
                                {{ $event->tanggal_mulai->translatedFormat('j M Y, H:i') }}<br>
                                sampai {{ $event->tanggal_selesai->translatedFormat('j M Y, H:i') }} WIB
                            </dd>
                        </div>
                    </div>
                    @unless($program)
                        <div class="p-4 flex gap-3">
                            <i data-lucide="clock" class="w-5 h-5 text-muted shrink-0"></i>
                            <div>
                                <dt class="text-muted">Batas pendaftaran</dt>
                                <dd class="font-semibold mt-0.5">{{ $event->batasPendaftaran()->translatedFormat('j M Y, H:i') }} WIB</dd>
                            </div>
                        </div>
                    @endunless
                    <div class="p-4 flex gap-3">
                        <i data-lucide="{{ $event->isOnline() ? 'globe' : 'map-pin' }}" class="w-5 h-5 text-muted shrink-0"></i>
                        <div>
                            <dt class="text-muted">Lokasi</dt>
                            <dd class="font-semibold mt-0.5">{{ $event->isOnline() ? 'Online' : $event->alamat_fisik }}</dd>
                        </div>
                    </div>
                </dl>

                <div class="p-4 border-t border-line space-y-2">
                    @if($event->sudahSelesai())
                        <p class="text-sm font-semibold text-muted">{{ $program ? 'Pendaftaran sudah ditutup.' : 'Kegiatan ini sudah selesai.' }}</p>
                        @if($bolehNilai)
                            <a href="#ulasan" class="flex items-center justify-center gap-1.5 h-11 rounded-md bg-ink text-white text-sm font-semibold hover:bg-black">
                                <i data-lucide="star" class="w-4 h-4"></i> {{ $ulasanSaya ? 'Ubah penilaian' : 'Beri penilaian' }}
                            </a>
                        @endif
                    @elseif($sudahDaftar)
                        <p class="flex items-center gap-2 text-sm font-semibold text-kat-magang"><i data-lucide="circle-check" class="w-5 h-5"></i> Anda sudah terdaftar.</p>
                    @elseif($event->pendaftaranTutup())
                        <p class="text-sm font-semibold {{ $event->pendaftaranBelumDibuka() ? 'text-ink' : 'text-muted' }}">{{ $event->labelBatas() }}</p>
                    @elseif(! auth()->check())
                        <a href="{{ route('login') }}" class="flex items-center justify-center h-11 rounded-md bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Masuk untuk mendaftar</a>
                        <p class="text-xs text-muted text-center tabular-nums" @if($event->batasDalamSehari()) data-hitung-mundur="{{ $event->batasPendaftaran()->toIso8601String() }}" @endif>{{ $event->labelBatas() }}</p>
                    @elseif(auth()->user()->isAdmin())
                        <p class="text-sm text-muted">Akun admin tidak bisa mendaftar.</p>
                    @else
                        <form action="{{ route('events.register', $event) }}" method="POST" data-daftar-ajax>
                            @csrf
                            <button type="submit" class="w-full h-11 rounded-md bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700 disabled:opacity-70 disabled:cursor-wait">{{ $program ? 'Tandai saya mendaftar' : 'Daftar sekarang' }}</button>
                        </form>
                        <p data-info-batas class="text-xs text-center tabular-nums {{ $event->batasMendesak() ? 'text-brand-700 font-semibold' : 'text-muted' }}" @if($event->batasDalamSehari()) data-hitung-mundur="{{ $event->batasPendaftaran()->toIso8601String() }}" @endif>{{ $event->labelBatas() }}</p>
                    @endif

                    @if($event->link_eksternal && ! $event->sudahSelesai())
                        <a href="{{ $event->link_eksternal }}" target="_blank" rel="noopener nofollow" class="flex items-center justify-center gap-1.5 h-11 rounded-md border border-line text-sm font-semibold hover:bg-paper">
                            Buka halaman pendaftaran resmi <i data-lucide="external-link" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white border border-line rounded-lg p-4">
                <p class="text-sm text-muted">Reputasi penyelenggara</p>
                @if($skorEo && $skorEo->jumlah > 0)
                    <p class="flex items-center gap-2 mt-1">
                        <span class="text-2xl font-extrabold">{{ number_format($skorEo->rata, 1) }}</span>
                        @include('partials.bintang', ['nilai' => $skorEo->rata, 'ukuran' => 'text-lg'])
                    </p>
                    <p class="text-xs text-muted mt-0.5">{{ $skorEo->jumlah }} penilaian dari {{ $skorEo->jumlah_event }} kegiatan oleh {{ $event->user->nama }}</p>
                @else
                    <p class="text-sm font-semibold mt-1">Belum ada penilaian</p>
                    <p class="text-xs text-muted mt-0.5">Skor muncul setelah peserta menilai kegiatan dari {{ $event->user->nama }}.</p>
                @endif
            </div>

            @if($terkait->isNotEmpty())
                <div class="bg-white border border-line rounded-lg">
                    <p class="px-4 pt-4 pb-2 font-bold text-sm">{{ $info['label'] }} lainnya</p>
                    @foreach($terkait as $lain)
                        <a href="{{ route('events.show', $lain) }}" class="flex items-center gap-3 px-4 py-3 border-t border-line hover:bg-paper">
                            @include('partials.tanggal', ['tanggal' => $lain->tanggal_mulai, 'warna' => $info['latar']])
                            <div class="min-w-0">
                                <p class="text-sm font-semibold truncate">{{ $lain->nama_event }}</p>
                                <p class="text-xs text-muted">{{ $lain->labelBatas() }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>
    </div>

    @if($tampilBarAksi)
        <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-line px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] flex items-center gap-3">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold truncate">{{ $event->nama_event }}</p>
                @if($bolehNilai)
                    <p class="text-xs text-muted">Kegiatan sudah selesai</p>
                @else
                    <p data-info-batas class="text-xs tabular-nums {{ $event->batasMendesak() ? 'text-brand-700 font-semibold' : 'text-muted' }}" @if($event->batasDalamSehari()) data-hitung-mundur="{{ $event->batasPendaftaran()->toIso8601String() }}" @endif>{{ $event->labelBatas() }}</p>
                @endif
            </div>
            @if($bolehNilai)
                <a href="#ulasan" class="shrink-0 inline-flex items-center gap-1.5 h-11 px-4 rounded-md bg-ink text-white text-sm font-semibold">
                    <i data-lucide="star" class="w-4 h-4"></i> {{ $ulasanSaya ? 'Ubah penilaian' : 'Beri penilaian' }}
                </a>
            @elseif(! auth()->check())
                <a href="{{ route('login') }}" class="shrink-0 inline-flex items-center h-11 px-4 rounded-md bg-brand-600 text-white text-sm font-semibold">Masuk untuk daftar</a>
            @else
                <form action="{{ route('events.register', $event) }}" method="POST" data-daftar-ajax class="shrink-0">
                    @csrf
                    <button type="submit" class="h-11 px-5 rounded-md bg-brand-600 text-white text-sm font-semibold disabled:opacity-70 disabled:cursor-wait">{{ $program ? 'Tandai mendaftar' : 'Daftar' }}</button>
                </form>
            @endif
        </div>
    @endif
@endsection

@push('scripts')
    @unless($event->isOnline())
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const lokasi = @json(['koordinat' => $event->koordinat_gmaps, 'nama' => $event->nama_event, 'alamat' => $event->alamat_fisik]);
            const [latStr, lngStr] = (lokasi.koordinat || '').split(',');
            const lat = parseFloat(latStr) || -6.9730;
            const lng = parseFloat(lngStr) || 107.6303;

            const peta = L.map('map', { scrollWheelZoom: false, dragging: ! L.Browser.mobile, tap: false }).setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(peta);

            const isiPopup = document.createElement('div');
            const judulPopup = document.createElement('b');
            judulPopup.textContent = lokasi.nama;
            isiPopup.append(judulPopup, document.createElement('br'), lokasi.alamat);
            L.marker([lat, lng]).addTo(peta).bindPopup(isiPopup);
        </script>
    @endunless
    <script>
        const bintang = Array.from(document.querySelectorAll('#pilih-bintang .bintang'));
        function warnai(nilai) {
            bintang.forEach(function (b, i) {
                const aktif = Number(b.dataset.nilai) <= nilai;
                b.style.transitionDelay = aktif ? (i * 35) + 'ms' : '0ms';
                b.classList.toggle('text-yellow-400', aktif);
                b.classList.toggle('text-zinc-300', ! aktif);
            });
        }
        bintang.forEach(function (b) {
            b.addEventListener('mouseenter', function () { warnai(Number(b.dataset.nilai)); });
        });
        document.querySelectorAll('#pilih-bintang input').forEach(function (r) {
            r.addEventListener('change', function () {
                warnai(Number(r.value));
                const dipilih = bintang[Number(r.value) - 1];
                dipilih.classList.remove('pantul');
                void dipilih.offsetWidth;
                dipilih.classList.add('pantul');
            });
        });
        document.getElementById('pilih-bintang')?.addEventListener('mouseleave', function () {
            const terpilih = document.querySelector('#pilih-bintang input:checked');
            warnai(terpilih ? Number(terpilih.value) : 0);
        });
    </script>
@endpush
