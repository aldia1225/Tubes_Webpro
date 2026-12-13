<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DataDummySeeder extends Seeder
{
    private const DOKUMEN = 'dokumen/dummy/proposal-contoh.pdf';

    private const KAMPUS = [
        'tult' => ['Gedung Tokong Nanas (TULT), Telkom University, Bandung', '-6.969210,107.628360'],
        'aula' => ['Aula Gedung Damar, Telkom University, Bandung', '-6.973600,107.630700'],
        'gsg' => ['Gedung Serba Guna, Telkom University, Bandung', '-6.974900,107.631900'],
        'lab' => ['Laboratorium Komputer Gedung Selaru, Telkom University', '-6.972450,107.632150'],
        'kiara' => ['Bumi Perkemahan Kiara Payung, Jatinangor', '-6.917800,107.771900'],
        'dago' => ['Jl. Ir. H. Juanda No. 120, Dago, Bandung', '-6.885600,107.613300'],
        'kantor' => ['Jl. Soekarno-Hatta No. 455, Bandung', '-6.940200,107.632800'],
    ];

    private const ULASAN = [
        [5, 'Materinya padat dan pembicaranya enak didengar. Slide dibagikan setelah acara, jadi bisa dipelajari lagi.'],
        [4, 'Bermanfaat, tapi sesi tanya jawab terlalu singkat. Banyak pertanyaan yang belum sempat dijawab.'],
        [5, 'Panitia responsif di grup, info jadwal dan lokasi jelas dari awal. Terima kasih!'],
        [3, 'Acaranya molor sekitar 40 menit dari jadwal. Semoga ke depan lebih tepat waktu.'],
        [4, 'Ruangan nyaman, hanya suara mic di barisan belakang kurang jelas.'],
        [5, null],
        [2, 'Registrasi ulang di pintu masuk antre lama. Mungkin bisa pakai QR supaya lebih cepat.'],
        [4, 'Konsumsi untuk sesi siang kurang, tapi materinya sepadan.'],
        [5, 'Seru sekali, semoga tahun depan diadakan lagi dengan kuota lebih banyak.'],
        [4, null],
        [3, 'Informasi teknis dikirim mepet H-1, jadi persiapan kurang maksimal.'],
        [5, 'Juri memberi masukan yang detail, jadi tahu apa yang perlu diperbaiki.'],
    ];

    public function run(): void
    {
        mt_srand(2026);
        $sekarang = now()->startOfHour();

        User::updateOrCreate(['email' => 'admin@eventhub.test'], ['nama' => 'Admin', 'password' => 'password', 'role' => 'admin']);
        $demo = User::updateOrCreate(['email' => 'user@eventhub.test'], ['nama' => 'User Demo', 'password' => 'password', 'role' => 'user']);

        $eo = [
            'hima' => User::updateOrCreate(['email' => 'hima.if@eventhub.test'], ['nama' => 'HIMA Informatika', 'password' => 'password', 'role' => 'user']),
            'bem' => User::updateOrCreate(['email' => 'bem@eventhub.test'], ['nama' => 'BEM Universitas', 'password' => 'password', 'role' => 'user']),
            'karier' => User::updateOrCreate(['email' => 'karier@eventhub.test'], ['nama' => 'Career Center', 'password' => 'password', 'role' => 'user']),
            'demo' => $demo,
        ];

        $mahasiswa = collect([
            'Rina Wulandari', 'Bagas Pratama', 'Salsabila Putri', 'Dimas Arya Nugraha', 'Nabila Zahra',
            'Fajar Ramadhan', 'Ayu Lestari', 'Rizky Maulana', 'Citra Anggraini', 'Yoga Saputra',
            'Intan Permatasari', 'Kevin Halim', 'Putri Amelia', 'Hafiz Firdaus',
        ])->map(fn ($nama) => User::updateOrCreate(
            ['email' => Str::slug($nama, '.').'@mhs.eventhub.test'],
            ['nama' => $nama, 'password' => 'password', 'role' => 'user'],
        ));

        $j = fn (int $hari, int $jam = 9, int $menit = 0) => $sekarang->copy()->addDays($hari)->setTime($jam, $menit);

        $daftar = [
            [
                'pemilik' => 'hima', 'kategori' => 'event', 'poster' => 'seminar-ai',
                'nama' => 'Seminar Nasional AI untuk Pendidikan',
                'mulai' => $j(6, 9), 'selesai' => $j(6, 15), 'lokasi' => 'tult',
                'rundown' => "08.00 Registrasi peserta\n09.00 Pembukaan dan sambutan\n09.30 Keynote: AI di ruang kelas Indonesia\n11.00 Panel diskusi bersama dosen dan praktisi\n12.30 Istirahat\n13.30 Sesi praktik: membuat asisten belajar sederhana\n15.00 Penutupan",
                'benefit' => "E-sertifikat\nSKKM 2 poin\nMakan siang dan snack",
                'peserta' => 11,
            ],
            [
                'pemilik' => 'demo', 'kategori' => 'event', 'poster' => 'workshop-uiux', 'penyelenggara' => 'Studio Desain Kampus',
                'nama' => 'Workshop UI/UX: Dari Riset ke Prototipe',
                'mulai' => $j(2, 13), 'selesai' => $j(2, 17), 'batas' => $sekarang->copy()->addHours(14), 'lokasi' => 'lab',
                'rundown' => "13.00 Pengantar riset pengguna\n13.45 Studi kasus: mendesain ulang aplikasi kampus\n14.30 Praktik wireframe dan prototipe di Figma\n16.30 Presentasi hasil dan umpan balik",
                'benefit' => "Sertifikat\nFile latihan Figma\nKuota terbatas 40 orang",
                'peserta' => 8,
            ],
            [
                'pemilik' => 'bem', 'kategori' => 'event', 'poster' => 'talkshow-startup',
                'nama' => 'Talkshow Karier: Bekerja di Startup',
                'mulai' => $sekarang->copy()->subHour(), 'selesai' => $sekarang->copy()->addHours(2), 'batas' => $sekarang->copy()->subDays(1), 'lokasi' => 'aula',
                'rundown' => "Sesi bincang bersama alumni yang bekerja sebagai software engineer, product manager, dan data scientist di startup.\n\nDilanjutkan tanya jawab dan sesi review CV singkat.",
                'benefit' => "Review CV gratis untuk 20 penanya pertama",
                'peserta' => 12,
            ],
            [
                'pemilik' => 'hima', 'kategori' => 'event', 'poster' => 'webinar-siber',
                'nama' => 'Webinar Keamanan Siber untuk Mahasiswa',
                'mulai' => $j(9, 19), 'selesai' => $j(9, 21), 'online' => true,
                'link' => 'https://example.com/daftar-webinar-siber',
                'rundown' => "19.00 Ancaman siber yang paling sering menyasar mahasiswa\n19.40 Demo: mengamankan akun media sosial dan email kampus\n20.30 Tanya jawab",
                'benefit' => "E-sertifikat\nRekaman webinar",
                'peserta' => 9,
            ],
            [
                'pemilik' => 'hima', 'kategori' => 'event', 'poster' => 'tech-meetup',
                'nama' => 'Bandung Tech Meetup #12',
                'mulai' => $j(-1, 18), 'selesai' => $j(-1, 21), 'lokasi' => 'tult',
                'rundown' => "Tiga lightning talk 15 menit dari komunitas developer Bandung, lalu sesi networking.",
                'benefit' => "Snack dan stiker komunitas",
                'peserta' => 10, 'ulasan' => 6, 'demoIkut' => true,
            ],
            [
                'pemilik' => 'hima', 'kategori' => 'event', 'poster' => 'makrab-if',
                'nama' => 'Malam Keakraban Informatika 2026',
                'mulai' => $j(-21, 15), 'selesai' => $j(-20, 11), 'lokasi' => 'kiara',
                'rundown' => "Hari 1: perjalanan, games kelompok, api unggun\nHari 2: senam pagi, sharing session angkatan, perjalanan pulang",
                'benefit' => "Transportasi PP\nKonsumsi 3 kali makan\nKaos makrab",
                'peserta' => 13, 'ulasan' => 9,
            ],
            [
                'pemilik' => 'bem', 'kategori' => 'lomba', 'poster' => 'hackathon',
                'nama' => 'Hackathon Smart Campus 2026',
                'mulai' => $j(14, 8), 'selesai' => $j(16, 8), 'batas' => $j(7, 23, 59), 'lokasi' => 'gsg',
                'link' => 'https://example.com/hackathon-smart-campus',
                'rundown' => "Bangun solusi digital untuk masalah nyata di kampus dalam 48 jam.\n\nKetentuan:\n- Tim 3 sampai 5 mahasiswa aktif\n- Boleh lintas jurusan\n- Membawa laptop sendiri\n\nTahapan: pendaftaran tim, technical meeting, hacking 48 jam, presentasi final.",
                'benefit' => "Juara 1: Rp7.500.000\nJuara 2: Rp5.000.000\nJuara 3: Rp3.000.000\nSemua finalis mendapat sertifikat",
                'peserta' => 7,
            ],
            [
                'pemilik' => 'bem', 'kategori' => 'lomba', 'poster' => 'poster-pahlawan',
                'nama' => 'Lomba Desain Poster Hari Pahlawan',
                'mulai' => $j(-28, 8), 'selesai' => $j(-25, 17), 'online' => true,
                'rundown' => "Tema: Pahlawan Masa Kini.\nKarya diunggah dalam format PNG ukuran A3 beserta deskripsi singkat.",
                'benefit' => "Juara 1: Rp1.500.000\nJuara 2: Rp1.000.000\nJuara 3: Rp750.000",
                'peserta' => 9, 'ulasan' => 6,
            ],
            [
                'pemilik' => 'demo', 'kategori' => 'lomba', 'poster' => 'debat-inggris', 'penyelenggara' => 'English Debating Society',
                'nama' => 'Kompetisi Debat Bahasa Inggris Antar Fakultas',
                'mulai' => $j(-2, 8), 'selesai' => $j(-2, 17), 'lokasi' => 'aula',
                'rundown' => "Format British Parliamentary, 2 orang per tim.\nBabak penyisihan pagi hari, semifinal dan final siang hari.",
                'benefit' => "Piala bergilir dan uang pembinaan untuk tiga tim terbaik",
                'peserta' => 10, 'ulasan' => 7,
            ],
            [
                'pemilik' => 'demo', 'kategori' => 'lomba', 'poster' => 'lkti', 'penyelenggara' => 'Studio Desain Kampus',
                'nama' => 'Lomba Karya Tulis Ilmiah Nasional', 'status' => 'pending',
                'mulai' => $j(30, 8), 'selesai' => $j(31, 16), 'batas' => $j(20, 23, 59), 'lokasi' => 'tult',
                'rundown' => "Tema: Teknologi Tepat Guna untuk Desa.\nNaskah maksimal 15 halaman, tim 2 sampai 3 orang.",
                'benefit' => "Total hadiah Rp10.000.000",
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'beasiswa', 'poster' => 'beasiswa-prestasi', 'penyelenggara' => 'Yayasan Cendekia Nusantara',
                'nama' => 'Beasiswa Prestasi Yayasan Cendekia Nusantara 2027',
                'mulai' => $j(-5, 8), 'selesai' => $j(9, 23, 59), 'online' => true,
                'link' => 'https://example.com/beasiswa-cendekia',
                'rundown' => "Persyaratan:\n- Mahasiswa aktif semester 3 sampai 5\n- IPK minimal 3,50\n- Aktif di organisasi atau kepanitiaan\n\nBerkas: transkrip nilai, esai 500 kata, surat rekomendasi dosen.\n\nSeleksi: administrasi, tes potensi, wawancara.",
                'benefit' => "UKT penuh selama 2 semester\nUang saku Rp1.000.000 per bulan\nPelatihan kepemimpinan",
                'peserta' => 12,
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'beasiswa', 'poster' => 'beasiswa-mandala', 'penyelenggara' => 'Bank Mandala',
                'nama' => 'Beasiswa Bank Mandala untuk Mahasiswa Aktif',
                'mulai' => $j(-10, 8), 'selesai' => $sekarang->copy()->addHours(16), 'online' => true,
                'link' => 'https://example.com/beasiswa-mandala',
                'rundown' => "Untuk mahasiswa aktif dari keluarga dengan penghasilan terbatas.\n\nBerkas: KTM, transkrip, surat keterangan penghasilan orang tua.",
                'benefit' => "Bantuan biaya pendidikan Rp6.000.000 per semester",
                'peserta' => 9,
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'beasiswa', 'poster' => 'pertukaran-global', 'penyelenggara' => 'Kantor Urusan Internasional',
                'nama' => 'Program Pertukaran Pelajar Global 2027',
                'mulai' => $j(7, 8), 'selesai' => $j(37, 23, 59), 'online' => true,
                'rundown' => "Satu semester belajar di universitas mitra di Asia dan Eropa.\n\nSyarat: IPK minimal 3,25, skor IELTS 6,0 atau setara, semester 3 sampai 6.",
                'benefit' => "Biaya kuliah di kampus tujuan\nTiket pesawat PP\nTunjangan hidup bulanan",
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'beasiswa', 'poster' => 'beasiswa-lentera', 'penyelenggara' => 'Yayasan Lentera Bangsa',
                'nama' => 'Beasiswa Lentera Bangsa 2026',
                'mulai' => $j(-60, 8), 'selesai' => $j(-20, 23, 59), 'online' => true,
                'rundown' => "Beasiswa untuk mahasiswa berprestasi dari daerah 3T.",
                'benefit' => "Biaya hidup Rp1.500.000 per bulan selama 1 tahun",
                'peserta' => 6,
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'magang', 'poster' => 'magang-frontend', 'penyelenggara' => 'Kirana Digital',
                'nama' => 'Magang Frontend Developer di Kirana Digital',
                'mulai' => $j(-3, 8), 'selesai' => $j(12, 23, 59), 'lokasi' => 'dago',
                'link' => 'https://example.com/karier/kirana-frontend',
                'rundown' => "Tanggung jawab:\n- Membangun antarmuka web dengan Vue dan Tailwind\n- Bekerja sama dengan desainer dan backend\n\nKualifikasi:\n- Mahasiswa tingkat akhir jurusan terkait\n- Paham HTML, CSS, dan JavaScript\n- Punya portofolio di GitHub\n\nDurasi 6 bulan, hybrid (3 hari di kantor).",
                'benefit' => "Uang saku Rp2.500.000 per bulan\nSertifikat dan surat rekomendasi\nPeluang direkrut setelah lulus",
                'peserta' => 8,
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'magang', 'poster' => 'magang-data', 'penyelenggara' => 'Nusantara Logistik',
                'nama' => 'Magang Data Analyst di Nusantara Logistik',
                'mulai' => $j(-12, 8), 'selesai' => $j(2, 17), 'lokasi' => 'kantor',
                'link' => 'https://example.com/karier/nusantara-data',
                'rundown' => "Membantu tim operasional menganalisis data pengiriman dan membuat dashboard mingguan.\n\nKualifikasi: menguasai Excel dan SQL dasar, terbiasa dengan Python menjadi nilai tambah.",
                'benefit' => "Uang saku Rp2.000.000 per bulan\nMentoring langsung dengan data lead",
                'peserta' => 6,
            ],
            [
                'pemilik' => 'karier', 'kategori' => 'magang', 'poster' => 'magang-bersertifikat',
                'nama' => 'Program Magang Bersertifikat Batch 8', 'status' => 'pending',
                'mulai' => $j(3, 8), 'selesai' => $j(25, 23, 59), 'online' => true,
                'rundown' => "Program magang di perusahaan mitra kampus, dapat dikonversi hingga 20 SKS.",
                'benefit' => "Konversi SKS\nUang saku dari perusahaan mitra",
            ],
            [
                'pemilik' => 'demo', 'kategori' => 'magang', 'poster' => 'magang-sosmed', 'penyelenggara' => 'Rasa Kopi',
                'nama' => 'Magang Social Media Specialist di Rasa Kopi', 'status' => 'declined',
                'alasan' => 'Deskripsi pekerjaan dan uang saku belum dicantumkan. Lengkapi lalu ajukan ulang.',
                'mulai' => $j(1, 8), 'selesai' => $j(15, 23, 59), 'lokasi' => 'dago',
                'rundown' => "Mengelola konten Instagram dan TikTok kedai.",
            ],
        ];

        $ulasanDipakai = 0;

        foreach ($daftar as $urutan => $d) {
            $online = $d['online'] ?? false;
            [$alamat, $koordinat] = $online ? [null, null] : self::KAMPUS[$d['lokasi']];

            $event = Event::updateOrCreate(
                ['user_id' => $eo[$d['pemilik']]->id, 'nama_event' => $d['nama']],
                [
                    'kategori' => $d['kategori'],
                    'penyelenggara' => $d['penyelenggara'] ?? null,
                    'tanggal_mulai' => $d['mulai'],
                    'tanggal_selesai' => $d['selesai'],
                    'batas_daftar' => $d['batas'] ?? null,
                    'alamat_fisik' => $alamat,
                    'koordinat_gmaps' => $koordinat,
                    'rundown' => $d['rundown'],
                    'benefit' => $d['benefit'] ?? null,
                    'link_eksternal' => $d['link'] ?? null,
                    'poster' => 'posters/dummy/'.$d['poster'].'.png',
                    'dokumen_pendukung' => self::DOKUMEN,
                    'status' => $d['status'] ?? 'accepted',
                    'alasan_tolak' => $d['alasan'] ?? null,
                ],
            );

            $diajukan = Carbon::parse($d['mulai'])->min($sekarang)->copy()->subDays(mt_rand(5, 14))->setTime(mt_rand(8, 21), mt_rand(0, 59));
            $event->timestamps = false;
            $event->forceFill(['created_at' => $diajukan, 'updated_at' => $diajukan])->save();

            $jumlahPeserta = $d['peserta'] ?? 0;
            $peserta = $mahasiswa->slice($urutan % 4)->concat($mahasiswa->take($urutan % 4))->take($jumlahPeserta)->values();

            if ((($urutan % 3 === 0 && $jumlahPeserta > 0) || ($d['demoIkut'] ?? false)) && $d['pemilik'] !== 'demo') {
                $peserta = $peserta->prepend($demo);
            }

            $batasDaftar = $event->batasPendaftaran();
            $mulaiDaftar = $event->isProgram() ? $event->tanggal_mulai->copy() : $diajukan->copy()->addDay();

            foreach ($peserta as $i => $user) {
                $akhir = $batasDaftar->lt($sekarang) ? $batasDaftar : $sekarang;
                $rentang = max(1, $akhir->diffInMinutes($mulaiDaftar, true));
                $waktu = $mulaiDaftar->copy()->addMinutes((int) ($rentang * ($i + 1) / ($peserta->count() + 1)));

                DB::table('pendaftaran_event')->updateOrInsert(
                    ['event_id' => $event->id, 'user_id' => $user->id],
                    ['created_at' => $waktu, 'updated_at' => $waktu],
                );
            }

            $jumlahUlasan = min($d['ulasan'] ?? 0, $peserta->count());

            foreach ($peserta->filter(fn ($u) => $u->id !== $demo->id)->take($jumlahUlasan)->values() as $i => $user) {
                [$rating, $komentar] = self::ULASAN[$ulasanDipakai % count(self::ULASAN)];
                $ulasanDipakai++;
                $waktu = $event->selesaiPada()->copy()->addHours(2 + $i * 5);

                $ulasan = Ulasan::updateOrCreate(
                    ['event_id' => $event->id, 'user_id' => $user->id],
                    ['rating' => $rating, 'komentar' => $komentar],
                );
                $ulasan->timestamps = false;
                $ulasan->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->save();
            }
        }

        $this->command?->info('Data dummy siap: '.count($daftar).' kegiatan, '.$mahasiswa->count().' mahasiswa. Semua akun memakai password "password".');
    }
}
