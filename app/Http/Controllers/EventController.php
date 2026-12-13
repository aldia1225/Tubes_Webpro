<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $mendatang = Event::terbit()->aktif()
            ->with('user')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->orderBy('tanggal_mulai')
            ->take(6)
            ->get();

        $segeraDitutup = Event::terbit()->aktif()
            ->with('user')
            ->get()
            ->reject(fn (Event $e) => $e->pendaftaranTutup())
            ->sortBy(fn (Event $e) => $e->batasPendaftaran()->timestamp)
            ->take(4)
            ->values();

        $baruSelesai = Event::baruSelesai()
            ->whereNotIn('kategori', Event::PROGRAM)
            ->with('user')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->orderByDesc('tanggal_selesai')
            ->get();

        $jumlahPerKategori = Event::terbit()->aktif()
            ->selectRaw('kategori, COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->pluck('jumlah', 'kategori');

        [$terdaftar, $sudahDinilai] = $this->dataPengguna($request);

        return view('events.index', compact(
            'mendatang', 'segeraDitutup', 'baruSelesai', 'jumlahPerKategori', 'terdaftar', 'sudahDinilai'
        ));
    }

    public function explore(Request $request)
    {
        $kategori = (string) $request->query('kategori', '');
        $kategori = array_key_exists($kategori, Event::KATEGORI) ? $kategori : null;
        $status = $request->query('status') === 'selesai' ? 'selesai' : 'aktif';
        $cari = trim((string) $request->query('q', ''));

        $dasar = Event::terbit()
            ->when($status === 'aktif', fn ($q) => $q->aktif(), fn ($q) => $q->selesai())
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($w) use ($cari) {
                    $w->where('nama_event', 'like', "%{$cari}%")
                        ->orWhere('penyelenggara', 'like', "%{$cari}%")
                        ->orWhere('alamat_fisik', 'like', "%{$cari}%")
                        ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$cari}%"));
                });
            });

        $jumlah = (clone $dasar)
            ->selectRaw('kategori, COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->pluck('jumlah', 'kategori');

        $events = (clone $dasar)
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->with('user')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->when($status === 'aktif', fn ($q) => $q->orderBy('tanggal_mulai'), fn ($q) => $q->orderByDesc('tanggal_selesai'))
            ->paginate(12)
            ->withQueryString();

        [$terdaftar, $sudahDinilai] = $this->dataPengguna($request);

        return view('events.explore', compact('events', 'jumlah', 'kategori', 'status', 'cari', 'terdaftar', 'sudahDinilai'));
    }

    public function show(Request $request, Event $event)
    {
        if ($event->status !== 'accepted') {
            return redirect()->route('home')->with('error', 'Informasi ini tidak ditemukan atau belum disetujui admin.');
        }

        $event->load(['user', 'ulasan' => fn ($q) => $q->with('user')->latest()]);
        $user = $request->user();

        $sudahDaftar = $user
            && $event->pendaftar()->where('users.id', $user->id)->exists();

        $ulasanSaya = $user ? $event->ulasan->firstWhere('user_id', $user->id) : null;
        $bolehNilai = $sudahDaftar && $event->bisaDinilai() && $event->sudahSelesai();

        $skorEo = Ulasan::whereHas('event', fn ($q) => $q->where('user_id', $event->user_id))
            ->selectRaw('AVG(rating) as rata, COUNT(*) as jumlah, COUNT(DISTINCT event_id) as jumlah_event')
            ->first();

        $terkait = Event::terbit()->aktif()
            ->where('kategori', $event->kategori)
            ->whereKeyNot($event->id)
            ->orderBy('tanggal_mulai')
            ->take(3)
            ->get();

        return view('events.show', compact('event', 'sudahDaftar', 'ulasanSaya', 'bolehNilai', 'skorEo', 'terkait'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $program = in_array($request->input('kategori'), Event::PROGRAM, true);
        $online = $request->boolean('online');

        $data = $request->validate([
            'kategori' => ['required', Rule::in(array_keys(Event::KATEGORI))],
            'nama_event' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
            'tanggal_mulai' => $program ? ['required', 'date'] : ['required', 'date', 'after:now'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai', 'after:now'],
            'batas_daftar' => $program ? ['nullable'] : ['nullable', 'date', 'after:now', 'before_or_equal:tanggal_mulai'],
            'alamat_fisik' => $online ? ['nullable'] : ['required', 'string'],
            'koordinat_gmaps' => $online ? ['nullable'] : ['required', 'regex:/^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$/'],
            'rundown' => ['required', 'string'],
            'benefit' => ['nullable', 'string', 'max:2000'],
            'link_eksternal' => ['nullable', 'url', 'max:255'],
            'poster' => ['required', 'image', 'max:2048'],
            'dokumen' => ['required', 'mimes:pdf', 'max:5120'],
        ], [
            'kategori.required' => 'Pilih kategori terlebih dahulu.',
            'tanggal_mulai.after' => 'Tanggal mulai harus setelah waktu sekarang.',
            'tanggal_selesai.after' => 'Tanggal akhir harus setelah tanggal awal dan belum lewat.',
            'batas_daftar.after' => 'Batas pendaftaran harus setelah waktu sekarang.',
            'batas_daftar.before_or_equal' => 'Batas pendaftaran tidak boleh melewati tanggal mulai.',
            'alamat_fisik.required' => 'Isi alamat lokasi, atau centang "Diadakan online".',
            'koordinat_gmaps.required' => 'Tentukan titik lokasi di peta.',
            'koordinat_gmaps.regex' => 'Titik koordinat tidak valid, geser ulang penanda di peta.',
            'rundown.required' => 'Bagian deskripsi wajib diisi.',
            'link_eksternal.url' => 'Link pendaftaran harus berupa URL lengkap, contoh https://...',
            'poster.image' => 'Poster harus berupa gambar (JPG/PNG).',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'dokumen.mimes' => 'Dokumen pendukung harus berupa PDF.',
            'dokumen.max' => 'Ukuran dokumen maksimal 5 MB.',
        ]);

        $data['batas_daftar'] = $program ? null : ($data['batas_daftar'] ?? null);

        if ($online) {
            $data['alamat_fisik'] = null;
            $data['koordinat_gmaps'] = null;
        }

        $request->user()->events()->create([
            ...Arr::except($data, ['poster', 'dokumen']),
            'poster' => $request->file('poster')->store('posters', 'public'),
            'dokumen_pendukung' => $request->file('dokumen')->store('dokumen', 'public'),
        ]);

        return redirect()->route('events.mine')->with('success', 'Pengajuan terkirim. Admin akan meninjau sebelum ditampilkan.');
    }

    public function mine(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'accepted', 'declined'], true) ? $request->query('status') : null;

        $jumlah = $request->user()->events()
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $events = $request->user()->events()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->with(['pendaftar' => fn ($q) => $q->orderByPivot('created_at', 'desc')])
            ->withCount('pendaftar')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->latest()
            ->get();

        return view('events.mine', compact('events', 'jumlah', 'status'));
    }

    public function updatePoster(Request $request, Event $event)
    {
        abort_if($event->user_id != $request->user()->id, 403);

        $request->validate([
            'poster_baru' => ['required', 'image', 'max:2048'],
        ], [
            'poster_baru.image' => 'Poster harus berupa gambar (JPG/PNG).',
            'poster_baru.max' => 'Ukuran poster maksimal 2 MB.',
        ]);

        Storage::disk('public')->delete($event->poster);

        $event->update([
            'poster' => $request->file('poster_baru')->store('posters', 'public'),
        ]);

        return back()->with('success', 'Poster berhasil diperbarui.');
    }

    private function dataPengguna(Request $request): array
    {
        $user = $request->user();

        if (! $user) {
            return [[], []];
        }

        return [
            $user->eventDiikuti()->pluck('events.id')->all(),
            $user->ulasan()->pluck('event_id')->all(),
        ];
    }
}
