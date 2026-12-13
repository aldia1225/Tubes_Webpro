@extends('layouts.app')

@section('title', 'Event Telah Selesai - EventHub')

@section('content')
    <main class="max-w-7xl mx-auto px-12 py-10">
        <div class="mb-8 border-b pb-4">
            <h1 class="text-3xl font-extrabold text-gray-900">Event yang Telah Selesai</h1>
            <p class="text-gray-500 text-sm mt-1">Lihat penilaian dari peserta. Peserta yang terdaftar masih bisa memberi atau mengubah penilaiannya.</p>
        </div>

        @if($events->isEmpty())
            <div class="bg-white border rounded-2xl p-12 text-center shadow-sm">
                <p class="text-gray-500 font-medium">Belum ada event yang masuk arsip selesai.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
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
