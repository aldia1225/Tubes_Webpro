<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'pending');
        $status = in_array($status, ['pending', 'accepted', 'declined', 'semua'], true) ? $status : 'pending';

        $jumlah = Event::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $events = Event::with('user')
            ->withCount('pendaftar')
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->orderByRaw("status = 'pending' desc")
            ->latest()
            ->get();

        return view('admin.index', compact('events', 'jumlah', 'status'));
    }

    public function accept(Event $event)
    {
        $event->update([
            'status' => 'accepted',
            'alasan_tolak' => null,
        ]);

        return back()->with('success', '"'.$event->nama_event.'" disetujui dan sekarang tampil untuk mahasiswa.');
    }

    public function decline(Request $request, Event $event)
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'max:1000'],
        ], [
            'alasan.required' => 'Tulis alasan penolakan agar pengaju tahu apa yang perlu diperbaiki.',
        ]);

        $event->update([
            'status' => 'declined',
            'alasan_tolak' => $data['alasan'],
        ]);

        return back()->with('success', '"'.$event->nama_event.'" ditolak. Pengaju bisa melihat alasannya di halaman Pengajuan saya.');
    }
}
