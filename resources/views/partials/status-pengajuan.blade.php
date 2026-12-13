@php
    $petaStatus = [
        'pending' => ['Menunggu review', 'bg-amber-500'],
        'accepted' => ['Disetujui', 'bg-kat-magang'],
        'declined' => ['Ditolak', 'bg-brand-600'],
    ];
    [$teksStatus, $titikStatus] = $petaStatus[$status] ?? $petaStatus['pending'];
@endphp
<span class="inline-flex items-center gap-1.5 text-sm font-medium whitespace-nowrap">
    <span class="w-2 h-2 rounded-full {{ $titikStatus }}"></span>{{ $teksStatus }}
</span>
