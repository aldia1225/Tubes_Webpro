<script>
    document.querySelectorAll('[data-panel]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const panel = document.getElementById(tombol.dataset.panel);
            const buka = panel.hidden;
            panel.hidden = ! buka;
            tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
            const label = tombol.querySelector('[data-label]');
            if (label) {
                label.textContent = buka ? tombol.dataset.labelTutup : tombol.dataset.labelBuka;
            }
            if (buka) {
                const fokus = panel.querySelector('[data-fokus]');
                if (fokus) { fokus.focus(); }
            }
        });
    });
</script>
