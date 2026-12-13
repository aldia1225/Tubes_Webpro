<script>
    document.querySelectorAll('.countdown').forEach(function (el) {
        const mulai = new Date(el.dataset.mulai).getTime();
        const selesai = new Date(el.dataset.selesai).getTime();

        function tick() {
            const sekarang = Date.now();

            if (sekarang >= selesai) {
                el.textContent = 'Event Telah Selesai';
                clearInterval(timer);
                return;
            }

            if (sekarang >= mulai) {
                el.textContent = '● Sedang Berlangsung';
                return;
            }

            const dist = mulai - sekarang;
            const d = Math.floor(dist / 86400000);
            const h = Math.floor((dist % 86400000) / 3600000);
            const m = Math.floor((dist % 3600000) / 60000);
            const s = Math.floor((dist % 60000) / 1000);

            el.textContent = 'Dimulai: ' + d + 'h ' + h + 'j ' + m + 'm ' + s + 'd';
        }

        const timer = setInterval(tick, 1000);
        tick();
    });
</script>
