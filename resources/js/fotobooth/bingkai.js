// Desain bingkai fotobooth (kanvas 1080 × 1920). Setiap bingkai punya:
// - kategori: 'sendiri' atau 'ramean' (untuk pilihan di jendela fotobooth),
// - slot: tempat foto (jumlah slot = jumlah jepretan kamera / foto dari galeri),
// - teks: isian yang dipakai (nama, kampus, jurusan, harapan, geng),
// - pose: aba-aba gaya untuk tiap jepretan (opsional),
// - bawah(): lapisan di belakang foto, atas(): lapisan di depan foto.
// Bingkai baru cukup ditambahkan di sini, lalu didaftarkan juga di resources/views/publik/bagian/fotobooth.blade.php.

import {
    W, H, WARNA, ISI,
    stiker, bunga, ledakan, toga, laurel, konfeti, kotak, gerbang, jalur, putarSlot, bentukPop, selotip, pil, centang,
    garisKosong, teksMuat, teksBungkus, titikTitik, garisMiring, sinar, gambarLogo, lebarLogo, kakiInfo,
} from './gambar.js';

const gradasi = (ctx, y1, y2, dari, ke) => {
    const g = ctx.createLinearGradient(0, y1, 0, y2);
    g.addColorStop(0, dari);
    g.addColorStop(1, ke);
    ctx.fillStyle = g;
    ctx.fillRect(0, Math.min(y1, y2), W, Math.abs(y2 - y1));
};

function barcode(ctx, x, y, tinggi, warna = WARNA.tinta) {
    ctx.fillStyle = warna;
    [6, 3, 9, 4, 3, 8, 5, 3, 10, 4, 6, 3, 8].reduce((px, lebar, i) => {
        if (i % 2 === 0) ctx.fillRect(px, y, lebar, tinggi);
        return px + lebar + 6;
    }, x);
}

