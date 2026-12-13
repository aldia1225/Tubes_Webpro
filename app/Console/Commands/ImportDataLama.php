<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportDataLama extends Command
{
    protected $signature = 'import:data-lama
        {--db=db_event_organizer : Nama database versi PHP native}
        {--uploads= : Folder uploads versi lama (default ../tubes2/uploads)}';

    protected $description = 'Memindahkan user, event, pendaftaran, dan file upload dari versi PHP native';

    public function handle(): int
    {
        config(['database.connections.lama' => array_merge(
            config('database.connections.mysql'),
            ['database' => $this->option('db')],
        )]);

        try {
            $lama = DB::connection('lama');
            $lama->getPdo();
        } catch (Throwable $e) {
            $this->error('Tidak bisa membuka database '.$this->option('db').': '.$e->getMessage());

            return self::FAILURE;
        }

        $folderUploads = $this->option('uploads') ?: base_path('../tubes2/uploads');
        if (! is_dir($folderUploads)) {
            $this->warn("Folder uploads lama tidak ditemukan di {$folderUploads}, file poster/PDF tidak ikut disalin.");
            $folderUploads = null;
        }

        $petaUser = $this->importUsers($lama);
        $petaEvent = $this->importEvents($lama, $petaUser, $folderUploads);
        $this->importPendaftaran($lama, $petaUser, $petaEvent);

        $this->newLine();
        $this->info('Selesai. Akun lama tetap bisa login dengan password lamanya.');

        return self::SUCCESS;
    }

    private function importUsers($lama): array
    {
        $peta = [];
        $baru = 0;

        foreach ($lama->table('users')->get() as $u) {
            $email = $u->email ?? null;
            if (! $email) {
                continue;
            }

            $ada = DB::table('users')->where('email', $email)->value('id');

            if ($ada) {
                $peta[$u->id] = $ada;

                continue;
            }

            $peta[$u->id] = DB::table('users')->insertGetId([
                'nama' => $u->nama ?? $email,
                'email' => $email,
                'password' => $u->password,
                'role' => in_array($u->role ?? 'user', ['admin', 'user']) ? $u->role : 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $baru++;
        }

        $this->line("User: {$baru} baru, ".(count($peta) - $baru).' sudah ada');

        return $peta;
    }

    private function importEvents($lama, array $petaUser, ?string $folderUploads): array
    {
        $peta = [];
        $baru = 0;
        $dilewati = 0;

        foreach ($lama->table('events')->get() as $e) {
            $userId = $petaUser[$e->user_id ?? 0] ?? null;

            if (! $userId || empty($e->nama_event) || empty($e->tanggal_mulai)) {
                $dilewati++;

                continue;
            }

            $ada = DB::table('events')
                ->where('user_id', $userId)
                ->where('nama_event', $e->nama_event)
                ->where('tanggal_mulai', $e->tanggal_mulai)
                ->value('id');

            if ($ada) {
                $peta[$e->id] = $ada;

                continue;
            }

            $peta[$e->id] = DB::table('events')->insertGetId([
                'user_id' => $userId,
                'nama_event' => $e->nama_event,
                'tanggal_mulai' => $e->tanggal_mulai,
                'tanggal_selesai' => $e->tanggal_selesai ?? $e->tanggal_mulai,
                'alamat_fisik' => $e->alamat_fisik ?? '',
                'koordinat_gmaps' => $e->koordinat_gmaps ?? '',
                'rundown' => $e->rundown ?? '',
                'poster' => $this->salinFile($folderUploads, $e->poster ?? null, 'posters'),
                'dokumen_pendukung' => $this->salinFile($folderUploads, $e->dokumen_pendukung ?? null, 'dokumen'),
                'status' => in_array($e->status ?? 'pending', ['pending', 'accepted', 'declined']) ? $e->status : 'pending',
                'alasan_tolak' => $e->alasan_tolak ?? null,
                'created_at' => $e->created_at ?? now(),
                'updated_at' => now(),
            ]);
            $baru++;
        }

        $this->line("Event: {$baru} baru, ".(count($peta) - $baru)." sudah ada, {$dilewati} dilewati (data tidak lengkap)");

        return $peta;
    }

    private function importPendaftaran($lama, array $petaUser, array $petaEvent): void
    {
        $baris = [];

        foreach ($lama->table('pendaftaran_event')->get() as $p) {
            $eventId = $petaEvent[$p->event_id] ?? null;
            $userId = $petaUser[$p->user_id] ?? null;

            if ($eventId && $userId) {
                $baris[] = [
                    'event_id' => $eventId,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $masuk = $baris ? DB::table('pendaftaran_event')->insertOrIgnore($baris) : 0;

        $this->line("Pendaftaran: {$masuk} baru");
    }

    private function salinFile(?string $folder, ?string $nama, string $tujuan): string
    {
        if (! $nama) {
            return '';
        }

        $nama = basename(str_replace('\\', '/', $nama));
        $sumber = $folder ? $folder.DIRECTORY_SEPARATOR.$nama : null;
        $path = $tujuan.'/'.$nama;

        if ($sumber && is_file($sumber) && ! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($sumber));
        }

        return $path;
    }
}
