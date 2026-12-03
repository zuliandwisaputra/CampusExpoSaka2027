// Fotobooth Campus Expo 2027: foto dari kamera atau galeri, diberi bingkai, lalu disimpan 9:16 (1080 × 1920)
// supaya pas untuk Instagram Story. Semua diproses di HP pengunjung; tidak ada foto yang diunggah ke server.
// Modul ini baru dimuat saat fotobooth dibuka, jadi tidak membebani beranda.
// Desain bingkai ada di fotobooth/bingkai.js, alat gambarnya di fotobooth/gambar.js.

import { W, H, JUDUL, ISI, kanvas, ukuranSumber, slotKosong, putarSlot, jalur, gambarCover } from './fotobooth/gambar.js';
import { BINGKAI } from './fotobooth/bingkai.js';

const SKALA_PRATINJAU = 0.5;
const UKURAN_FOTO_MAKS = 1600;
const ISIAN = ['nama', 'kampus', 'jurusan', 'harapan', 'geng'];

// ---------- Fotobooth ----------

export function buatFotobooth(dialog) {
    const $ = (s) => dialog.querySelector(s);
    const layar = $('[data-fb-kanvas]');
    const ctxLayar = layar.getContext('2d');
    const hitungEl = $('[data-fb-hitung]');
    const kilatEl = $('[data-fb-kilat]');
    const pesanEl = $('[data-fb-pesan]');
    const inputFile = $('[data-fb-file]');
    const grupTeks = $('[data-fb-teks]');
    const poseEl = $('[data-fb-pose]');
    const input = Object.fromEntries(ISIAN.map((k) => [k, $(`[data-fb-input="${k}"]`)]));
    const aksi = {
        awal: $('[data-fb-aksi="awal"]'),
        kamera: $('[data-fb-aksi="kamera"]'),
        hasil: $('[data-fb-aksi="hasil"]'),
    };
    const tombolBagikan = $('[data-fb-bagikan]');
    const tombolJepret = $('[data-fb-jepret]');

    const video = document.createElement('video');
    video.setAttribute('playsinline', '');
    video.muted = true;
    video.className = 'fb-video';
    $('[data-fb-panggung]').append(video);

    const logo = new Image();
    logo.decoding = 'async';
    logo.src = dialog.dataset.logo;

    const s = {
        bingkai: 'taman',
        terakhir: { sendiri: 'taman', ramean: 'strip' },
        foto: [],
        slotAktif: 0,
        mode: 'awal',
        stream: null,
        depan: true,
        lapisan: null,
        kunciLapisan: '',
        raf: 0,
        sibuk: false,
    };

    // Isian teks hanya dipakai kalau bingkainya memintanya (mis. nama di Future Pass, nama geng di Squad).
    const opsi = () => {
        const dipakai = BINGKAI[s.bingkai].teks || [];
        const o = { logo, tanggal: dialog.dataset.tanggal || '', lokasi: dialog.dataset.lokasi || '', akun: dialog.dataset.akun || '' };
        ISIAN.forEach((k) => {
            const el = input[k];
            o[k] = el && dipakai.includes(k) ? el.value.replace(/\s+/g, ' ').trim().slice(0, el.maxLength > 0 ? el.maxLength : 60) : '';
        });
        return o;
    };

    const pesan = (teks = '') => {
        pesanEl.textContent = teks;
        pesanEl.hidden = !teks;
    };

    // Lapisan bawah dan atas digambar sekali per bingkai/teks, lalu dipakai ulang setiap frame kamera.
    function siapkanLapisan(skala) {
        const o = opsi();
        const kunci = [s.bingkai, skala, logo.complete, ...ISIAN.map((k) => o[k])].join('|');
        if (s.lapisan && s.kunciLapisan === kunci) return s.lapisan;
        const b = BINGKAI[s.bingkai];
        const buat = (fn) => {
            const c = kanvas(Math.round(W * skala), Math.round(H * skala));
            const ctx = c.getContext('2d');
            ctx.scale(skala, skala);
            fn.call(b, ctx, o);
            return c;
        };
        s.lapisan = { bawah: buat(b.bawah), atas: buat(b.atas), skala };
        s.kunciLapisan = kunci;
        return s.lapisan;
    }

    function gambarFoto(ctx, skala) {
        const b = BINGKAI[s.bingkai];
        b.slot.forEach((slot, i) => {
            let src = null;
            let cermin = false;
            if (s.mode === 'kamera' && i === s.slotAktif && video.readyState >= 2) {
                src = video;
                cermin = s.depan;
            } else if (s.foto.length) {
                src = s.foto[i] ?? s.foto[i % s.foto.length];
                if (s.mode === 'kamera' && i > s.slotAktif) src = null;
            }
            ctx.save();
            ctx.scale(skala, skala);
            if (!src) {
                slotKosong(ctx, slot, b.kosong(i));
                ctx.restore();
                return;
            }
            putarSlot(ctx, slot);
            jalur(ctx, slot);
            ctx.clip();
            gambarCover(ctx, src, slot.x, slot.y, slot.w, slot.h, cermin);
            ctx.restore();
        });
    }

    function gambar(ctx, skala) {
        const l = siapkanLapisan(skala);
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.drawImage(l.bawah, 0, 0);
        gambarFoto(ctx, skala);
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.drawImage(l.atas, 0, 0);
    }

    const perbaruiLayar = () => gambar(ctxLayar, SKALA_PRATINJAU);

    function putar() {
        perbaruiLayar();
        s.raf = s.mode === 'kamera' ? requestAnimationFrame(putar) : 0;
    }

    function aturMode(mode) {
        s.mode = mode;
        Object.entries(aksi).forEach(([nama, el]) => {
            el.hidden = nama !== mode;
        });
        dialog.dataset.mode = mode;
        cancelAnimationFrame(s.raf);
        s.raf = 0;
        if (mode === 'kamera') putar();
        else perbaruiLayar();
    }

    function hentikanKamera() {
        s.stream?.getTracks().forEach((t) => t.stop());
        s.stream = null;
        video.srcObject = null;
    }

    async function bukaKamera() {
        if (!navigator.mediaDevices?.getUserMedia) {
            pesan(window.isSecureContext === false
                ? 'Kamera hanya bisa dibuka di alamat https. Pilih foto dari galeri saja ya.'
                : 'Browser ini belum bisa membuka kamera. Pilih foto dari galeri saja ya.');
            return;
        }
        hentikanKamera();
        pesan('Membuka kamera…');
        try {
            s.stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: s.depan ? 'user' : 'environment', width: { ideal: 1280 }, height: { ideal: 1280 } },
                audio: false,
            });
            video.srcObject = s.stream;
            await video.play();
            s.foto = [];
            s.slotAktif = 0;
            pesan('');
            aturMode('kamera');
            tombolJepret.focus({ preventScroll: true });
            tampilkanPanggung();
        } catch (e) {
            hentikanKamera();
            pesan(e?.name === 'NotAllowedError'
                ? 'Izin kamera ditolak. Izinkan kamera di pengaturan browser, atau pilih foto dari galeri.'
                : 'Kamera tidak bisa dibuka. Pilih foto dari galeri saja ya.');
            aturMode('awal');
        }
    }

    // Foto dari kamera disalin ke kanvas (ukuran dibatasi supaya hemat memori).
    function potretVideo() {
        const u = ukuranSumber(video);
        const k = Math.min(1, UKURAN_FOTO_MAKS / Math.max(u.w, u.h));
        const c = kanvas(Math.round(u.w * k), Math.round(u.h * k));
        const ctx = c.getContext('2d');
        if (s.depan) {
            ctx.translate(c.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, c.width, c.height);
        return c;
    }

    const tunggu = (ms) => new Promise((r) => setTimeout(r, ms));

    async function jepret() {
        if (s.sibuk || s.mode !== 'kamera') return;
        s.sibuk = true;
        tombolJepret.disabled = true;
        const b = BINGKAI[s.bingkai];
        const jumlahSlot = b.slot.length;
        try {
            while (s.slotAktif < jumlahSlot && s.mode === 'kamera') {
                const pose = b.pose?.[s.slotAktif];
                if (pose) {
                    poseEl.textContent = jumlahSlot > 1 ? `Pose ${s.slotAktif + 1}/${jumlahSlot}: ${pose}` : pose;
                    poseEl.hidden = false;
                }
                for (let n = 3; n > 0; n -= 1) {
                    hitungEl.textContent = String(n);
                    hitungEl.hidden = false;
                    await tunggu(800);
                    if (s.mode !== 'kamera') return;
                }
                hitungEl.hidden = true;
                s.foto[s.slotAktif] = potretVideo();
                kilatEl.classList.remove('nyala');
                void kilatEl.offsetWidth;
                kilatEl.classList.add('nyala');
                s.slotAktif += 1;
                if (s.slotAktif < jumlahSlot) {
                    pesan(`Foto ${s.slotAktif} dari ${jumlahSlot} tersimpan. Siap-siap pose berikutnya!`);
                    await tunggu(700);
                }
            }
            if (s.mode === 'kamera') selesai();
        } finally {
            hitungEl.hidden = true;
            poseEl.hidden = true;
            s.sibuk = false;
            tombolJepret.disabled = false;
        }
    }

    // Di HP isi jendela bisa sudah tergulir ke bawah (memilih bingkai): gulir lagi supaya pratinjau terlihat utuh.
    function tampilkanPanggung() {
        const isi = $('.fb-isi');
        const jarak = $('[data-fb-panggung]').getBoundingClientRect().top - isi.getBoundingClientRect().top;
        if (jarak < 0) {
            isi.scrollBy({ top: jarak - 16, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        }
    }

    function selesai() {
        hentikanKamera();
        pesan('Jadi! Simpan fotonya, lalu posting ke Instagram Story dan tag akun panitia.');
        aturMode('hasil');
        aksi.hasil.querySelector('[data-fb-simpan]')?.focus({ preventScroll: true });
        tampilkanPanggung();
    }

    function muatGambar(file) {
        return new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => {
                const k = Math.min(1, UKURAN_FOTO_MAKS / Math.max(img.naturalWidth, img.naturalHeight));
                const c = kanvas(Math.round(img.naturalWidth * k), Math.round(img.naturalHeight * k));
                c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
                URL.revokeObjectURL(url);
                resolve(c);
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                reject(new Error('gagal'));
            };
            img.src = url;
        });
    }

    async function dariGaleri() {
        const b = BINGKAI[s.bingkai];
        const files = [...(inputFile.files || [])].filter((f) => f.type.startsWith('image/')).slice(0, b.slot.length);
        inputFile.value = '';
        if (!files.length) return;
        hentikanKamera();
        pesan('Memuat foto…');
        try {
            s.foto = await Promise.all(files.map(muatGambar));
            s.slotAktif = s.foto.length;
            selesai();
            if (b.slot.length > s.foto.length) {
                pesan(`Tips: bingkai ${b.nama} punya ${b.slot.length} tempat foto. Pilih ${b.slot.length} foto sekaligus dari galeri supaya beda semua.`);
            }
        } catch {
            pesan('Foto tidak bisa dibuka. Coba foto lain (JPG atau PNG).');
            aturMode(s.foto.length ? 'hasil' : 'awal');
        }
    }

    async function hasilBlob() {
        await document.fonts?.ready;
        const c = kanvas(W, H);
        gambar(c.getContext('2d'), 1);
        return new Promise((resolve) => c.toBlob(resolve, 'image/jpeg', 0.92));
    }

    const namaFile = () => `campus-expo-2027-${s.bingkai}-${new Date().toISOString().slice(0, 19).replace(/[-:T]/g, '')}.jpg`;

    async function simpan() {
        const blob = await hasilBlob();
        if (!blob) return pesan('Gagal membuat foto. Coba lagi ya.');
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = namaFile();
        document.body.append(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
        pesan('Foto tersimpan (9:16). Buka Instagram, pilih Story, lalu ambil foto ini dari galeri.');
    }

    async function bagikan() {
        const blob = await hasilBlob();
        if (!blob) return;
        const file = new File([blob], namaFile(), { type: 'image/jpeg' });
        try {
            await navigator.share({ files: [file], title: 'Campus Expo 2027', text: `Explore the Landscape of Your Future ${dialog.dataset.akun || ''}`.trim() });
        } catch (e) {
            if (e?.name !== 'AbortError') pesan('Tidak bisa membagikan langsung. Simpan fotonya dulu, lalu unggah dari galeri.');
        }
    }

    function tampilkanIsian() {
        const dipakai = BINGKAI[s.bingkai].teks || [];
        grupTeks.hidden = !dipakai.length;
        dialog.querySelectorAll('[data-fb-isian]').forEach((el) => {
            el.hidden = !dipakai.includes(el.dataset.fbIsian);
        });
    }

    function pilihBingkai(id) {
        if (!BINGKAI[id] || id === s.bingkai) return;
        s.bingkai = id;
        s.terakhir[BINGKAI[id].kategori] = id;
        tampilkanIsian();
        if (s.mode === 'kamera') {
            s.foto = [];
            s.slotAktif = 0;
        }
        perbaruiLayar();
    }

    // Tab Sendiri/Ramean menyaring pilihan bingkai; bingkai terakhir di tab itu dipilih lagi.
    function pilihKategori(kategori) {
        dialog.querySelectorAll('[data-fb-pilihan]').forEach((el) => {
            el.hidden = el.dataset.kategori !== kategori;
        });
        const radio = dialog.querySelector(`[data-fb-bingkai][value="${s.terakhir[kategori]}"]`);
        if (radio) {
            radio.checked = true;
            pilihBingkai(radio.value);
        }
    }

    // ---------- Sambungan ke tombol ----------
    dialog.querySelectorAll('[data-fb-bingkai]').forEach((radio) => {
        radio.addEventListener('change', () => radio.checked && pilihBingkai(radio.value));
    });
    dialog.querySelectorAll('[data-fb-kategori]').forEach((radio) => {
        radio.addEventListener('change', () => radio.checked && pilihKategori(radio.value));
    });
    $('[data-fb-kamera]').addEventListener('click', bukaKamera);
    tombolJepret.addEventListener('click', jepret);
    $('[data-fb-balik]').addEventListener('click', () => {
        s.depan = !s.depan;
        bukaKamera();
    });
    $('[data-fb-batal]').addEventListener('click', () => {
        hentikanKamera();
        s.foto = [];
        pesan('');
        aturMode('awal');
    });
    inputFile.addEventListener('change', dariGaleri);
    $('[data-fb-galeri]').addEventListener('click', () => inputFile.click());
    $('[data-fb-simpan]').addEventListener('click', simpan);
    $('[data-fb-ulangi]').addEventListener('click', () => {
        s.foto = [];
        s.slotAktif = 0;
        pesan('');
        aturMode('awal');
    });

    let tundaTeks = 0;
    Object.values(input).filter(Boolean).forEach((el) => el.addEventListener('input', () => {
        clearTimeout(tundaTeks);
        tundaTeks = setTimeout(() => s.mode !== 'kamera' && perbaruiLayar(), 120);
    }));

    // Tombol "Bagikan" hanya muncul kalau HP bisa membagikan file gambar (Android/iPhone modern).
    try {
        const uji = new File([new Blob(['x'], { type: 'image/jpeg' })], 'uji.jpg', { type: 'image/jpeg' });
        tombolBagikan.hidden = !(navigator.canShare && navigator.canShare({ files: [uji] }));
    } catch {
        tombolBagikan.hidden = true;
    }
    tombolBagikan.addEventListener('click', bagikan);

    logo.addEventListener('load', () => {
        s.lapisan = null;
        perbaruiLayar();
    });
    Promise.all([
        document.fonts?.load(`700 64px ${JUDUL}`),
        document.fonts?.load(`600 64px ${JUDUL}`),
        document.fonts?.load(`800 32px ${ISI}`),
    ]).catch(() => {}).finally(() => {
        s.lapisan = null;
        perbaruiLayar();
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden && s.mode === 'kamera') {
            hentikanKamera();
            aturMode(s.foto.length ? 'hasil' : 'awal');
        }
    });

    tampilkanIsian();
    aturMode('awal');

    return {
        mulai() {
            perbaruiLayar();
        },
        berhenti() {
            hentikanKamera();
            if (s.mode === 'kamera') aturMode(s.foto.length ? 'hasil' : 'awal');
        },
    };
}
