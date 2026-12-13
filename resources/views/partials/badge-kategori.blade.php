@php
    $info = $event->infoKategori();
@endphp
<span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $info['teks'] }}">
    <span class="w-2 h-2 rounded-full {{ $info['latar'] }}"></span>{{ $info['label'] }}
</span>
