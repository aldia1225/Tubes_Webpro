@php
    $ukuranBlok = ($besar ?? false) ? 'w-16' : 'w-12';
@endphp
<div class="{{ $ukuranBlok }} shrink-0 rounded-md border border-line bg-white overflow-hidden text-center leading-none {{ isset($animasi) ? 'balik-kalender' : '' }}" @isset($animasi) style="animation-delay: {{ 150 + $animasi * 110 }}ms" @endisset aria-label="{{ $tanggal->translatedFormat('j F Y') }}">
    <div class="{{ $warna ?? 'bg-brand-600' }} text-white text-[11px] font-bold py-1">{{ $tanggal->translatedFormat('M') }}</div>
    <div class="{{ ($besar ?? false) ? 'text-2xl py-2' : 'text-lg py-1.5' }} font-extrabold tabular-nums">{{ $tanggal->format('j') }}</div>
</div>
