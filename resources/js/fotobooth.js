// Fotobooth Campus Expo 2027: foto dari kamera atau galeri, diberi bingkai, lalu disimpan 9:16 (1080 × 1920)
// supaya pas untuk Instagram Story. Semua diproses di HP pengunjung; tidak ada foto yang diunggah ke server.
// Modul ini baru dimuat saat fotobooth dibuka, jadi tidak membebani beranda.

const W = 1080;
const H = 1920;
const SKALA_PRATINJAU = 0.5;
const UKURAN_FOTO_MAKS = 1600;

const WARNA = {
    krem: '#FFF8EC',
    tinta: '#1F2410',
    redup: '#565A3E',
    zaitun: '#4B5425',
    zaitunBrand: '#878344',
    zaitunMuda: '#E9EBC6',
    magenta: '#C35077',
    magentaTua: '#A63D63',
    oranye: '#F7921C',
    oranyeTerang: '#FBA94A',
    oranyeMuda: '#FFE2BF',
    rose: '#FEB6C1',
    roseMuda: '#FFE3E8',
    putih: '#FFFFFF',
};

const JUDUL = '"Fredoka Variable", "Fredoka", ui-rounded, system-ui, sans-serif';
const ISI = '"Nunito Variable", "Nunito", system-ui, sans-serif';

// Bentuk hiasan sama dengan komponen <x-hias> di situs (kotak 24 × 24).
const BENTUK = {
    bintang: new Path2D('M12 2.4l2.95 6.02 6.63.93-4.81 4.65 1.15 6.6L12 17.5l-5.92 3.1 1.15-6.6L2.42 9.35l6.63-.93z'),
    kilau: new Path2D('M12 1.5c.7 5.6 3.3 8.6 9.5 10.5-6.2 1.9-8.8 4.9-9.5 10.5-.7-5.6-3.3-8.6-9.5-10.5C8.7 10.1 11.3 7.1 12 1.5z'),
    daun: new Path2D('M3.5 20.5C3.5 10.6 9.6 3.5 20.5 3.5c0 10.9-7.1 17-17 17z'),
    urat: new Path2D('M3.5 20.5L14.5 9.5'),
};

// ---------- Alat gambar ----------

function kanvas(w, h) {
    const c = document.createElement('canvas');
    c.width = w;
    c.height = h;
    return c;
}

function stiker(ctx, jenis, x, y, ukuran, warna, sudut = 0) {
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate((sudut * Math.PI) / 180);
    ctx.scale(ukuran / 24, ukuran / 24);
    ctx.translate(-12, -12);
    ctx.lineJoin = 'round';
    ctx.lineCap = 'round';
    ctx.lineWidth = 1.6;
    ctx.strokeStyle = WARNA.tinta;
    ctx.fillStyle = warna;
    ctx.fill(BENTUK[jenis]);
    ctx.stroke(BENTUK[jenis]);
    if (jenis === 'daun') ctx.stroke(BENTUK.urat);
    ctx.restore();
}

