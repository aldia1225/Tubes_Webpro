@php
    $bulat = (int) round($nilai ?? 0);
@endphp
<span class="inline-flex leading-none {{ $ukuran ?? 'text-base' }}" title="{{ $nilai ? number_format($nilai, 1) : 'Belum ada' }} dari 5">
    @for($i = 1; $i <= 5; $i++)
        <span class="{{ $i <= $bulat ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
    @endfor
</span>
