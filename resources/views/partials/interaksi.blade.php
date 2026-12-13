<script>
    (function () {
        const wadahToast = document.getElementById('wadah-toast');

        window.toast = function (pesan, jenis) {
            const sukses = jenis !== 'error';
            const el = document.createElement('div');
            el.className = 'toast pointer-events-auto flex items-start gap-3 bg-white border border-line border-l-4 rounded-md shadow-lg p-4 text-sm '
                + (sukses ? 'border-l-kat-magang' : 'border-l-brand-600');
            el.setAttribute('role', sukses ? 'status' : 'alert');
            el.dataset.tampil = 'false';

            const ikon = document.createElement('i');
            ikon.setAttribute('data-lucide', sukses ? 'circle-check' : 'circle-alert');
            ikon.className = 'w-5 h-5 shrink-0 ' + (sukses ? 'text-kat-magang' : 'text-brand-600');

            const teks = document.createElement('p');
            teks.className = 'flex-1';
            teks.textContent = pesan;

            const tutup = document.createElement('button');
            tutup.type = 'button';
            tutup.className = 'text-muted hover:text-ink -m-1 p-1';
            tutup.setAttribute('aria-label', 'Tutup notifikasi');
            tutup.innerHTML = '<i data-lucide="x" class="w-4 h-4"></i>';

            el.append(ikon, teks, tutup);
            wadahToast.appendChild(el);
            if (window.lucide) { lucide.createIcons(); }
            requestAnimationFrame(function () { requestAnimationFrame(function () { el.dataset.tampil = 'true'; }); });

            let timer;
            const hapus = function () {
                clearTimeout(timer);
                el.dataset.tampil = 'false';
                setTimeout(function () { el.remove(); }, 300);
            };
            tutup.addEventListener('click', hapus);
            const jadwalkan = function () { timer = setTimeout(hapus, sukses ? 4500 : 7000); };
            el.addEventListener('mouseenter', function () { clearTimeout(timer); });
            el.addEventListener('mouseleave', jadwalkan);
            jadwalkan();
        };

        const flash = @json(array_filter(['success' => session('success'), 'error' => session('error')]));
        Object.keys(flash).forEach(function (jenis) { window.toast(flash[jenis], jenis); });

        document.querySelectorAll('img[data-poster]').forEach(function (img) {
            const selesai = function () {
                img.classList.add('termuat');
                const wadah = img.closest('.poster-memuat');
                if (wadah) { wadah.classList.remove('poster-memuat'); }
            };
            if (img.complete && img.naturalWidth > 0) {
                selesai();
            } else {
                img.addEventListener('load', selesai, { once: true });
                img.addEventListener('error', selesai, { once: true });
            }
        });

        document.querySelectorAll('[data-panel]').forEach(function (tombol) {
            const panel = document.getElementById(tombol.dataset.panel);
            if (! panel) { return; }
            panel.inert = panel.dataset.terbuka !== 'true';

            tombol.addEventListener('click', function () {
                const buka = panel.dataset.terbuka !== 'true';
                panel.dataset.terbuka = buka ? 'true' : 'false';
                panel.inert = ! buka;
                tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');

                const label = tombol.querySelector('[data-label]');
                if (label) { label.textContent = buka ? tombol.dataset.labelTutup : tombol.dataset.labelBuka; }

                if (buka) {
                    const fokus = panel.querySelector('[data-fokus]');
                    if (fokus) { setTimeout(function () { fokus.focus({ preventScroll: true }); }, 300); }
                }
            });
        });

        document.querySelectorAll('[data-tab-bar]').forEach(function (bar) {
            const aktif = bar.querySelector('[data-aktif]');
            if (! aktif) { return; }

            const indikator = document.createElement('span');
            indikator.className = 'indikator-tab absolute bottom-0 h-0.5 bg-ink pointer-events-none';
            indikator.setAttribute('aria-hidden', 'true');
            bar.appendChild(indikator);

            const kunci = 'tab:' + bar.dataset.tabBar;
            let awal = null;
            try { awal = JSON.parse(sessionStorage.getItem(kunci)); sessionStorage.removeItem(kunci); } catch (e) {}

            const tujuan = { left: aktif.offsetLeft, width: aktif.offsetWidth };
            const pasang = function (posisi) {
                indikator.style.left = posisi.left + 'px';
                indikator.style.width = posisi.width + 'px';
            };

            indikator.style.transition = 'none';
            pasang(awal || tujuan);
            bar.classList.add('siap');
            void indikator.offsetWidth;
            indikator.style.transition = '';
            requestAnimationFrame(function () { pasang(tujuan); });

            bar.querySelectorAll('a').forEach(function (a) {
                a.addEventListener('click', function () {
                    try { sessionStorage.setItem(kunci, JSON.stringify(tujuan)); } catch (e) {}
                });
            });
        });

        const hitungMundur = document.querySelectorAll('[data-hitung-mundur]');
        if (hitungMundur.length) {
            const dua = function (n) { return String(n).padStart(2, '0'); };
            const perbarui = function () {
                hitungMundur.forEach(function (el) {
                    const sisa = new Date(el.dataset.hitungMundur).getTime() - Date.now();
                    if (sisa <= 0) {
                        el.textContent = 'Pendaftaran ditutup';
                        return;
                    }
                    const jam = Math.floor(sisa / 3600000);
                    const menit = Math.floor((sisa % 3600000) / 60000);
                    const detik = Math.floor((sisa % 60000) / 1000);
                    el.textContent = 'Ditutup dalam ' + dua(jam) + ':' + dua(menit) + ':' + dua(detik);
                });
            };
            perbarui();
            setInterval(perbarui, 1000);
        }

        document.querySelectorAll('form[data-daftar-ajax]').forEach(function (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const tombol = form.querySelector('button[type="submit"]');
                const teksAwal = tombol.textContent;
                tombol.disabled = true;
                tombol.textContent = 'Mendaftarkan...';

                try {
                    const respon = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(form),
                    });
                    const data = await respon.json();

                    if (respon.ok && data.ok) {
                        const hasil = document.createElement('p');
                        hasil.className = 'flex items-center gap-2 text-sm font-semibold text-kat-magang';
                        hasil.innerHTML = '<svg class="centang w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Anda sudah terdaftar.</span>';
                        document.querySelectorAll('form[data-daftar-ajax]').forEach(function (f) {
                            if (f.action === form.action) { f.replaceWith(hasil.cloneNode(true)); }
                        });
                        document.querySelectorAll('[data-info-batas]').forEach(function (el) { el.remove(); });
                        window.toast(data.pesan, 'success');
                    } else {
                        window.toast(data.pesan || 'Pendaftaran gagal. Muat ulang halaman lalu coba lagi.', 'error');
                        tombol.disabled = false;
                        tombol.textContent = teksAwal;
                    }
                } catch (err) {
                    window.toast('Tidak bisa terhubung ke server. Periksa koneksi, lalu muat ulang halaman.', 'error');
                    tombol.disabled = false;
                    tombol.textContent = teksAwal;
                }
            });
        });
    })();
</script>