function bunga(ctx, x, y, ukuran, warna) {
    const s = ukuran / 24;
    ctx.save();
    ctx.translate(x - 12 * s, y - 12 * s);
    ctx.scale(s, s);
    ctx.lineWidth = 1.4;
    ctx.strokeStyle = WARNA.tinta;
    ctx.fillStyle = warna;
    [[12, 6.2], [17.5, 10.2], [15.4, 16.7], [8.6, 16.7], [6.5, 10.2]].forEach(([cx, cy]) => {
        ctx.beginPath();
        ctx.arc(cx, cy, 4.4, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();
    });
    ctx.beginPath();
    ctx.arc(12, 12, 3.6, 0, Math.PI * 2);
    ctx.fillStyle = WARNA.oranye;
    ctx.fill();
    ctx.stroke();
    ctx.restore();
}

// Persegi panjang bersudut bulat (ctx.roundRect belum ada di semua HP).
function kotak(ctx, x, y, w, h, r) {
    const [a, b, c, d] = Array.isArray(r) ? r : [r, r, r, r];
    ctx.beginPath();
    ctx.moveTo(x + a, y);
    ctx.lineTo(x + w - b, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + b);
    ctx.lineTo(x + w, y + h - c);
    ctx.quadraticCurveTo(x + w, y + h, x + w - c, y + h);
    ctx.lineTo(x + d, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - d);
    ctx.lineTo(x, y + a);
    ctx.quadraticCurveTo(x, y, x + a, y);
    ctx.closePath();
}

// Bentuk gerbang taman: setengah lingkaran di atas, sudut bawah membulat.
function gerbang(ctx, x, y, w, h, r) {
    const jari = w / 2;
    ctx.beginPath();
    ctx.moveTo(x, y + jari);
    ctx.arc(x + jari, y + jari, jari, Math.PI, 0);
    ctx.lineTo(x + w, y + h - r);
    ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    ctx.lineTo(x + r, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - r);
    ctx.closePath();
}

function jalur(ctx, slot) {
    if (slot.bentuk === 'gerbang') gerbang(ctx, slot.x, slot.y, slot.w, slot.h, slot.r);
    else kotak(ctx, slot.x, slot.y, slot.w, slot.h, slot.r ?? 0);
}

// Bentuk diberi bayangan keras (geser ke kanan bawah), isi, dan garis tepi.
function bentukPop(ctx, gambarJalur, { isi, geser = 14, tebal = 8 }) {
    ctx.save();
    ctx.translate(geser, geser);
    gambarJalur();
    ctx.fillStyle = WARNA.tinta;
    ctx.fill();
    ctx.restore();
    gambarJalur();
    ctx.fillStyle = isi;
    ctx.fill();
    ctx.lineWidth = tebal;
    ctx.strokeStyle = WARNA.tinta;
    ctx.stroke();
}

function ukuranSumber(src) {
    return {
        w: src.videoWidth || src.naturalWidth || src.width,
        h: src.videoHeight || src.naturalHeight || src.height,
    };
}

// Foto memenuhi area (seperti object-fit: cover). Cermin untuk kamera depan.
function gambarCover(ctx, src, x, y, w, h, cermin = false) {
    const u = ukuranSumber(src);
    if (!u.w || !u.h) return;
    const skala = Math.max(w / u.w, h / u.h);
    const sw = w / skala;
    const sh = h / skala;
    const sx = (u.w - sw) / 2;
    const sy = (u.h - sh) / 2;
    if (cermin) {
        ctx.save();
        ctx.translate(x + w, y);
        ctx.scale(-1, 1);
        ctx.drawImage(src, sx, sy, sw, sh, 0, 0, w, h);
        ctx.restore();
    } else {
        ctx.drawImage(src, sx, sy, sw, sh, x, y, w, h);
    }
}

// Teks satu baris yang mengecil otomatis supaya muat.
function teksMuat(ctx, teks, x, y, lebarMaks, { ukuran, minimal = ukuran * 0.5, berat = 700, font = JUDUL, warna = WARNA.tinta, rata = 'left', bayangan = 0 }) {
    let u = ukuran;
    ctx.font = `${berat} ${u}px ${font}`;
    while (ctx.measureText(teks).width > lebarMaks && u > minimal) {
        u -= 2;
        ctx.font = `${berat} ${u}px ${font}`;
    }
    ctx.textAlign = rata;
    ctx.textBaseline = 'alphabetic';
    if (bayangan) {
        ctx.fillStyle = WARNA.tinta;
        ctx.fillText(teks, x + bayangan, y + bayangan, lebarMaks);
    }
    ctx.fillStyle = warna;
    ctx.fillText(teks, x, y, lebarMaks);
}

function titikTitik(ctx, warna, jarak = 40, r = 3) {
    ctx.fillStyle = warna;
    for (let y = jarak / 2; y < H; y += jarak) {
        for (let x = (y / jarak) % 2 ? jarak / 2 : jarak; x < W; x += jarak) {
            ctx.beginPath();
            ctx.arc(x, y, r, 0, Math.PI * 2);
            ctx.fill();
        }
    }
}

// Isi slot yang belum ada fotonya: latar polos, ikon kamera, dan tulisan "Fotomu di sini".
function slotKosong(ctx, slot, [warnaLatar, warnaTeks]) {
    ctx.save();
    putarSlot(ctx, slot);
    jalur(ctx, slot);
    ctx.clip();
    ctx.fillStyle = warnaLatar;
    ctx.fillRect(slot.x, slot.y, slot.w, slot.h);
    const cx = slot.x + slot.w / 2;
    const cy = slot.y + slot.h / 2 + (slot.bentuk === 'gerbang' ? 60 : -20);
    const r = Math.min(slot.w, slot.h) * 0.12;
    ctx.lineWidth = 8;
    ctx.strokeStyle = warnaTeks;
    kotak(ctx, cx - r * 1.3, cy - r * 0.9, r * 2.6, r * 1.9, 24);
    ctx.stroke();
    ctx.beginPath();
    ctx.arc(cx, cy + r * 0.05, r * 0.5, 0, Math.PI * 2);
    ctx.stroke();
    ctx.font = `700 ${Math.round(r * 0.62)}px ${JUDUL}`;
    ctx.fillStyle = warnaTeks;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'alphabetic';
    ctx.fillText('Fotomu di sini', cx, cy + r * 1.75);
    ctx.restore();
}

function gambarLogo(ctx, logo, x, y, tinggi) {
    if (!logo?.naturalWidth) return 0;
    const lebar = (tinggi * logo.naturalWidth) / logo.naturalHeight;
    ctx.drawImage(logo, x, y, lebar, tinggi);
    return lebar;
}

// ---------- Bingkai ----------
// Setiap bingkai punya slot foto, lapisan bawah (di belakang foto), dan lapisan atas (di depan foto).

const BINGKAI = {
    taman: {
        nama: 'Secret Garden',
        kosong: () => [WARNA.krem, WARNA.zaitunBrand],
        slot: [{ x: 130, y: 330, w: 820, h: 1130, r: 48, bentuk: 'gerbang' }],
        bawah(ctx, o) {
            ctx.fillStyle = WARNA.zaitun;
            ctx.fillRect(0, 0, W, H);
            titikTitik(ctx, 'rgba(255, 248, 236, 0.09)');
            ctx.fillStyle = WARNA.zaitunBrand;
            ctx.beginPath();
            ctx.arc(1000, 360, 250, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = WARNA.magenta;
            ctx.beginPath();
            ctx.arc(70, 1330, 200, 0, Math.PI * 2);
            ctx.fill();

            teksMuat(ctx, 'CAMPUSCAPE', W / 2, 168, 900, { ukuran: 132, warna: WARNA.rose, rata: 'center', bayangan: 8 });
            teksMuat(ctx, 'Explore the Landscape of Your Future', W / 2, 236, 900, { ukuran: 42, berat: 800, font: ISI, warna: WARNA.krem, rata: 'center' });

            const s = this.slot[0];
            bentukPop(ctx, () => gerbang(ctx, s.x, s.y, s.w, s.h, s.r), { isi: WARNA.krem, geser: 16, tebal: 0.01 });
        },
        atas(ctx, o) {
            const s = this.slot[0];
            gerbang(ctx, s.x, s.y, s.w, s.h, s.r);
            ctx.lineWidth = 10;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();

            stiker(ctx, 'bintang', 432, 352, 78, WARNA.oranye, -14);
            stiker(ctx, 'bintang', 540, 318, 112, WARNA.oranye);
            stiker(ctx, 'bintang', 648, 352, 78, WARNA.oranye, 14);
            bunga(ctx, 160, 1420, 170, WARNA.rose);
            bunga(ctx, 300, 1478, 96, WARNA.magenta);
            stiker(ctx, 'daun', 930, 1400, 180, WARNA.zaitunBrand, 4);
            stiker(ctx, 'daun', 820, 1470, 104, WARNA.zaitunMuda, -30);
            stiker(ctx, 'kilau', 96, 560, 70, WARNA.krem, 0);
            stiker(ctx, 'kilau', 990, 820, 58, WARNA.oranye, 0);

            bentukPop(ctx, () => kotak(ctx, 80, 1540, 920, 300, 48), { isi: WARNA.krem, geser: 14, tebal: 8 });
            const lebarLogo = gambarLogo(ctx, o.logo, 112, 1562, 256);
            const xt = 112 + (lebarLogo || 200) + 34;
            const lebarTeks = 1000 - 40 - xt;
            teksMuat(ctx, 'CAMPUS EXPO 2027', xt, 1638, lebarTeks, { ukuran: 60, warna: WARNA.magenta });
            teksMuat(ctx, o.lokasi, xt, 1696, lebarTeks, { ukuran: 38, berat: 800, font: ISI });
            teksMuat(ctx, o.tanggal, xt, 1748, lebarTeks, { ukuran: 36, berat: 800, font: ISI, warna: WARNA.zaitun });
            if (o.akun) teksMuat(ctx, o.akun, xt, 1800, lebarTeks, { ukuran: 34, berat: 800, font: ISI, warna: WARNA.magentaTua });
        },
    },

    strip: {
        nama: 'Photo Strip',
        kosong: (i) => [i % 2 ? WARNA.oranyeMuda : WARNA.zaitunMuda, WARNA.zaitun],
        slot: [
            { x: 130, y: 286, w: 820, h: 440, r: 6, sudut: -1.6 },
            { x: 130, y: 806, w: 820, h: 440, r: 6, sudut: 1.4 },
            { x: 130, y: 1326, w: 820, h: 440, r: 6, sudut: -1.1 },
        ],
        bawah(ctx, o) {
            ctx.fillStyle = WARNA.roseMuda;
            ctx.fillRect(0, 0, W, H);
            titikTitik(ctx, 'rgba(31, 36, 16, 0.08)');
            ctx.fillStyle = WARNA.rose;
            ctx.beginPath();
            ctx.arc(1010, 150, 210, 0, Math.PI * 2);
            ctx.fill();

            const lebarLogo = o.logo?.naturalWidth ? (150 * o.logo.naturalWidth) / o.logo.naturalHeight : 0;
            gambarLogo(ctx, o.logo, 70, 70, 150);
            teksMuat(ctx, 'CAMPUS EXPO', 70 + lebarLogo + 28, 150, 700, { ukuran: 92, warna: WARNA.magentaTua, bayangan: 5 });
            teksMuat(ctx, '2027 · PHOTO STRIP', 70 + lebarLogo + 32, 206, 700, { ukuran: 38, berat: 800, font: ISI, warna: WARNA.zaitun });

            this.slot.forEach((s) => {
                ctx.save();
                putarSlot(ctx, s);
                bentukPop(ctx, () => kotak(ctx, s.x - 22, s.y - 22, s.w + 44, s.h + 44, 18), { isi: WARNA.putih, geser: 12, tebal: 0.01 });
                ctx.restore();
            });
        },
        atas(ctx, o) {
            this.slot.forEach((s, i) => {
                ctx.save();
                putarSlot(ctx, s);
                kotak(ctx, s.x - 22, s.y - 22, s.w + 44, s.h + 44, 18);
                ctx.lineWidth = 8;
                ctx.strokeStyle = WARNA.tinta;
                ctx.stroke();
                kotak(ctx, s.x, s.y, s.w, s.h, s.r);
                ctx.lineWidth = 4;
                ctx.stroke();
                // Selotip di atas setiap foto.
                ctx.translate(s.x + s.w / 2, s.y - 22);
                ctx.rotate(((i % 2 ? 4 : -5) * Math.PI) / 180);
                ctx.fillStyle = i === 1 ? 'rgba(195, 80, 119, 0.85)' : 'rgba(247, 146, 28, 0.88)';
                ctx.fillRect(-95, -26, 190, 52);
                ctx.restore();
            });

            stiker(ctx, 'bintang', 120, 300, 96, WARNA.oranye, -12);
            stiker(ctx, 'kilau', 975, 790, 84, WARNA.putih);
            bunga(ctx, 985, 1340, 130, WARNA.rose);
            stiker(ctx, 'daun', 100, 1300, 110, WARNA.zaitunBrand, -8);

            teksMuat(ctx, 'Explore the Landscape of Your Future', W / 2, 1846, 980, { ukuran: 50, warna: WARNA.magentaTua, rata: 'center' });
            teksMuat(ctx, [o.tanggal, o.akun].filter(Boolean).join(' · '), W / 2, 1894, 980, { ukuran: 32, berat: 800, font: ISI, warna: WARNA.tinta, rata: 'center' });
        },
    },

    pass: {
        nama: 'Future Pass',
        butuhTeks: true,
        kosong: () => [WARNA.roseMuda, WARNA.magentaTua],
        slot: [{ x: 160, y: 380, w: 760, h: 830, r: 40 }],
        bawah(ctx, o) {
            ctx.fillStyle = WARNA.oranye;
            ctx.fillRect(0, 0, W, H);
            // Sinar matahari dari tengah.
            ctx.save();
            ctx.translate(W / 2, 700);
            ctx.fillStyle = WARNA.oranyeTerang;
            for (let i = 0; i < 18; i += 1) {
                ctx.rotate((Math.PI * 2) / 18);
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.lineTo(-110, -1700);
                ctx.lineTo(110, -1700);
                ctx.closePath();
                if (i % 2 === 0) ctx.fill();
            }
            ctx.restore();

            bentukPop(ctx, () => kotak(ctx, 90, 150, 900, 1650, 56), { isi: WARNA.krem, geser: 18, tebal: 10 });

            // Pita judul kartu.
            ctx.save();
            kotak(ctx, 90, 150, 900, 1650, 56);
            ctx.clip();
            ctx.fillStyle = WARNA.magentaTua;
            ctx.fillRect(90, 150, 900, 190);
            ctx.restore();
            ctx.beginPath();
            ctx.moveTo(90, 340);
            ctx.lineTo(990, 340);
            ctx.lineWidth = 8;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
            teksMuat(ctx, 'FUTURE PASS', 150, 268, 560, { ukuran: 92, warna: WARNA.putih, bayangan: 5 });
            teksMuat(ctx, 'CAMPUS EXPO 2027 · CAMPUSCAPE', 152, 318, 600, { ukuran: 30, berat: 800, font: ISI, warna: WARNA.rose });
            stiker(ctx, 'bintang', 800, 250, 62, WARNA.oranye, -14);
            stiker(ctx, 'bintang', 870, 226, 84, WARNA.oranye);
            stiker(ctx, 'bintang', 940, 250, 62, WARNA.oranye, 14);


            // Isian nama dan kampus impian.
            const label = (teks, y) => teksMuat(ctx, teks, 160, y, 760, { ukuran: 30, berat: 800, font: ISI, warna: WARNA.zaitun });
            const garisKosong = (y) => {
                ctx.save();
                ctx.setLineDash([4, 14]);
                ctx.lineCap = 'round';
                ctx.lineWidth = 6;
                ctx.strokeStyle = WARNA.zaitunBrand;
                ctx.beginPath();
                ctx.moveTo(164, y);
                ctx.lineTo(916, y);
                ctx.stroke();
                ctx.restore();
            };
            label('NAMA', 1272);
            if (o.nama) teksMuat(ctx, o.nama, 160, 1346, 760, { ukuran: 66, minimal: 36 });
            else garisKosong(1340);
            label('KAMPUS IMPIAN', 1412);
            if (o.kampus) teksMuat(ctx, o.kampus, 160, 1478, 760, { ukuran: 54, minimal: 30, berat: 600, warna: WARNA.magentaTua });
            else garisKosong(1474);

            // Garis sobek tiket dengan dua lekukan di tepi.
            ctx.save();
            ctx.setLineDash([22, 16]);
            ctx.lineWidth = 6;
            ctx.strokeStyle = WARNA.tinta;
            ctx.beginPath();
            ctx.moveTo(130, 1540);
            ctx.lineTo(950, 1540);
            ctx.stroke();
            ctx.restore();
            [90, 990].forEach((x) => {
                ctx.beginPath();
                ctx.arc(x, 1540, 36, 0, Math.PI * 2);
                ctx.fillStyle = WARNA.oranye;
                ctx.fill();
                ctx.lineWidth = 8;
                ctx.strokeStyle = WARNA.tinta;
                ctx.stroke();
            });

            const lebarLogo = gambarLogo(ctx, o.logo, 150, 1576, 190);
            const xt = 150 + (lebarLogo || 160) + 28;
            teksMuat(ctx, o.tanggal, xt, 1650, 600 - (xt - 150), { ukuran: 38, berat: 800, font: ISI });
            teksMuat(ctx, o.lokasi, xt, 1700, 600 - (xt - 150), { ukuran: 34, berat: 700, font: ISI, warna: WARNA.redup });
            if (o.akun) teksMuat(ctx, o.akun, xt, 1748, 600 - (xt - 150), { ukuran: 32, berat: 800, font: ISI, warna: WARNA.magentaTua });
            // "Barcode" hiasan.
            ctx.fillStyle = WARNA.tinta;
            [6, 3, 9, 4, 3, 8, 5, 3, 10, 4, 6, 3, 8].reduce((x, lebar, i) => {
                if (i % 2 === 0) ctx.fillRect(x, 1590, lebar, 170);
                return x + lebar + 6;
            }, 790);
        },
        atas(ctx) {
            const s = this.slot[0];
            kotak(ctx, s.x, s.y, s.w, s.h, s.r);
            ctx.lineWidth = 8;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
            stiker(ctx, 'kilau', 905, 410, 96, WARNA.rose, 0);
            stiker(ctx, 'bintang', 180, 1190, 84, WARNA.oranye, -10);
            bunga(ctx, 880, 1170, 120, WARNA.magenta);
        },
    },
};

function putarSlot(ctx, s) {
    if (!s.sudut) return;
    const cx = s.x + s.w / 2;
    const cy = s.y + s.h / 2;
    ctx.translate(cx, cy);
    ctx.rotate((s.sudut * Math.PI) / 180);
    ctx.translate(-cx, -cy);
}

// ---------- Fotobooth ----------

export function buatFotobooth(dialog) {
    const $ = (s) => dialog.querySelector(s);
    const layar = $('[data-fb-kanvas]');
    const ctxLayar = layar.getContext('2d');
    const hitungEl = $('[data-fb-hitung]');
    const kilatEl = $('[data-fb-kilat]');
    const pesanEl = $('[data-fb-pesan]');
    const inputFile = $('[data-fb-file]');
    const inputNama = $('[data-fb-nama]');
    const inputKampus = $('[data-fb-kampus]');
    const grupTeks = $('[data-fb-teks]');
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

    const opsi = () => ({
        logo,
        tanggal: dialog.dataset.tanggal,
        lokasi: dialog.dataset.lokasi,
        akun: dialog.dataset.akun,
        nama: (inputNama.value || '').trim().slice(0, 40),
        kampus: (inputKampus.value || '').trim().slice(0, 60),
    });

    const pesan = (teks = '') => {
        pesanEl.textContent = teks;
        pesanEl.hidden = !teks;
    };

    // Lapisan bawah dan atas digambar sekali per bingkai/teks, lalu dipakai ulang setiap frame kamera.
    function siapkanLapisan(skala) {
        const o = opsi();
        const kunci = [s.bingkai, skala, o.nama, o.kampus, logo.complete].join('|');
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
        const jumlahSlot = BINGKAI[s.bingkai].slot.length;
        try {
            while (s.slotAktif < jumlahSlot && s.mode === 'kamera') {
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
            s.sibuk = false;
            tombolJepret.disabled = false;
        }
    }

    function selesai() {
        hentikanKamera();
        pesan('Jadi! Simpan fotonya, lalu posting ke Instagram Story dan tag akun panitia.');
        aturMode('hasil');
        aksi.hasil.querySelector('[data-fb-simpan]')?.focus({ preventScroll: true });
        // Di HP isi jendela bisa sudah tergulir ke bawah: tampilkan lagi hasil fotonya utuh.
        const isi = $('.fb-isi');
        const jarak = $('[data-fb-panggung]').getBoundingClientRect().top - isi.getBoundingClientRect().top;
        if (jarak < 0) {
            isi.scrollBy({ top: jarak - 16, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        }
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
        const files = [...(inputFile.files || [])].filter((f) => f.type.startsWith('image/')).slice(0, 3);
        inputFile.value = '';
        if (!files.length) return;
        hentikanKamera();
        pesan('Memuat foto…');
        try {
            s.foto = await Promise.all(files.map(muatGambar));
            s.slotAktif = s.foto.length;
            selesai();
            if (BINGKAI[s.bingkai].slot.length > s.foto.length) {
                pesan('Tips: untuk Photo Strip, pilih sampai 3 foto sekaligus dari galeri.');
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

    function pilihBingkai(id) {
        if (!BINGKAI[id] || id === s.bingkai) return;
        s.bingkai = id;
        grupTeks.hidden = !BINGKAI[id].butuhTeks;
        if (s.mode === 'kamera') {
            s.foto = [];
            s.slotAktif = 0;
        }
        perbaruiLayar();
    }

    // ---------- Sambungan ke tombol ----------
    dialog.querySelectorAll('[data-fb-bingkai]').forEach((radio) => {
        radio.addEventListener('change', () => radio.checked && pilihBingkai(radio.value));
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
    [inputNama, inputKampus].forEach((input) => input.addEventListener('input', () => {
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
