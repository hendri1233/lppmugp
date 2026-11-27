import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import {
    Chart,
    LineController,
    BarController,
    DoughnutController,
    LineElement,
    BarElement,
    PointElement,
    ArcElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend,
    Filler,
} from 'chart.js';

Chart.register(
    LineController, BarController, DoughnutController, LineElement, BarElement, PointElement,
    ArcElement, CategoryScale, LinearScale, Tooltip, Legend, Filler,
);

window.Alpine = Alpine;
Alpine.plugin(focus);

/* ------------------------------------------------------------------
 * Notifikasi toast
 * ------------------------------------------------------------------ */
Alpine.store('toast', {
    daftar: [],
    tampil(pesan, jenis = 'sukses', durasi = 5000) {
        const id = Date.now() + Math.random();
        this.daftar.push({ id, pesan, jenis });
        setTimeout(() => this.tutup(id), durasi);
    },
    tutup(id) {
        this.daftar = this.daftar.filter((t) => t.id !== id);
    },
});

/* ------------------------------------------------------------------
 * Area unggah PDF (seret-lepas + validasi + bilah kemajuan)
 * ------------------------------------------------------------------ */
Alpine.data('unggahBerkas', (maksMb = 5, namaAwal = '') => ({
    berkas: null,
    namaAwal,
    galat: '',
    seret: false,
    kemajuan: 0,
    mengunggah: false,
    init() {
        this.$el.closest('form')?.addEventListener('unggah-kemajuan', (e) => {
            this.mengunggah = true;
            this.kemajuan = e.detail;
        });
    },
    pilih(daftar) {
        this.galat = '';
        const f = daftar && daftar[0];
        if (!f) return;
        const pdf = f.type === 'application/pdf' || /\.pdf$/i.test(f.name);
        if (!pdf || f.size > maksMb * 1024 * 1024) {
            this.galat = `Berkas harus berformat PDF dan berukuran maksimal ${maksMb} MB.`;
            this.hapus();
            return;
        }
        const dt = new DataTransfer();
        dt.items.add(f);
        this.$refs.input.files = dt.files;
        this.berkas = f;
    },
    lepas(e) {
        this.seret = false;
        this.pilih(e.dataTransfer.files);
    },
    hapus() {
        this.berkas = null;
        if (this.$refs.input) this.$refs.input.value = '';
    },
    ukuran(b) {
        return b >= 1048576 ? (b / 1048576).toFixed(1).replace('.', ',') + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';
    },
}));

/* ------------------------------------------------------------------
 * Anggota tim: pilih dosen terdaftar (pencarian) atau ketik manual
 * ------------------------------------------------------------------ */
Alpine.data('anggotaTim', (daftar = [], awal = [], maks = 10) => ({
    daftar,
    anggota: awal.map((a) => ({ ...a, kunci: Math.random() })),
    cari: '',
    bukaHasil: false,
    sorot: 0,
    get penuh() {
        return this.anggota.length >= maks;
    },
    get hasil() {
        const k = this.cari.trim().toLowerCase();
        const dipilih = this.anggota.map((a) => a.id_user).filter(Boolean);
        return this.daftar
            .filter((d) => !dipilih.includes(d.id))
            .filter((d) => !k || d.nama.toLowerCase().includes(k) || (d.nidn || '').includes(k))
            .slice(0, 8);
    },
    pilih(d) {
        if (!d || this.penuh) return;
        this.anggota.push({ id_user: d.id, nama: d.nama, nidn: d.nidn, program_studi: d.prodi, kunci: Math.random() });
        this.cari = '';
        this.bukaHasil = false;
        this.sorot = 0;
    },
    tambahManual() {
        if (this.penuh) return;
        this.anggota.push({ id_user: null, nama: this.cari.trim(), nidn: '', program_studi: '', kunci: Math.random() });
        this.cari = '';
        this.bukaHasil = false;
        this.$nextTick(() => {
            const kolom = this.$root.querySelectorAll('[data-nama-manual]');
            kolom[kolom.length - 1]?.focus();
        });
    },
    hapus(i) {
        this.anggota.splice(i, 1);
    },
    tombol(e) {
        if (e.key === 'ArrowDown') { e.preventDefault(); this.bukaHasil = true; this.sorot = Math.min(this.sorot + 1, this.hasil.length - 1); }
        if (e.key === 'ArrowUp') { e.preventDefault(); this.sorot = Math.max(this.sorot - 1, 0); }
        if (e.key === 'Enter') { e.preventDefault(); this.hasil.length ? this.pilih(this.hasil[this.sorot]) : this.tambahManual(); }
        if (e.key === 'Escape') { this.bukaHasil = false; }
    },
}));

