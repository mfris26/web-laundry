// assets/js/skript.js

document.addEventListener('DOMContentLoaded', () => {
    console.log("LONDRIYUK System Ready!");

    // Preset date helpers for laporan export
    const startInput = document.getElementById('export-start');
    const endInput = document.getElementById('export-end');

    function formatDate(d) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    function setRange(start, end) {
        if (startInput) startInput.value = formatDate(start);
        if (endInput) endInput.value = formatDate(end);
    }

    const btnToday = document.getElementById('preset-today');
    const btn7 = document.getElementById('preset-7days');
    const btnMonth = document.getElementById('preset-month');

    const today = new Date();
    if (startInput && endInput) {
        // default to last 7 days
        const startDefault = new Date(); startDefault.setDate(today.getDate() - 6);
        setRange(startDefault, today);
    }

    if (btnToday) btnToday.addEventListener('click', () => { setRange(today, today); });
    if (btn7) btn7.addEventListener('click', () => { const s = new Date(); s.setDate(today.getDate() - 6); setRange(s, today); });
    if (btnMonth) btnMonth.addEventListener('click', () => {
        const first = new Date(today.getFullYear(), today.getMonth(), 1);
        const last = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        setRange(first, last);
    });

    // Persist the date inputs in localStorage
    const STORAGE_KEY = 'londriyuk.laporan.range';
    function saveRange() {
        if (!startInput || !endInput) return;
        localStorage.setItem(STORAGE_KEY, JSON.stringify({ start: startInput.value, end: endInput.value }));
    }

    function loadRange() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return false;
            const obj = JSON.parse(raw);
            if (obj && obj.start && obj.end) {
                if (startInput) startInput.value = obj.start;
                if (endInput) endInput.value = obj.end;
                return true;
            }
        } catch (e) { }
        return false;
    }

    // Load saved range if present, otherwise keep default set earlier
    if (!loadRange()) {
        // already set default above
    }

    [startInput, endInput].forEach(inp => {
        if (!inp) return;
        inp.addEventListener('change', saveRange);
    });

    // Preview handler: open preview in new tab with preview=1
    const previewBtn = document.getElementById('btn-preview');
    if (previewBtn) {
        previewBtn.addEventListener('click', () => {
            const s = startInput ? startInput.value : '';
            const e = endInput ? endInput.value : '';
            const params = new URLSearchParams();
            if (s) params.set('start_date', s);
            if (e) params.set('end_date', e);
            params.set('preview', '1');
            const url = '/londriyuk/pages/laporan_export.php?' + params.toString();
            window.open(url, '_blank');
        });
    }

    // 1. Animasi sederhana saat elemen muncul (Fade-in effect)
    const card = document.querySelector('.card');
    if (card) {
        card.style.opacity = 0;
        card.style.transition = 'opacity 0.8s ease-in-out';
        setTimeout(() => {
            card.style.opacity = 1;
        }, 100);
    }

    // 2. Auto-hitung total harga di halaman transaksi
    const layananSelect = document.querySelector('#layanan-select');
    const beratInput = document.querySelector('#berat-input');
    const totalHargaInput = document.querySelector('#total-harga');

    const hitungTotal = () => {
        if (!layananSelect || !beratInput || !totalHargaInput) return;

        const harga = parseFloat(layananSelect.selectedOptions[0]?.dataset.price || 0);
        const berat = parseFloat(beratInput.value || 0);
        const total = harga * berat;

        if (!isNaN(total) && total >= 0) {
            totalHargaInput.value = Math.round(total);
        } else {
            totalHargaInput.value = '';
        }
    };

    if (layananSelect) {
        layananSelect.addEventListener('change', hitungTotal);
    }
    if (beratInput) {
        beratInput.addEventListener('input', hitungTotal);
    }

    // 3. Fungsi untuk validasi form sederhana (nanti dipakai di halaman tambah transaksi)
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const inputs = form.querySelectorAll('input[required]');
            let valid = true;
            inputs.forEach(input => {
                if (input.value === "") {
                    alert("Mohon isi field: " + input.name);
                    valid = false;
                }
            });
            if (!valid) e.preventDefault();
        });
    });

    // Cetak laporan — buka konten laporan di jendela baru untuk print
    const printBtn = document.getElementById('print-report');
    if (printBtn) {
        printBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const report = document.getElementById('report');
            if (!report) { window.print(); return; }
            const cssHref = window.location.origin + '/assets/css/style.css';
            const w = window.open('', '_blank', 'width=900,height=700');
            w.document.write(`<!doctype html><html><head><meta charset="utf-8"><title>Laporan Transaksi</title><link rel="stylesheet" href="${cssHref}"></head><body>${report.innerHTML}</body></html>`);
            w.document.close();
            w.focus();
            setTimeout(() => { w.print(); }, 500);
        });
    }
});