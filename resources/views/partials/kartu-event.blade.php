@php
    $info = $event->infoKategori();
    $selesai = $event->sudahSelesai();
    $ikut = in_array($event->id, $terdaftar ?? []);
    $dinilai = in_array($event->id, $sudahDinilai ?? []);
@endphp
<article class="bg-white border border-line rounded-lg overflow-hidden flex flex-col hover:border-zinc-300">
    <a href="{{ route('events.show', $event) }}" class="poster-memuat block relative aspect-[16/9] bg-paper overflow-hidden" tabindex="-1">
        <img data-poster src="{{ $event->posterUrl() }}" alt="" loading="lazy" class="w-full h-full object-cover {{ $selesai ? 'grayscale' : '' }}">
        @if($event->sedangBerlangsung())
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 bg-white text-ink text-xs font-semibold px-2 py-1 rounded">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span> Sedang berlangsung
            </span>
        @elseif($selesai)
            <span class="absolute top-3 left-3 bg-white text-muted text-xs font-semibold px-2 py-1 rounded">Selesai</span>
        @endif
    </a>

    <div class="p-4 flex gap-3.5 flex-1">
        @include('partials.tanggal', ['tanggal' => $event->tanggal_mulai, 'warna' => $info['latar']])

        <div class="min-w-0 flex-1 flex flex-col">
            @include('partials.badge-kategori')
            <h3 class="mt-1 font-bold leading-snug line-clamp-2">
                <a href="{{ route('events.show', $event) }}" class="hover:text-brand-700">{{ $event->nama_event }}</a>
            </h3>
            <p class="mt-1 text-sm text-muted truncate">{{ $event->namaPenyelenggara() }}</p>

            <div class="mt-3 space-y-1.5 text-sm text-muted">
                <p class="flex items-center gap-2">
                    <i data-lucide="{{ $event->isOnline() ? 'globe' : 'map-pin' }}" class="w-4 h-4 shrink-0"></i>
                    <span class="truncate">{{ $event->isOnline() ? 'Online' : $event->alamat_fisik }}</span>
                </p>
                @if($selesai && $event->bisaDinilai())
                    <p class="flex items-center gap-2">
                        <i data-lucide="star" class="w-4 h-4 shrink-0"></i>
                        @if($event->ulasan_count > 0)
                            <span><span class="font-semibold text-ink">{{ number_format($event->ulasan_avg_rating, 1) }}</span> dari {{ $event->ulasan_count }} penilaian</span>
                        @else
                            <span>Belum ada penilaian</span>
                        @endif
                    </p>
                @elseif(! $selesai)
                    <p class="flex items-center gap-2 {{ $event->batasMendesak() ? 'text-brand-700 font-semibold' : '' }}">
                        <i data-lucide="clock" class="w-4 h-4 shrink-0"></i>
                        <span class="tabular-nums" @if($event->batasDalamSehari()) data-hitung-mundur="{{ $event->batasPendaftaran()->toIso8601String() }}" @endif>{{ $event->labelBatas() }}</span>
                    </p>
                @endif
            </div>

            @if(($selesai && $event->bisaDinilai() && $ikut) || (! $selesai && $ikut))
                <div class="mt-auto pt-4">
                    @if($selesai)
                        <a href="{{ route('events.show', $event) }}#ulasan" class="inline-flex items-center gap-1.5 text-sm font-semibold {{ $dinilai ? 'text-kat-magang' : 'text-brand-700 hover:underline' }}">
                            <i data-lucide="{{ $dinilai ? 'circle-check' : 'star' }}" class="w-4 h-4"></i>
                            {{ $dinilai ? 'Sudah dinilai' : 'Beri penilaian' }}
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-kat-magang">
                            <i data-lucide="circle-check" class="w-4 h-4"></i> Terdaftar
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</article>