Alpine.start();

/* ------------------------------------------------------------------
 * Cegah kirim ganda + indikator memuat pada tombol
 * Form dengan [data-unggah] dikirim via XHR agar kemajuan unggah terlihat.
 * ------------------------------------------------------------------ */
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-tanpa-memuat')) return;

    if (form.dataset.terkirim === '1') {
        e.preventDefault();
        return;
    }
    form.dataset.terkirim = '1';

    const tombol = e.submitter;
    if (tombol) {
        tombol.classList.add('sedang-memuat');
        tombol.setAttribute('aria-busy', 'true');
        tombol.querySelector('[data-ikon-memuat]')?.classList.remove('hidden');
        tombol.querySelector('[data-ikon-biasa]')?.classList.add('hidden');
    }

    const inputBerkas = form.querySelector('input[type=file]');
    if (!form.hasAttribute('data-unggah') || !inputBerkas || !inputBerkas.files.length) return;

    e.preventDefault();
    const data = new FormData(form);
    if (tombol && tombol.name) data.set(tombol.name, tombol.value);

    const xhr = new XMLHttpRequest();
    xhr.open(form.method.toUpperCase(), form.action);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.upload.addEventListener('progress', (ev) => {
        if (ev.lengthComputable) {
            form.dispatchEvent(new CustomEvent('unggah-kemajuan', { detail: Math.round((ev.loaded / ev.total) * 100) }));
        }
    });
    xhr.onload = () => {
        let json = null;
        try {
            json = JSON.parse(xhr.responseText);
        } catch (_) {}
        if (xhr.status >= 200 && xhr.status < 300 && json && json.redirect) {
            window.location.href = json.redirect;
            return;
        }
        // Galat validasi/lainnya: kirim ulang secara biasa agar pesan galat tampil di halaman
        kirimBiasa(form, tombol);
    };
    xhr.onerror = () => kirimBiasa(form, tombol);
    form.dispatchEvent(new CustomEvent('unggah-kemajuan', { detail: 0 }));
    xhr.send(data);
});

function kirimBiasa(form, tombol) {
    if (tombol && tombol.name) {
        const h = document.createElement('input');
        h.type = 'hidden';
        h.name = tombol.name;
        h.value = tombol.value;
        form.appendChild(h);
    }
    HTMLFormElement.prototype.submit.call(form);
}

// Kembalikan status tombol jika halaman dipulihkan dari cache (tombol "kembali")
window.addEventListener('pageshow', (e) => {
    if (!e.persisted) return;
    document.querySelectorAll('form[data-terkirim]').forEach((f) => delete f.dataset.terkirim);
    document.querySelectorAll('.sedang-memuat').forEach((b) => b.classList.remove('sedang-memuat'));
});

/* ------------------------------------------------------------------
 * Grafik (Chart.js) dari atribut data-grafik
 * ------------------------------------------------------------------ */
const PALET = ['#123F8A', '#C9A227', '#16A34A', '#DC2626', '#2F66C8', '#D97706'];

document.querySelectorAll('canvas[data-grafik]').forEach((kanvas) => {
    const cfg = JSON.parse(kanvas.dataset.grafik);
    const donat = cfg.jenis === 'doughnut';
    new Chart(kanvas, {
        type: cfg.jenis || 'line',
        data: {
            labels: cfg.label,
            datasets: cfg.data.map((d, i) => ({
                label: d.label,
                data: d.nilai,
                borderColor: donat ? '#fff' : d.warna || PALET[i % PALET.length],
                backgroundColor: donat
                    ? d.warna || PALET
                    : cfg.jenis === 'bar'
                      ? d.warna || PALET[i % PALET.length]
                      : (d.warna || PALET[i % PALET.length]) + '22',
                fill: cfg.jenis === 'line' && i === 0,
                tension: 0.35,
                borderWidth: donat ? 2 : 2.5,
                pointRadius: 3,
                borderRadius: cfg.jenis === 'bar' ? 6 : 0,
                maxBarThickness: 28,
            })),
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 400 },
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans Variable', size: 13 } } },
                tooltip: { titleFont: { family: 'Plus Jakarta Sans Variable' }, bodyFont: { family: 'Plus Jakarta Sans Variable' } },
            },
            scales: donat
                ? {}
                : {
                      y: { beginAtZero: true, ticks: { precision: 0, font: { size: 12 } }, grid: { color: '#E5E7EB' } },
                      x: { ticks: { font: { size: 12 }, maxRotation: 0, autoSkip: true }, grid: { display: false } },
                  },
        },
    });
});
