<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $user = $request->user();
        $kembali = redirect()->to(route('events.show', $event).'#ulasan');

        if (! $event->bisaDinilai()) {
            return $kembali->with('error', 'Penilaian hanya tersedia untuk event dan lomba.');
        }

        if ($event->status !== 'accepted' || ! $event->sudahSelesai()) {
            return $kembali->with('error', 'Penilaian baru bisa diberikan setelah event selesai.');
        }

        if (! $event->pendaftar()->where('users.id', $user->id)->exists()) {
            return $kembali->with('error', 'Hanya peserta yang terdaftar di event ini yang bisa memberi penilaian.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'rating.between' => 'Nilai bintang harus antara 1 sampai 5.',
            'komentar.max' => 'Saran & kritik maksimal 1000 karakter.',
        ]);

        $event->ulasan()->updateOrCreate(['user_id' => $user->id], $data);

        return $kembali->with('success', 'Terima kasih! Penilaian Anda sudah tersimpan.');
    }
}
