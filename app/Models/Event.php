<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const HARI_TAMPIL_SETELAH_SELESAI = 3;

    public const KATEGORI = [
        'event' => [
            'label' => 'Event',
            'ikon' => 'calendar-days',
            'deskripsi' => 'Seminar, workshop, talkshow, dan acara kampus.',
            'teks' => 'text-kat-event',
            'latar' => 'bg-kat-event',
        ],
        'lomba' => [
            'label' => 'Lomba',
            'ikon' => 'trophy',
            'deskripsi' => 'Kompetisi akademik, olahraga, dan seni.',
            'teks' => 'text-kat-lomba',
            'latar' => 'bg-kat-lomba',
        ],
        'beasiswa' => [
            'label' => 'Beasiswa',
            'ikon' => 'graduation-cap',
            'deskripsi' => 'Program beasiswa dalam dan luar negeri.',
            'teks' => 'text-kat-beasiswa',
            'latar' => 'bg-kat-beasiswa',
        ],
        'magang' => [
            'label' => 'Magang',
            'ikon' => 'briefcase',
            'deskripsi' => 'Lowongan magang dan kerja praktik.',
            'teks' => 'text-kat-magang',
            'latar' => 'bg-kat-magang',
        ],
    ];

    public const PROGRAM = ['beasiswa', 'magang'];

    protected $fillable = [
        'user_id',
        'kategori',
        'nama_event',
        'penyelenggara',
        'tanggal_mulai',
        'tanggal_selesai',
        'batas_daftar',
        'alamat_fisik',
        'koordinat_gmaps',
        'rundown',
        'benefit',
        'link_eksternal',
        'poster',
        'dokumen_pendukung',
        'status',
        'alasan_tolak',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'batas_daftar' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftar(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pendaftaran_event')->withTimestamps();
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'accepted');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereRaw('GREATEST(tanggal_mulai, tanggal_selesai) >= ?', [now()]);
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->whereRaw('GREATEST(tanggal_mulai, tanggal_selesai) < ?', [now()]);
    }

    public function scopeBaruSelesai(Builder $query): Builder
    {
        return $query->terbit()
            ->selesai()
            ->whereRaw('GREATEST(tanggal_mulai, tanggal_selesai) >= ?', [now()->subDays(self::HARI_TAMPIL_SETELAH_SELESAI)]);
    }

    public function infoKategori(): array
    {
        return self::KATEGORI[$this->kategori] ?? self::KATEGORI['event'];
    }

    public function isProgram(): bool
    {
        return in_array($this->kategori, self::PROGRAM, true);
    }

    public function bisaDinilai(): bool
    {
        return ! $this->isProgram();
    }

    public function isOnline(): bool
    {
        return blank($this->alamat_fisik);
    }

    public function namaPenyelenggara(): string
    {
        return $this->penyelenggara ?: ($this->user->nama ?? '-');
    }

    public function selesaiPada(): CarbonInterface
    {
        return $this->tanggal_selesai->greaterThan($this->tanggal_mulai)
            ? $this->tanggal_selesai->copy()
            : $this->tanggal_mulai->copy();
    }

    public function sudahSelesai(): bool
    {
        return $this->selesaiPada()->isPast();
    }

    public function sedangBerlangsung(): bool
    {
        return ! $this->isProgram() && $this->tanggal_mulai->isPast() && ! $this->sudahSelesai();
    }

    public function batasPendaftaran(): CarbonInterface
    {
        if ($this->isProgram()) {
            return $this->tanggal_selesai->copy();
        }

        return $this->batas_daftar
            ? $this->batas_daftar->copy()
            : $this->tanggal_mulai->copy()->subDay();
    }

    public function pendaftaranBelumDibuka(): bool
    {
        return $this->isProgram() && $this->tanggal_mulai->isFuture();
    }

    public function pendaftaranTutup(): bool
    {
        return $this->pendaftaranBelumDibuka() || $this->batasPendaftaran()->isPast();
    }

    public function labelBatas(): string
    {
        if ($this->pendaftaranBelumDibuka()) {
            return 'Dibuka '.$this->tanggal_mulai->translatedFormat('j M');
        }

        $batas = $this->batasPendaftaran();

        if ($batas->isPast()) {
            return 'Pendaftaran ditutup';
        }

        if ($batas->isToday()) {
            return 'Ditutup hari ini, '.$batas->format('H:i');
        }

        if ($batas->isTomorrow()) {
            return 'Ditutup besok, '.$batas->format('H:i');
        }

        $hari = (int) now()->startOfDay()->diffInDays($batas->copy()->startOfDay());

        return "Ditutup {$hari} hari lagi";
    }

    public function batasMendesak(): bool
    {
        return ! $this->pendaftaranTutup() && $this->batasPendaftaran()->lte(now()->addDays(3));
    }

    public function batasDalamSehari(): bool
    {
        return ! $this->pendaftaranTutup() && $this->batasPendaftaran()->lte(now()->addDay());
    }

    public function posterUrl(): string
    {
        return asset('storage/'.$this->poster);
    }

    public function dokumenUrl(): string
    {
        return asset('storage/'.$this->dokumen_pendukung);
    }
}
