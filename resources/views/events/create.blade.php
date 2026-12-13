@extends('layouts.app')

@section('title', 'Ajukan kegiatan · EventHub')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@php
    $kategoriAwal = old('kategori', request('kategori', 'event'));
    $onlineAwal = (bool) old('online', false);
    $input = 'mt-1.5 w-full h-11 px-3 rounded-md border border-line bg-white focus:border-ink focus:outline-none';
    $area = 'mt-1.5 w-full px-3 py-2.5 rounded-md border border-line bg-white focus:border-ink focus:outline-none leading-relaxed';
    $label = 'text-sm font-semibold';
    $bantuan = 'text-xs text-muted mt-1';
@endphp

@section('content')
    <main class="max-w-3xl mx-auto px-5 py-10">
        <h1 class="text-3xl font-extrabold tracking-tight">Ajukan kegiatan</h1>
        <p class="text-muted mt-2">Pengajuan akan ditinjau admin. Setelah disetujui, kegiatan tampil di beranda dan halaman kategorinya.</p>

        @if($errors->any())
            <div role="alert" class="mt-6 bg-white border border-line border-l-4 border-l-brand-600 rounded-md p-4 text-sm">
                <p class="font-semibold mb-1">Ada {{ $errors->count() }} isian yang perlu diperbaiki:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-muted">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 space-y-8" id="form-ajukan">
            @csrf

            <fieldset>
                <legend class="text-lg font-bold">Jenis kegiatan</legend>
                <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach(\App\Models\Event::KATEGORI as $kunci => $info)
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="{{ $kunci }}" class="peer sr-only" {{ $kategoriAwal === $kunci ? 'checked' : '' }}>
                            <span class="flex flex-col gap-2 h-full p-3.5 rounded-md border border-line bg-white peer-checked:border-ink peer-checked:ring-1 peer-checked:ring-ink peer-focus-visible:ring-2 peer-focus-visible:ring-brand-600">
                                <i data-lucide="{{ $info['ikon'] }}" class="w-5 h-5 {{ $info['teks'] }}"></i>
                                <span class="font-semibold text-sm">{{ $info['label'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <section class="bg-white border border-line rounded-lg p-5 space-y-5" aria-labelledby="bagian-1">
                <h2 id="bagian-1" class="text-lg font-bold">Informasi utama</h2>

                <div>
                    <label for="nama_event" class="{{ $label }}" data-teks="judul">Nama kegiatan</label>
                    <input id="nama_event" type="text" name="nama_event" value="{{ old('nama_event') }}" required class="{{ $input }}">
                </div>

                <div>
                    <label for="penyelenggara" class="{{ $label }}">Penyelenggara <span class="text-muted font-normal">(opsional)</span></label>
                    <input id="penyelenggara" type="text" name="penyelenggara" value="{{ old('penyelenggara') }}" maxlength="150" class="{{ $input }}" placeholder="Contoh: HIMA Informatika, Bank Indonesia, PT Telkom">
                    <p class="{{ $bantuan }}">Kosongkan jika penyelenggaranya adalah akun Anda sendiri.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tanggal_mulai" class="{{ $label }}" data-teks="mulai">Mulai</label>
                        <input id="tanggal_mulai" type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required class="{{ $input }}">
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="{{ $label }}" data-teks="selesai">Selesai</label>
                        <input id="tanggal_selesai" type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required class="{{ $input }}">
                    </div>
                </div>

                <div data-hanya="kegiatan">
                    <label for="batas_daftar" class="{{ $label }}">Batas pendaftaran <span class="text-muted font-normal">(opsional)</span></label>
                    <input id="batas_daftar" type="datetime-local" name="batas_daftar" value="{{ old('batas_daftar') }}" class="{{ $input }}">
                    <p class="{{ $bantuan }}">Jika kosong, pendaftaran otomatis ditutup 1 hari sebelum kegiatan dimulai.</p>
                </div>

                <div>
                    <label for="link_eksternal" class="{{ $label }}">Link pendaftaran resmi <span class="text-muted font-normal">(opsional)</span></label>
                    <input id="link_eksternal" type="url" name="link_eksternal" value="{{ old('link_eksternal') }}" class="{{ $input }}" placeholder="https://">
                    <p class="{{ $bantuan }}" data-teks="bantuan-link">Misalnya Google Form atau halaman resmi penyelenggara.</p>
                </div>
            </section>

            <section class="bg-white border border-line rounded-lg p-5 space-y-5" aria-labelledby="bagian-2">
                <h2 id="bagian-2" class="text-lg font-bold">Detail</h2>

                <div>
                    <label for="rundown" class="{{ $label }}" data-teks="deskripsi">Deskripsi dan susunan acara</label>
                    <textarea id="rundown" name="rundown" rows="7" required class="{{ $area }}" data-teks-placeholder="deskripsi">{{ old('rundown') }}</textarea>
                </div>

                <div>
                    <label for="benefit" class="{{ $label }}"><span data-teks="benefit">Fasilitas peserta</span> <span class="text-muted font-normal">(opsional)</span></label>
                    <textarea id="benefit" name="benefit" rows="3" maxlength="2000" class="{{ $area }}" data-teks-placeholder="benefit">{{ old('benefit') }}</textarea>
                </div>
            </section>

            <section class="bg-white border border-line rounded-lg p-5 space-y-4" aria-labelledby="bagian-3">
                <h2 id="bagian-3" class="text-lg font-bold">Lokasi</h2>

                <label class="flex items-center gap-2.5 text-sm font-semibold cursor-pointer w-max">
                    <input type="checkbox" name="online" value="1" id="online" class="w-4 h-4 accent-ink" {{ $onlineAwal ? 'checked' : '' }}>
                    Diadakan online, tanpa lokasi fisik
                </label>

                <div id="blok-lokasi" class="space-y-4 {{ $onlineAwal ? 'hidden' : '' }}">
                    <div>
                        <label for="alamat_fisik" class="{{ $label }}">Alamat</label>
                        <textarea id="alamat_fisik" name="alamat_fisik" rows="2" class="{{ $area }}" placeholder="Contoh: Gedung Tokong Nanas, Telkom University, Bandung">{{ old('alamat_fisik') }}</textarea>
                    </div>
                    <div>
                        <p class="{{ $label }}">Titik di peta</p>
                        <p class="{{ $bantuan }}">Geser penanda ke lokasi yang tepat, atau klik di peta.</p>
                        <div id="map" class="mt-2 w-full h-72 rounded-md border border-line z-0"></div>
                        <input type="hidden" name="koordinat_gmaps" id="koordinat_gmaps" value="{{ old('koordinat_gmaps', '-6.973000,107.630300') }}">
                    </div>
                </div>
            </section>

            <section class="bg-white border border-line rounded-lg p-5 grid gap-5 sm:grid-cols-2" aria-labelledby="bagian-4">
                <h2 id="bagian-4" class="text-lg font-bold sm:col-span-2">Berkas</h2>
                <div>
                    <label for="poster" class="{{ $label }}">Poster</label>
                    <input id="poster" type="file" name="poster" accept="image/*" required class="mt-1.5 block w-full text-sm file:mr-3 file:h-9 file:px-3 file:rounded-md file:border file:border-line file:bg-paper file:text-sm file:font-semibold hover:file:bg-zinc-100">
                    <p class="{{ $bantuan }}">JPG atau PNG, maksimal 2 MB. Rasio 16:9 tampil paling baik.</p>
                </div>
                <div>
                    <label for="dokumen" class="{{ $label }}">Dokumen pendukung</label>
                    <input id="dokumen" type="file" name="dokumen" accept=".pdf" required class="mt-1.5 block w-full text-sm file:mr-3 file:h-9 file:px-3 file:rounded-md file:border file:border-line file:bg-paper file:text-sm file:font-semibold hover:file:bg-zinc-100">
                    <p class="{{ $bantuan }}">PDF maksimal 5 MB. Hanya dilihat admin.</p>
                </div>
            </section>

            <div class="flex items-center gap-3">
                <button type="submit" class="h-11 px-6 rounded-md bg-brand-600 text-white font-semibold hover:bg-brand-700">Kirim pengajuan</button>
                <a href="{{ route('events.mine') }}" class="h-11 px-4 inline-flex items-center rounded-md text-sm font-semibold text-muted hover:text-ink">Batal</a>
            </div>
        </form>
    </main>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const teksPerKategori = {
            event: {
                judul: 'Nama event', mulai: 'Mulai acara', selesai: 'Selesai acara',
                deskripsi: 'Deskripsi dan susunan acara', benefit: 'Fasilitas peserta',
                phDeskripsi: '08.00 Registrasi peserta\n09.00 Sambutan\n09.30 Sesi utama ...', phBenefit: 'Sertifikat, konsumsi, SKKM ...',
                bantuanLink: 'Misalnya Google Form atau halaman resmi penyelenggara.'
            },
            lomba: {
                judul: 'Nama lomba', mulai: 'Mulai lomba', selesai: 'Selesai lomba',
                deskripsi: 'Deskripsi, ketentuan, dan alur lomba', benefit: 'Hadiah',
                phDeskripsi: 'Ketentuan peserta, format tim, tahapan seleksi, dan jadwal babak final.', phBenefit: 'Juara 1: Rp5.000.000 dan sertifikat ...',
                bantuanLink: 'Halaman pendaftaran atau guidebook lomba.'
            },
            beasiswa: {
                judul: 'Nama program beasiswa', mulai: 'Pendaftaran dibuka', selesai: 'Pendaftaran ditutup',
                deskripsi: 'Deskripsi dan persyaratan', benefit: 'Cakupan beasiswa',
                phDeskripsi: 'Syarat IPK, semester, berkas yang dibutuhkan, dan tahapan seleksi.', phBenefit: 'Biaya UKT penuh, uang saku bulanan ...',
                bantuanLink: 'Disarankan diisi: halaman resmi tempat mahasiswa mendaftar.'
            },
            magang: {
                judul: 'Posisi magang', mulai: 'Pendaftaran dibuka', selesai: 'Pendaftaran ditutup',
                deskripsi: 'Deskripsi pekerjaan dan kualifikasi', benefit: 'Benefit magang',
                phDeskripsi: 'Tanggung jawab, kualifikasi, durasi magang, dan sistem kerja.', phBenefit: 'Uang saku, sertifikat, konversi SKS ...',
                bantuanLink: 'Disarankan diisi: halaman lowongan resmi perusahaan.'
            }
        };

        function terapkanKategori(kunci) {
            const t = teksPerKategori[kunci] || teksPerKategori.event;
            const program = kunci === 'beasiswa' || kunci === 'magang';
            document.querySelector('[data-teks="judul"]').textContent = t.judul;
            document.querySelector('[data-teks="mulai"]').textContent = t.mulai;
            document.querySelector('[data-teks="selesai"]').textContent = t.selesai;
            document.querySelector('[data-teks="deskripsi"]').textContent = t.deskripsi;
            document.querySelector('[data-teks="benefit"]').textContent = t.benefit;
            document.querySelector('[data-teks="bantuan-link"]').textContent = t.bantuanLink;
            document.querySelector('[data-teks-placeholder="deskripsi"]').placeholder = t.phDeskripsi;
            document.querySelector('[data-teks-placeholder="benefit"]').placeholder = t.phBenefit;
            document.querySelector('[data-hanya="kegiatan"]').classList.toggle('hidden', program);
        }

        document.querySelectorAll('input[name="kategori"]').forEach(function (r) {
            r.addEventListener('change', function () { terapkanKategori(r.value); });
        });
        terapkanKategori(document.querySelector('input[name="kategori"]:checked')?.value || 'event');

        const inputKoordinat = document.getElementById('koordinat_gmaps');
        const [latAwal, lngAwal] = inputKoordinat.value.split(',').map(parseFloat);
        const awal = [isNaN(latAwal) ? -6.9730 : latAwal, isNaN(lngAwal) ? 107.6303 : lngAwal];

        const peta = L.map('map').setView(awal, 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(peta);

        const penanda = L.marker(awal, { draggable: true }).addTo(peta);
        function simpanTitik(pos) {
            inputKoordinat.value = pos.lat.toFixed(6) + ',' + pos.lng.toFixed(6);
        }
        penanda.on('dragend', function () { simpanTitik(penanda.getLatLng()); });
        peta.on('click', function (e) { penanda.setLatLng(e.latlng); simpanTitik(e.latlng); });

        const centangOnline = document.getElementById('online');
        centangOnline.addEventListener('change', function () {
            document.getElementById('blok-lokasi').classList.toggle('hidden', centangOnline.checked);
            document.getElementById('alamat_fisik').required = ! centangOnline.checked;
            if (! centangOnline.checked) { setTimeout(function () { peta.invalidateSize(); }, 50); }
        });
        document.getElementById('alamat_fisik').required = ! centangOnline.checked;
    </script>
@endpush
