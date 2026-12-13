<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event)
    {
        if ($event->status !== 'accepted' || $event->pendaftaranTutup()) {
            return $this->jawab($request, false, 'Pendaftaran untuk kegiatan ini sudah ditutup.');
        }

        $hasil = $event->pendaftar()->syncWithoutDetaching([$request->user()->id]);

        if (empty($hasil['attached'])) {
            return $this->jawab($request, false, 'Anda sudah terdaftar di kegiatan ini.');
        }

        return $this->jawab($request, true, 'Berhasil mendaftar "'.$event->nama_event.'".');
    }

    private function jawab(Request $request, bool $berhasil, string $pesan)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $berhasil, 'pesan' => $pesan], $berhasil ? 200 : 422);
        }

        return back()->with($berhasil ? 'success' : 'error', $pesan);
    }
}