export const BINGKAI = {
    // ================= SENDIRI =================

    taman: {
        nama: 'Secret Garden',
        kategori: 'sendiri',
        kosong: () => [WARNA.krem, WARNA.zaitunBrand],
        slot: [{ x: 130, y: 330, w: 820, h: 1130, r: 48, bentuk: 'gerbang' }],
        bawah(ctx) {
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
            const l = gambarLogo(ctx, o.logo, 112, 1562, 256);
            const xt = 112 + (l || 200) + 34;
            const lebarTeks = 1000 - 40 - xt;
            teksMuat(ctx, 'CAMPUS EXPO 2027', xt, 1638, lebarTeks, { ukuran: 60, warna: WARNA.magenta });
            teksMuat(ctx, o.lokasi, xt, 1696, lebarTeks, { ukuran: 38, berat: 800, font: ISI });
            teksMuat(ctx, o.tanggal, xt, 1748, lebarTeks, { ukuran: 36, berat: 800, font: ISI, warna: WARNA.zaitun });
            if (o.akun) teksMuat(ctx, o.akun, xt, 1800, lebarTeks, { ukuran: 34, berat: 800, font: ISI, warna: WARNA.magentaTua });
        },
    },

    pass: {
        nama: 'Future Pass',
        kategori: 'sendiri',
        teks: ['nama', 'kampus'],
        kosong: () => [WARNA.roseMuda, WARNA.magentaTua],
        slot: [{ x: 160, y: 380, w: 760, h: 830, r: 40 }],
        bawah(ctx, o) {
            ctx.fillStyle = WARNA.oranye;
            ctx.fillRect(0, 0, W, H);
            sinar(ctx, W / 2, 700, WARNA.oranyeTerang);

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
            label('NAMA', 1272);
            if (o.nama) teksMuat(ctx, o.nama, 160, 1346, 760, { ukuran: 66, minimal: 36 });
            else garisKosong(ctx, 164, 916, 1340);
            label('KAMPUS IMPIAN', 1412);
            if (o.kampus) teksMuat(ctx, o.kampus, 160, 1478, 760, { ukuran: 54, minimal: 30, berat: 600, warna: WARNA.magentaTua });
            else garisKosong(ctx, 164, 916, 1474);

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

            const l = gambarLogo(ctx, o.logo, 150, 1576, 190);
            const xt = 150 + (l || 160) + 28;
            teksMuat(ctx, o.tanggal, xt, 1650, 600 - (xt - 150), { ukuran: 38, berat: 800, font: ISI });
            teksMuat(ctx, o.lokasi, xt, 1700, 600 - (xt - 150), { ukuran: 34, berat: 700, font: ISI, warna: WARNA.redup });
            if (o.akun) teksMuat(ctx, o.akun, xt, 1748, 600 - (xt - 150), { ukuran: 32, berat: 800, font: ISI, warna: WARNA.magentaTua });
            barcode(ctx, 790, 1590, 170);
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

    majalah: {
        nama: 'Cover Majalah',
        kategori: 'sendiri',
        teks: ['nama', 'kampus'],
        kosong: () => [WARNA.rose, WARNA.magentaTua],
        slot: [{ x: 0, y: 0, w: W, h: H, r: 0, ikon: 0.4 }],
        bawah() {},
        atas(ctx, o) {
            // Bayangan gelap tipis di atas dan bawah supaya tulisan tetap terbaca di foto apa pun.
            gradasi(ctx, 0, 620, 'rgba(31, 36, 16, 0.6)', 'rgba(31, 36, 16, 0)');
            gradasi(ctx, 1150, H, 'rgba(31, 36, 16, 0)', 'rgba(31, 36, 16, 0.85)');

            teksMuat(ctx, 'CAMPUSCAPE', W / 2, 330, 1000, { ukuran: 210, warna: WARNA.rose, rata: 'center', bayangan: 10, garis: 12 });
            ctx.fillStyle = WARNA.oranye;
            ctx.fillRect(60, 368, W - 120, 8);
            teksMuat(ctx, `EDISI SPESIAL CAMPUS EXPO 2027  ·  ${o.tanggal.toUpperCase()}`, W / 2, 428, 960, { ukuran: 32, berat: 900, font: ISI, warna: WARNA.krem, rata: 'center', bayangan: 3 });

            // Judul-judul liputan di sisi kiri.
            pil(ctx, 'EKSKLUSIF!', 60, 560, { warna: WARNA.oranye, ukuran: 34, sudut: -4 });
            teksBungkus(ctx, `Rahasia lolos ke ${o.kampus || 'kampus impian'}`, 60, 680, 600, { ukuran: 70, minimal: 46, maksBaris: 3, warna: WARNA.putih, bayangan: 5, garis: 8 });
            teksMuat(ctx, '10 jurusan yang lagi', W - 60, 1010, 440, { ukuran: 44, berat: 900, font: ISI, warna: WARNA.krem, rata: 'right', bayangan: 3, garis: 6 });
            teksMuat(ctx, 'NAIK DAUN', W - 60, 1080, 440, { ukuran: 72, warna: WARNA.oranye, rata: 'right', bayangan: 5, garis: 8 });
            teksMuat(ctx, 'Bocoran beasiswa', W - 60, 1150, 440, { ukuran: 44, berat: 900, font: ISI, warna: WARNA.krem, rata: 'right', bayangan: 3, garis: 6 });
            teksMuat(ctx, 'dari kakak alumni', W - 60, 1204, 440, { ukuran: 44, berat: 900, font: ISI, warna: WARNA.krem, rata: 'right', bayangan: 3, garis: 6 });

            ledakan(ctx, 190, 1290, 250, WARNA.oranye, -12, ['COVER', 'STAR!'], 46);

            // Nama sang bintang sampul.
            pil(ctx, 'CALON MAHASISWA', 60, 1488, { warna: WARNA.rose, ukuran: 32 });
            teksMuat(ctx, o.nama || 'Si Paling Ambis', 60, 1640, 960, { ukuran: 132, minimal: 64, warna: WARNA.putih, bayangan: 8, garis: 10 });
            teksMuat(ctx, o.kampus ? `menuju ${o.kampus}` : 'Explore the Landscape of Your Future', 64, 1704, 960, { ukuran: 42, berat: 800, font: ISI, warna: WARNA.krem, bayangan: 3 });

            // Kaki: logo, akun, dan barcode seperti majalah sungguhan.
            gambarLogo(ctx, o.logo, 60, 1748, 130);
            const xt = 60 + (lebarLogo(o.logo, 130) || 110) + 22;
            teksMuat(ctx, 'VOL. 01 · 2027', xt, 1806, 420, { ukuran: 32, berat: 900, font: ISI, warna: WARNA.oranye });
            if (o.akun) teksMuat(ctx, o.akun, xt, 1850, 420, { ukuran: 32, berat: 800, font: ISI, warna: WARNA.krem });
            bentukPop(ctx, () => kotak(ctx, 820, 1740, 200, 140, 14), { isi: WARNA.putih, geser: 6, tebal: 5 });
            barcode(ctx, 840, 1756, 84);
            teksMuat(ctx, 'Rp 0 · GRATIS', 920, 1866, 170, { ukuran: 22, berat: 900, font: ISI, rata: 'center' });
        },
    },

    wisuda: {
        nama: 'Future Graduate',
        kategori: 'sendiri',
        teks: ['nama', 'jurusan'],
        kosong: () => [WARNA.roseMuda, WARNA.magentaTua],
        slot: [{ x: 220, y: 470, w: 640, h: 640, bentuk: 'lingkaran', ikon: 0.52 }],
        bawah(ctx) {
            ctx.fillStyle = WARNA.magentaTua;
            ctx.fillRect(0, 0, W, H);
            sinar(ctx, W / 2, 790, 'rgba(255, 255, 255, 0.06)', 24, 90);
            konfeti(ctx, 2027, 80, { x: 0, y: 0, w: W, h: H }, [WARNA.oranye, WARNA.rose, WARNA.krem, WARNA.zaitunMuda]);

            teksMuat(ctx, 'FUTURE', W / 2, 220, 980, { ukuran: 140, warna: WARNA.krem, rata: 'center', bayangan: 9 });
            teksMuat(ctx, 'GRADUATE', W / 2, 345, 980, { ukuran: 140, warna: WARNA.oranye, rata: 'center', bayangan: 9 });

            // Pita medali (di belakang).
            [[-1, WARNA.rose], [1, WARNA.oranyeMuda]].forEach(([sisi, warna]) => {
                ctx.save();
                ctx.translate(540 + sisi * 150, 1080);
                ctx.rotate(sisi * 0.18);
                ctx.beginPath();
                ctx.moveTo(-85, 0);
                ctx.lineTo(85, 0);
                ctx.lineTo(85, 330);
                ctx.lineTo(0, 270);
                ctx.lineTo(-85, 330);
                ctx.closePath();
                ctx.fillStyle = warna;
                ctx.fill();
                ctx.lineWidth = 8;
                ctx.lineJoin = 'round';
                ctx.strokeStyle = WARNA.tinta;
                ctx.stroke();
                ctx.restore();
            });

            // Medali bergerigi di belakang foto.
            bentukPop(ctx, () => {
                ctx.beginPath();
                for (let i = 0; i <= 64; i += 1) {
                    const a = (i / 64) * Math.PI * 2;
                    const r = i % 2 ? 372 : 400;
                    ctx[i ? 'lineTo' : 'moveTo'](540 + Math.cos(a) * r, 790 + Math.sin(a) * r);
                }
                ctx.closePath();
            }, { isi: WARNA.oranye, geser: 16, tebal: 8 });
            ctx.beginPath();
            ctx.arc(540, 790, 346, 0, Math.PI * 2);
            ctx.fillStyle = WARNA.krem;
            ctx.fill();
            ctx.lineWidth = 8;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
        },
        atas(ctx, o) {
            const s = this.slot[0];
            jalur(ctx, s);
            ctx.lineWidth = 9;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
            toga(ctx, 300, 520, 330, -18);
            stiker(ctx, 'bintang', 880, 470, 90, WARNA.krem, 12);
            stiker(ctx, 'kilau', 950, 610, 64, WARNA.rose);
            stiker(ctx, 'kilau', 130, 1010, 70, WARNA.oranye);

            // Ijazah impian.
            bentukPop(ctx, () => kotak(ctx, 90, 1250, 900, 400, 40), { isi: WARNA.krem, geser: 16, tebal: 8 });
            ctx.save();
            kotak(ctx, 112, 1272, 856, 356, 26);
            ctx.lineWidth = 4;
            ctx.setLineDash([16, 12]);
            ctx.strokeStyle = WARNA.zaitunBrand;
            ctx.stroke();
            ctx.restore();
            teksMuat(ctx, 'IJAZAH IMPIAN · DENGAN INI MENYATAKAN', 150, 1338, 600, { ukuran: 28, berat: 900, font: ISI, warna: WARNA.magentaTua });
            if (o.nama) teksMuat(ctx, o.nama, 150, 1422, 620, { ukuran: 70, minimal: 40 });
            else garisKosong(ctx, 154, 760, 1416);
            teksMuat(ctx, 'calon sarjana jurusan', 150, 1488, 600, { ukuran: 30, berat: 800, font: ISI, warna: WARNA.zaitun });
            if (o.jurusan) teksMuat(ctx, o.jurusan, 150, 1560, 620, { ukuran: 54, minimal: 30, berat: 600, warna: WARNA.magentaTua });
            else garisKosong(ctx, 154, 760, 1554);
            ledakan(ctx, 870, 1470, 190, WARNA.rose, 10, ['WISUDA', 'SOON!'], 30);

            // Kaki.
            bentukPop(ctx, () => kotak(ctx, 90, 1696, 900, 170, 40), { isi: WARNA.putih, geser: 12, tebal: 8 });
            kakiInfo(ctx, o, 122, 1716, 840, { tinggiLogo: 130 });
        },
    },

    harapan: {
        nama: 'Seeds of Hope',
        kategori: 'sendiri',
        teks: ['nama', 'harapan'],
        kosong: () => [WARNA.zaitunMuda, WARNA.zaitun],
        slot: [{ x: 210, y: 360, w: 660, h: 680, r: 6, sudut: -3 }],
        bawah(ctx) {
            ctx.fillStyle = WARNA.roseMuda;
            ctx.fillRect(0, 0, W, H);
            titikTitik(ctx, 'rgba(166, 61, 99, 0.1)');
            ctx.fillStyle = WARNA.oranyeMuda;
            ctx.beginPath();
            ctx.arc(980, 260, 230, 0, Math.PI * 2);
            ctx.fill();

            // Bukit taman di bawah.
            ctx.fillStyle = WARNA.zaitunBrand;
            ctx.beginPath();
            ctx.moveTo(0, 1640);
            ctx.quadraticCurveTo(300, 1560, 620, 1650);
            ctx.quadraticCurveTo(880, 1720, W, 1640);
            ctx.lineTo(W, H);
            ctx.lineTo(0, H);
            ctx.closePath();
            ctx.fill();
            ctx.fillStyle = WARNA.zaitun;
            ctx.beginPath();
            ctx.moveTo(0, 1730);
            ctx.quadraticCurveTo(420, 1660, W, 1740);
            ctx.lineTo(W, H);
            ctx.lineTo(0, H);
            ctx.closePath();
            ctx.fill();

            teksMuat(ctx, 'SEEDS OF HOPE', W / 2, 205, 960, { ukuran: 118, warna: WARNA.magentaTua, rata: 'center', bayangan: 7 });
            teksMuat(ctx, 'Tanam harapanmu di Campus Expo 2027', W / 2, 272, 960, { ukuran: 38, berat: 800, font: ISI, warna: WARNA.zaitun, rata: 'center' });

            // Polaroid (bagian bawah lebih lebar untuk keterangan).
            const s = this.slot[0];
            ctx.save();
            putarSlot(ctx, s);
            bentukPop(ctx, () => kotak(ctx, s.x - 34, s.y - 34, s.w + 68, s.h + 190, 12), { isi: WARNA.putih, geser: 14, tebal: 8 });
            ctx.restore();
        },
        atas(ctx, o) {
            const s = this.slot[0];
            ctx.save();
            putarSlot(ctx, s);
            kotak(ctx, s.x, s.y, s.w, s.h, s.r);
            ctx.lineWidth = 5;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
            selotip(ctx, s.x + s.w / 2, s.y - 34, 230, -4, 'rgba(247, 146, 28, 0.85)');
            teksMuat(ctx, o.nama ? `${o.nama}, 2027` : 'Aku, 2027', s.x + s.w / 2, s.y + s.h + 112, s.w - 40, { ukuran: 64, minimal: 36, warna: WARNA.tinta, rata: 'center' });
            ctx.restore();

            bunga(ctx, 120, 1090, 150, WARNA.rose);
            bunga(ctx, 220, 1170, 84, WARNA.oranye);
            stiker(ctx, 'daun', 960, 1060, 150, WARNA.zaitunBrand, 8);
            stiker(ctx, 'kilau', 110, 430, 70, WARNA.oranye);
            stiker(ctx, 'bintang', 960, 520, 84, WARNA.oranye, 12);

            // Kartu harapan bergaris seperti kertas tulis.
            bentukPop(ctx, () => kotak(ctx, 100, 1290, 880, 400, 36), { isi: WARNA.krem, geser: 14, tebal: 8 });
            ctx.strokeStyle = 'rgba(135, 131, 68, 0.35)';
            ctx.lineWidth = 3;
            [1430, 1510, 1590].forEach((y) => {
                ctx.beginPath();
                ctx.moveTo(140, y);
                ctx.lineTo(940, y);
                ctx.stroke();
            });
            pil(ctx, 'HARAPANKU', 140, 1292, { warna: WARNA.magenta, warnaTeks: WARNA.putih, ukuran: 32, sudut: -3 });
            // Tunas tumbuh dari kartu.
            ctx.beginPath();
            ctx.moveTo(880, 1292);
            ctx.quadraticCurveTo(872, 1240, 890, 1200);
            ctx.lineWidth = 8;
            ctx.lineCap = 'round';
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
            stiker(ctx, 'daun', 930, 1190, 90, WARNA.zaitunMuda, 10);
            stiker(ctx, 'daun', 850, 1196, 80, WARNA.zaitunBrand, -100);
            if (o.harapan) {
                teksBungkus(ctx, `“${o.harapan}”`, 540, 1500, 800, { ukuran: 62, minimal: 36, maksBaris: 3, jarak: 1.22, rata: 'center', warna: WARNA.tinta, tengah: true });
            }

            teksMuat(ctx, `CAMPUS EXPO 2027 · ${o.tanggal}`, W / 2, 1818, 960, { ukuran: 40, berat: 700, warna: WARNA.krem, rata: 'center' });
            if (o.akun) teksMuat(ctx, o.akun, W / 2, 1866, 960, { ukuran: 32, berat: 800, font: ISI, warna: WARNA.rose, rata: 'center' });
        },
    },

    // ================= RAMEAN =================

    strip: {
        nama: 'Photo Strip',
        kategori: 'ramean',
        pose: ['Senyum manis dulu', 'Gaya bebas!', 'Pose paling heboh!'],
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

            const l = lebarLogo(o.logo, 150);
            gambarLogo(ctx, o.logo, 70, 70, 150);
            teksMuat(ctx, 'CAMPUS EXPO', 70 + l + 28, 150, 700, { ukuran: 92, warna: WARNA.magentaTua, bayangan: 5 });
            teksMuat(ctx, '2027 · PHOTO STRIP', 70 + l + 32, 206, 700, { ukuran: 38, berat: 800, font: ISI, warna: WARNA.zaitun });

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
                selotip(ctx, s.x + s.w / 2, s.y - 22, 190, i % 2 ? 4 : -5, i === 1 ? 'rgba(195, 80, 119, 0.85)' : 'rgba(247, 146, 28, 0.88)');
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

    squad: {
        nama: 'Squad Goals',
        kategori: 'ramean',
        teks: ['geng'],
        pose: ['Semua masuk frame, senyum!'],
        kosong: () => [WARNA.krem, WARNA.magentaTua],
        slot: [{ x: 80, y: 500, w: 920, h: 760, r: 30, sudut: -2 }],
        bawah(ctx) {
            ctx.fillStyle = WARNA.oranye;
            ctx.fillRect(0, 0, W, H);
            garisMiring(ctx, WARNA.oranyeTerang);

            teksMuat(ctx, 'SQUAD', W / 2, 330, 1000, { ukuran: 280, warna: WARNA.krem, rata: 'center', bayangan: 14, garis: 10 });

            const s = this.slot[0];
            ctx.save();
            putarSlot(ctx, s);
            bentukPop(ctx, () => kotak(ctx, s.x - 22, s.y - 22, s.w + 44, s.h + 44, 44), { isi: WARNA.putih, geser: 16, tebal: 0.01 });
            ctx.restore();
        },
        atas(ctx, o) {
            const s = this.slot[0];
            ctx.save();
            putarSlot(ctx, s);
            kotak(ctx, s.x - 22, s.y - 22, s.w + 44, s.h + 44, 44);
            ctx.lineWidth = 9;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke();
            kotak(ctx, s.x, s.y, s.w, s.h, s.r);
            ctx.lineWidth = 5;
            ctx.stroke();
            selotip(ctx, s.x + 30, s.y + 10, 200, -38, 'rgba(195, 80, 119, 0.85)');
            selotip(ctx, s.x + s.w - 30, s.y + 10, 200, 38, 'rgba(195, 80, 119, 0.85)');
            ctx.restore();

            pil(ctx, 'GOALS KE KAMPUS IMPIAN', W / 2, 420, { warna: WARNA.magentaTua, warnaTeks: WARNA.putih, ukuran: 40, sudut: -3, rata: 'center' });
            stiker(ctx, 'bintang', 90, 470, 110, WARNA.krem, -14);
            stiker(ctx, 'kilau', 1000, 1260, 90, WARNA.krem);
            bunga(ctx, 90, 1270, 130, WARNA.rose);

            // Pita nama geng.
            ctx.save();
            ctx.translate(W / 2, 1385);
            ctx.rotate((2 * Math.PI) / 180);
            [-1, 1].forEach((sisi) => {
                ctx.beginPath();
                ctx.moveTo(sisi * 400, -50);
                ctx.lineTo(sisi * 520, -50);
                ctx.lineTo(sisi * 470, 15);
                ctx.lineTo(sisi * 520, 80);
                ctx.lineTo(sisi * 400, 80);
                ctx.closePath();
                ctx.fillStyle = WARNA.magenta;
                ctx.fill();
                ctx.lineWidth = 8;
                ctx.lineJoin = 'round';
                ctx.strokeStyle = WARNA.tinta;
                ctx.stroke();
            });
            bentukPop(ctx, () => kotak(ctx, -440, -78, 880, 140, 20), { isi: WARNA.magentaTua, geser: 10, tebal: 8 });
            teksMuat(ctx, (o.geng || 'Bestie Seperjuangan').toUpperCase(), 0, 22, 820, { ukuran: 76, minimal: 38, warna: WARNA.putih, rata: 'center', bayangan: 5 });
            ctx.restore();

            // Ceklis lucu.
            bentukPop(ctx, () => kotak(ctx, 90, 1500, 900, 270, 36), { isi: WARNA.krem, geser: 14, tebal: 8 });
            [['Datang bareng ke Campus Expo', true], ['Foto bareng (udah nih!)', true], ['Kuliah bareng? Aamiin!', false]].forEach(([teks, cek], i) => {
                const y = 1544 + i * 74;
                centang(ctx, 130, y, 50, cek);
                teksMuat(ctx, teks, 204, y + 40, 520, { ukuran: 38, berat: 800, font: ISI, warna: cek ? WARNA.tinta : WARNA.magentaTua });
            });
            gambarLogo(ctx, o.logo, 790, 1530, 200);

            teksMuat(ctx, [`CAMPUS EXPO 2027 · ${o.tanggal}`, o.akun].filter(Boolean).join(' · '), W / 2, 1858, 980, { ukuran: 34, berat: 900, font: ISI, warna: WARNA.tinta, rata: 'center' });
        },
    },

    kolase: {
        nama: 'Kolase 4 Pose',
        kategori: 'ramean',
        teks: ['geng'],
        pose: ['Senyum lebar!', 'Pose mikir keras', 'Gaya calon maba', 'Paling heboh!'],
        kosong: (i) => [[WARNA.roseMuda, WARNA.oranyeMuda, WARNA.zaitunMuda, WARNA.krem][i % 4], WARNA.zaitun],
        slot: [
            { x: 78, y: 370, w: 446, h: 590, r: 22, sudut: -1.5 },
            { x: 556, y: 370, w: 446, h: 590, r: 22, sudut: 1.5 },
            { x: 78, y: 1010, w: 446, h: 590, r: 22, sudut: 1.2 },
            { x: 556, y: 1010, w: 446, h: 590, r: 22, sudut: -1.2 },
        ],
        bawah(ctx) {
            ctx.fillStyle = WARNA.zaitun;
            ctx.fillRect(0, 0, W, H);
            titikTitik(ctx, 'rgba(255, 248, 236, 0.1)');
            ctx.fillStyle = WARNA.zaitunBrand;
            ctx.beginPath();
            ctx.arc(80, 120, 220, 0, Math.PI * 2);
            ctx.fill();

            teksMuat(ctx, '4 POSE, 1 CERITA', W / 2, 200, 980, { ukuran: 112, warna: WARNA.rose, rata: 'center', bayangan: 8 });
            teksMuat(ctx, 'CAMPUSCAPE · Explore the Landscape of Your Future', W / 2, 268, 980, { ukuran: 34, berat: 800, font: ISI, warna: WARNA.krem, rata: 'center' });

            this.slot.forEach((s) => {
                ctx.save();
                putarSlot(ctx, s);
                bentukPop(ctx, () => kotak(ctx, s.x - 16, s.y - 16, s.w + 32, s.h + 32, 30), { isi: WARNA.krem, geser: 12, tebal: 0.01 });
                ctx.restore();
            });
        },
        atas(ctx, o) {
            const warnaPose = [WARNA.oranye, WARNA.rose, WARNA.putih, WARNA.oranye];
            this.slot.forEach((s, i) => {
                ctx.save();
                putarSlot(ctx, s);
                kotak(ctx, s.x - 16, s.y - 16, s.w + 32, s.h + 32, 30);
                ctx.lineWidth = 8;
                ctx.strokeStyle = WARNA.tinta;
                ctx.stroke();
                kotak(ctx, s.x, s.y, s.w, s.h, s.r);
                ctx.lineWidth = 4;
                ctx.stroke();
                // Nomor pose dan aba-aba gayanya.
                ctx.beginPath();
                ctx.arc(s.x + 44, s.y + 44, 34, 0, Math.PI * 2);
                ctx.fillStyle = WARNA.krem;
                ctx.fill();
                ctx.lineWidth = 6;
                ctx.stroke();
                teksMuat(ctx, String(i + 1), s.x + 44, s.y + 62, 60, { ukuran: 50, rata: 'center' });
                pil(ctx, this.pose[i], s.x + 20, s.y + s.h - 40, { warna: warnaPose[i], ukuran: 28, sudut: i % 2 ? 3 : -3 });
                ctx.restore();
            });
            stiker(ctx, 'bintang', 540, 985, 96, WARNA.oranye, 10);
            stiker(ctx, 'kilau', 1010, 370, 70, WARNA.krem);
            bunga(ctx, 60, 1610, 120, WARNA.rose);

            bentukPop(ctx, () => kotak(ctx, 90, 1660, 900, 200, 40), { isi: WARNA.krem, geser: 12, tebal: 8 });
            kakiInfo(ctx, o, 120, 1680, 840, { tinggiLogo: 160, judul: o.geng || 'CAMPUS EXPO 2027' });
        },
    },

    film: {
        nama: 'Poster Film',
        kategori: 'ramean',
        teks: ['geng'],
        pose: ['Pasang muka pemeran utama!'],
        kosong: () => [WARNA.zaitunBrand, WARNA.krem],
        slot: [{ x: 0, y: 0, w: W, h: 1480, r: 0, ikon: 0.48 }],
        bawah(ctx) {
            ctx.fillStyle = WARNA.tinta;
            ctx.fillRect(0, 0, W, H);
        },
        atas(ctx, o) {
            gradasi(ctx, 0, 520, 'rgba(31, 36, 16, 0.75)', 'rgba(31, 36, 16, 0)');
            gradasi(ctx, 1020, 1482, 'rgba(31, 36, 16, 0)', WARNA.tinta);

            const l = lebarLogo(o.logo, 130) || 110;
            bentukPop(ctx, () => kotak(ctx, (W - l) / 2 - 26, 60, l + 52, 162, 30), { isi: WARNA.krem, geser: 8, tebal: 6 });
            gambarLogo(ctx, o.logo, (W - l) / 2, 76, 130);
            teksMuat(ctx, 'CAMPUS EXPO 2027 MEMPERSEMBAHKAN', W / 2, 290, 900, { ukuran: 32, berat: 900, font: ISI, warna: WARNA.krem, rata: 'center', bayangan: 3 });
            laurel(ctx, 170, 450, 104, WARNA.oranye, ['OFFICIAL', 'SELECTION', 'CAMPUS EXPO']);
            laurel(ctx, 910, 450, 104, WARNA.oranye, ['PEMENANG', 'BEST SQUAD', '2027']);

            teksMuat(ctx, 'CAMPUSCAPE', W / 2, 1410, 1000, { ukuran: 200, warna: WARNA.oranye, rata: 'center', bayangan: 10, garis: 10 });
            teksMuat(ctx, 'Explore the Landscape of Your Future', W / 2, 1484, 960, { ukuran: 46, warna: WARNA.krem, rata: 'center' });

            teksMuat(ctx, 'DIBINTANGI', W / 2, 1572, 600, { ukuran: 30, berat: 900, font: ISI, warna: WARNA.rose, rata: 'center' });
            teksMuat(ctx, o.geng || 'Kamu dan Bestie', W / 2, 1646, 960, { ukuran: 78, minimal: 40, warna: WARNA.putih, rata: 'center' });

            const kredit = 'rgba(255, 248, 236, 0.62)';
            teksMuat(ctx, 'SUTRADARA MIMPI BESAR · PENATA GAYA KAMU SENDIRI · MUSIK SORAK TEMAN-TEMAN', W / 2, 1704, 980, { ukuran: 24, berat: 800, font: ISI, warna: kredit, rata: 'center' });
            teksMuat(ctx, 'SINEMATOGRAFI FOTOBOOTH CAMPUSCAPE · PEMERAN PENDUKUNG KAMPUS IMPIAN', W / 2, 1738, 980, { ukuran: 24, berat: 800, font: ISI, warna: kredit, rata: 'center' });

            teksMuat(ctx, `TAYANG ${o.tanggal.toUpperCase()}`, W / 2, 1810, 860, { ukuran: 50, warna: WARNA.oranye, rata: 'center' });
            teksMuat(ctx, [o.lokasi, o.akun].filter(Boolean).join(' · '), W / 2, 1860, 860, { ukuran: 30, berat: 800, font: ISI, warna: WARNA.krem, rata: 'center' });
            // Label rating "SU" (semua umur) seperti poster bioskop.
            kotak(ctx, 960, 1768, 74, 60, 10);
            ctx.lineWidth = 4;
            ctx.strokeStyle = WARNA.krem;
            ctx.stroke();
            teksMuat(ctx, 'SU', 997, 1812, 60, { ukuran: 36, berat: 900, font: ISI, warna: WARNA.krem, rata: 'center' });
        },
    },
};
