// Alat gambar fotobooth: warna, huruf, stiker, bentuk, dan teks di kanvas 1080 × 1920.
// Dipakai bingkai.js (desain tiap bingkai) dan fotobooth.js (logika kamera/galeri/simpan).

export const W = 1080;
export const H = 1920;

export const WARNA = {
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

export const JUDUL = '"Fredoka Variable", "Fredoka", ui-rounded, system-ui, sans-serif';
export const ISI = '"Nunito Variable", "Nunito", system-ui, sans-serif';

const rad = (derajat) => (derajat * Math.PI) / 180;

// Bentuk hiasan sama dengan komponen <x-hias> di situs (kotak 24 × 24).
const BENTUK = {
    bintang: new Path2D('M12 2.4l2.95 6.02 6.63.93-4.81 4.65 1.15 6.6L12 17.5l-5.92 3.1 1.15-6.6L2.42 9.35l6.63-.93z'),
    kilau: new Path2D('M12 1.5c.7 5.6 3.3 8.6 9.5 10.5-6.2 1.9-8.8 4.9-9.5 10.5-.7-5.6-3.3-8.6-9.5-10.5C8.7 10.1 11.3 7.1 12 1.5z'),
    daun: new Path2D('M3.5 20.5C3.5 10.6 9.6 3.5 20.5 3.5c0 10.9-7.1 17-17 17z'),
    urat: new Path2D('M3.5 20.5L14.5 9.5'),
};

// Stiker bintang bergerigi (sama dengan stiker "Ketua acara" di kartu panitia), kotak 100 × 100.
const LEDAKAN = new Path2D('M50 2l7.8 15.6L74 9.6l.5 17.4 17.4.5-8 16.2L99.5 50l-15.6 7.8 8 16.2-17.4.5-.5 17.4-16.2-8L50 98l-7.8-15.6L26 90.4l-.5-17.4-17.4-.5 8-16.2L.5 50l15.6-7.8-8-16.2 17.4-.5.5-17.4 16.2 8z');

export function kanvas(w, h) {
    const c = document.createElement('canvas');
    c.width = w;
    c.height = h;
    return c;
}

// Angka acak yang selalu sama untuk benih yang sama, supaya konfeti di pratinjau dan hasil simpanan identik.
export function acak(benih) {
    let a = benih >>> 0;
    return () => {
        a = (a + 0x6d2b79f5) | 0;
        let t = Math.imul(a ^ (a >>> 15), 1 | a);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

export function stiker(ctx, jenis, x, y, ukuran, warna, sudut = 0) {
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate(rad(sudut));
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

export function bunga(ctx, x, y, ukuran, warna) {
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

// Stiker bintang bergerigi berisi tulisan (mis. "COVER STAR!").
export function ledakan(ctx, x, y, ukuran, warna, sudut = 0, baris = [], ukuranTeks = ukuran * 0.17) {
    const k = ukuran / 100;
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate(rad(sudut));
    [[ukuran * 0.05, WARNA.tinta, 0], [0, warna, 6]].forEach(([geser, isi, garis]) => {
        ctx.save();
        ctx.translate(geser, geser);
        ctx.scale(k, k);
        ctx.translate(-50, -50);
        ctx.fillStyle = isi;
        ctx.fill(LEDAKAN);
        if (garis) {
            ctx.lineJoin = 'round';
            ctx.lineWidth = garis / k;
            ctx.strokeStyle = WARNA.tinta;
            ctx.stroke(LEDAKAN);
        }
        ctx.restore();
    });
    ctx.fillStyle = WARNA.tinta;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.font = `700 ${ukuranTeks}px ${JUDUL}`;
    baris.forEach((teks, i) => ctx.fillText(teks, 0, (i - (baris.length - 1) / 2) * ukuranTeks * 1.02, ukuran * 0.66));
    ctx.restore();
}

// Topi toga (mortarboard) dengan rumbai oranye; ukuran = lebar papan atas.
export function toga(ctx, x, y, ukuran, sudut = 0) {
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate(rad(sudut));
    ctx.scale(ukuran / 200, ukuran / 200);
    ctx.lineJoin = 'round';
    ctx.lineCap = 'round';
    ctx.strokeStyle = WARNA.tinta;
    ctx.lineWidth = 7;

    ctx.beginPath();
    ctx.moveTo(-62, 8);
    ctx.lineTo(-62, 62);
    ctx.quadraticCurveTo(0, 92, 62, 62);
    ctx.lineTo(62, 8);
    ctx.closePath();
    ctx.fillStyle = '#2B3116';
    ctx.fill();
    ctx.stroke();

    const papan = () => {
        ctx.beginPath();
        ctx.moveTo(0, -48);
        ctx.lineTo(104, 0);
        ctx.lineTo(0, 48);
        ctx.lineTo(-104, 0);
        ctx.closePath();
    };
    ctx.save();
    ctx.translate(8, 8);
    papan();
    ctx.fillStyle = WARNA.tinta;
    ctx.fill();
    ctx.restore();
    papan();
    ctx.fillStyle = '#3A4220';
    ctx.fill();
    ctx.stroke();

    ctx.beginPath();
    ctx.moveTo(0, 0);
    ctx.lineTo(82, 8);
    ctx.lineTo(82, 70);
    ctx.lineWidth = 7;
    ctx.strokeStyle = WARNA.oranye;
    ctx.stroke();
    kotak(ctx, 70, 64, 24, 46, 8);
    ctx.fillStyle = WARNA.oranye;
    ctx.fill();
    ctx.lineWidth = 5;
    ctx.strokeStyle = WARNA.tinta;
    ctx.stroke();
    ctx.beginPath();
    ctx.arc(0, 0, 10, 0, Math.PI * 2);
    ctx.fillStyle = WARNA.oranye;
    ctx.fill();
    ctx.stroke();
    ctx.restore();
}

// Karangan daun (laurel) ala poster film festival, berisi tulisan kecil di tengah.
export function laurel(ctx, x, y, r, warna, baris = []) {
    ctx.save();
    ctx.translate(x, y);
    // Lingkaran gelap transparan supaya tetap terbaca di foto yang terang.
    ctx.beginPath();
    ctx.arc(0, 0, r * 1.22, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(31, 36, 16, 0.55)';
    ctx.fill();
    ctx.strokeStyle = warna;
    ctx.lineWidth = r * 0.05;
    ctx.lineCap = 'round';
    [-1, 1].forEach((sisi) => {
        ctx.beginPath();
        ctx.arc(0, 0, r * 0.94, Math.PI / 2 + sisi * 0.25, Math.PI / 2 + sisi * 2.3, sisi < 0);
        ctx.stroke();
    });
    ctx.fillStyle = warna;
    [-1, 1].forEach((sisi) => {
        for (let i = 0; i < 7; i += 1) {
            const sudut = Math.PI / 2 + sisi * (0.42 + i * 0.3);
            const panjang = r * (0.5 - i * 0.022);
            ctx.save();
            ctx.translate(Math.cos(sudut) * r, Math.sin(sudut) * r);
            ctx.rotate(sudut + (sisi * Math.PI) / 2 + sisi * 0.5);
            ctx.beginPath();
            ctx.ellipse(0, -panjang * 0.32, panjang * 0.2, panjang * 0.46, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }
    });
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    const u = r * 0.24;
    baris.forEach((teks, i) => {
        ctx.font = `${i === 1 ? 900 : 800} ${i === 1 ? u * 1.15 : u * 0.8}px ${ISI}`;
        ctx.fillText(teks, 0, (i - (baris.length - 1) / 2) * u * 1.1, r * 1.3);
    });
    ctx.restore();
}

// Konfeti kecil berwarna (persegi, lingkaran, dan garis lengkung) di area tertentu.
export function konfeti(ctx, benih, jumlah, { x = 0, y = 0, w = W, h = H }, warna) {
    const r = acak(benih);
    ctx.save();
    ctx.lineCap = 'round';
    for (let i = 0; i < jumlah; i += 1) {
        const px = x + r() * w;
        const py = y + r() * h;
        const c = warna[Math.floor(r() * warna.length)];
        const jenis = r();
        ctx.save();
        ctx.translate(px, py);
        ctx.rotate(r() * Math.PI * 2);
        if (jenis < 0.45) {
            ctx.fillStyle = c;
            ctx.fillRect(-14, -7, 28, 14);
        } else if (jenis < 0.75) {
            ctx.fillStyle = c;
            ctx.beginPath();
            ctx.arc(0, 0, 9, 0, Math.PI * 2);
            ctx.fill();
        } else {
            ctx.strokeStyle = c;
            ctx.lineWidth = 7;
            ctx.beginPath();
            ctx.moveTo(-22, 0);
            ctx.quadraticCurveTo(-11, -14, 0, 0);
            ctx.quadraticCurveTo(11, 14, 22, 0);
            ctx.stroke();
        }
        ctx.restore();
    }
    ctx.restore();
}

// Persegi panjang bersudut bulat (ctx.roundRect belum ada di semua HP).
export function kotak(ctx, x, y, w, h, r) {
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
export function gerbang(ctx, x, y, w, h, r) {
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

export function jalur(ctx, slot) {
    if (slot.bentuk === 'gerbang') {
        gerbang(ctx, slot.x, slot.y, slot.w, slot.h, slot.r);
    } else if (slot.bentuk === 'lingkaran') {
        ctx.beginPath();
        ctx.ellipse(slot.x + slot.w / 2, slot.y + slot.h / 2, slot.w / 2, slot.h / 2, 0, 0, Math.PI * 2);
    } else {
        kotak(ctx, slot.x, slot.y, slot.w, slot.h, slot.r ?? 0);
    }
}

export function putarSlot(ctx, s) {
    if (!s.sudut) return;
    const cx = s.x + s.w / 2;
    const cy = s.y + s.h / 2;
    ctx.translate(cx, cy);
    ctx.rotate(rad(s.sudut));
    ctx.translate(-cx, -cy);
}

// Bentuk diberi bayangan keras (geser ke kanan bawah), isi, dan garis tepi.
export function bentukPop(ctx, gambarJalur, { isi, geser = 14, tebal = 8 }) {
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

// Selotip semi-transparan untuk menempel foto.
export function selotip(ctx, x, y, w, sudut, warna) {
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate(rad(sudut));
    ctx.fillStyle = warna;
    ctx.fillRect(-w / 2, -w * 0.14, w, w * 0.28);
    ctx.restore();
}

// Label pil (latar warna, garis tinta, tulisan tebal).
export function pil(ctx, teks, x, y, { warna = WARNA.oranye, warnaTeks = WARNA.tinta, ukuran = 34, sudut = 0, rata = 'left', font = ISI, berat = 900 } = {}) {
    ctx.save();
    ctx.font = `${berat} ${ukuran}px ${font}`;
    const lebar = ctx.measureText(teks).width + ukuran * 1.3;
    const tinggi = ukuran * 1.6;
    const kiri = rata === 'center' ? -lebar / 2 : 0;
    ctx.translate(x, y);
    ctx.rotate(rad(sudut));
    bentukPop(ctx, () => kotak(ctx, kiri, -tinggi / 2, lebar, tinggi, tinggi / 2), { isi: warna, geser: Math.max(4, ukuran * 0.16), tebal: Math.max(4, ukuran * 0.16) });
    ctx.fillStyle = warnaTeks;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(teks, kiri + lebar / 2, ukuran * 0.06);
    ctx.restore();
    return lebar;
}

// Kotak centang untuk daftar ceklis.
export function centang(ctx, x, y, ukuran, tercentang) {
    ctx.save();
    bentukPop(ctx, () => kotak(ctx, x, y, ukuran, ukuran, ukuran * 0.22), { isi: tercentang ? WARNA.oranye : WARNA.putih, geser: 4, tebal: 5 });
    if (tercentang) {
        ctx.beginPath();
        ctx.moveTo(x + ukuran * 0.22, y + ukuran * 0.52);
        ctx.lineTo(x + ukuran * 0.42, y + ukuran * 0.72);
        ctx.lineTo(x + ukuran * 0.8, y + ukuran * 0.28);
        ctx.lineWidth = ukuran * 0.13;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = WARNA.tinta;
        ctx.stroke();
    }
    ctx.restore();
}

export function garisKosong(ctx, x1, x2, y, warna = WARNA.zaitunBrand) {
    ctx.save();
    ctx.setLineDash([4, 14]);
    ctx.lineCap = 'round';
    ctx.lineWidth = 6;
    ctx.strokeStyle = warna;
    ctx.beginPath();
    ctx.moveTo(x1, y);
    ctx.lineTo(x2, y);
    ctx.stroke();
    ctx.restore();
}

export function ukuranSumber(src) {
    return {
        w: src.videoWidth || src.naturalWidth || src.width,
        h: src.videoHeight || src.naturalHeight || src.height,
    };
}

// Foto memenuhi area (seperti object-fit: cover). Cermin untuk kamera depan.
export function gambarCover(ctx, src, x, y, w, h, cermin = false) {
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

// Tulisan dengan bayangan keras dan/atau garis tepi tinta (supaya tetap terbaca di atas foto).
function tulis(ctx, teks, x, y, lebarMaks, warna, bayangan, garis) {
    if (bayangan) {
        ctx.fillStyle = WARNA.tinta;
        ctx.fillText(teks, x + bayangan, y + bayangan, lebarMaks);
    }
    if (garis) {
        ctx.lineJoin = 'round';
        ctx.lineWidth = garis;
        ctx.strokeStyle = WARNA.tinta;
        ctx.strokeText(teks, x, y, lebarMaks);
    }
    ctx.fillStyle = warna;
    ctx.fillText(teks, x, y, lebarMaks);
}

// Teks satu baris yang mengecil otomatis supaya muat.
export function teksMuat(ctx, teks, x, y, lebarMaks, { ukuran, minimal = ukuran * 0.5, berat = 700, font = JUDUL, warna = WARNA.tinta, rata = 'left', bayangan = 0, garis = 0 }) {
    let u = ukuran;
    ctx.font = `${berat} ${u}px ${font}`;
    while (ctx.measureText(teks).width > lebarMaks && u > minimal) {
        u -= 2;
        ctx.font = `${berat} ${u}px ${font}`;
    }
    ctx.textAlign = rata;
    ctx.textBaseline = 'alphabetic';
    tulis(ctx, teks, x, y, lebarMaks, warna, bayangan, garis);
    return u;
}

// Teks beberapa baris yang dipecah per kata dan mengecil kalau terlalu panjang.
// tengah: y adalah titik tengah blok teks; tanpa itu y adalah garis dasar baris pertama.
export function teksBungkus(ctx, teks, x, y, lebar, { ukuran, minimal = ukuran * 0.6, maksBaris = 3, jarak = 1.18, berat = 700, font = JUDUL, warna = WARNA.tinta, rata = 'left', bayangan = 0, garis = 0, tengah = false }) {
    const pecah = (u) => {
        ctx.font = `${berat} ${u}px ${font}`;
        const baris = [];
        let kini = '';
        String(teks).split(/\s+/).filter(Boolean).forEach((kata) => {
            const coba = kini ? `${kini} ${kata}` : kata;
            if (!kini || ctx.measureText(coba).width <= lebar) {
                kini = coba;
            } else {
                baris.push(kini);
                kini = kata;
            }
        });
        if (kini) baris.push(kini);
        return baris;
    };
    let u = ukuran;
    let baris = pecah(u);
    while (baris.length > maksBaris && u > minimal) {
        u -= 2;
        baris = pecah(u);
    }
    if (baris.length > maksBaris) {
        baris = baris.slice(0, maksBaris);
        baris[maksBaris - 1] = `${baris[maksBaris - 1].replace(/[\s.,!?]*$/, '')}…`;
    }
    const tinggiBaris = u * jarak;
    const awal = tengah ? y - ((baris.length - 1) * tinggiBaris) / 2 + u * 0.36 : y;
    ctx.textAlign = rata;
    ctx.textBaseline = 'alphabetic';
    baris.forEach((b, i) => tulis(ctx, b, x, awal + i * tinggiBaris, lebar, warna, bayangan, garis));
    return { ukuran: u, baris: baris.length };
}

export function titikTitik(ctx, warna, jarak = 40, r = 3) {
    ctx.fillStyle = warna;
    for (let y = jarak / 2; y < H; y += jarak) {
        for (let x = (y / jarak) % 2 ? jarak / 2 : jarak; x < W; x += jarak) {
            ctx.beginPath();
            ctx.arc(x, y, r, 0, Math.PI * 2);
            ctx.fill();
        }
    }
}

// Garis-garis miring sebagai latar.
export function garisMiring(ctx, warna, lebar = 56, jarak = 120, sudut = -28) {
    ctx.save();
    ctx.translate(W / 2, H / 2);
    ctx.rotate(rad(sudut));
    ctx.fillStyle = warna;
    for (let x = -H; x < H; x += jarak) ctx.fillRect(x, -H, lebar, H * 2);
    ctx.restore();
}

// Sinar matahari dari satu titik.
export function sinar(ctx, x, y, warna, jumlah = 18, lebar = 110) {
    ctx.save();
    ctx.translate(x, y);
    ctx.fillStyle = warna;
    for (let i = 0; i < jumlah; i += 1) {
        ctx.rotate((Math.PI * 2) / jumlah);
        if (i % 2) continue;
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.lineTo(-lebar, -2200);
        ctx.lineTo(lebar, -2200);
        ctx.closePath();
        ctx.fill();
    }
    ctx.restore();
}

// Isi slot yang belum ada fotonya: latar polos, ikon kamera, dan tulisan "Fotomu di sini".
// slot.ikon (0–1) mengatur tinggi ikon di dalam slot; bawaan di tengah.
export function slotKosong(ctx, slot, [warnaLatar, warnaTeks]) {
    ctx.save();
    putarSlot(ctx, slot);
    jalur(ctx, slot);
    ctx.clip();
    ctx.fillStyle = warnaLatar;
    ctx.fillRect(slot.x, slot.y, slot.w, slot.h);
    const cx = slot.x + slot.w / 2;
    const cy = slot.y + slot.h * (slot.ikon ?? 0.5) + (slot.bentuk === 'gerbang' ? 60 : -20);
    const r = Math.min(slot.w, slot.h, 900) * 0.12;
    ctx.lineWidth = Math.max(5, r * 0.08);
    ctx.strokeStyle = warnaTeks;
    kotak(ctx, cx - r * 1.3, cy - r * 0.9, r * 2.6, r * 1.9, r * 0.24);
    ctx.stroke();
    ctx.beginPath();
    ctx.arc(cx, cy + r * 0.05, r * 0.5, 0, Math.PI * 2);
    ctx.stroke();
    ctx.font = `700 ${Math.round(r * 0.62)}px ${JUDUL}`;
    ctx.fillStyle = warnaTeks;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'alphabetic';
    ctx.fillText(slot.teksKosong ?? 'Fotomu di sini', cx, cy + r * 1.75);
    ctx.restore();
}

export function gambarLogo(ctx, logo, x, y, tinggi) {
    if (!logo?.naturalWidth) return 0;
    const lebar = (tinggi * logo.naturalWidth) / logo.naturalHeight;
    ctx.drawImage(logo, x, y, lebar, tinggi);
    return lebar;
}

export function lebarLogo(logo, tinggi) {
    return logo?.naturalWidth ? (tinggi * logo.naturalWidth) / logo.naturalHeight : 0;
}

// Kaki bingkai: logo di kiri, lalu tiga baris info (judul, tanggal, akun Instagram).
export function kakiInfo(ctx, o, x, y, lebar, { tinggiLogo = 150, warnaJudul = WARNA.magenta, warnaTeks = WARNA.tinta, warnaAkun = WARNA.magentaTua, judul = 'CAMPUS EXPO 2027' } = {}) {
    const l = gambarLogo(ctx, o.logo, x, y, tinggiLogo);
    const xt = x + (l || tinggiLogo * 0.8) + 26;
    const sisa = x + lebar - xt;
    const tengah = y + tinggiLogo / 2;
    const baris = [judul && [judul, 50, 700, JUDUL, warnaJudul], [o.tanggal, 32, 800, ISI, warnaTeks], o.akun && [o.akun, 30, 800, ISI, warnaAkun]].filter(Boolean);
    const tinggi = baris.reduce((t, [, u]) => t + u * 1.2, 0);
    let yb = tengah - tinggi / 2;
    baris.forEach(([teks, u, berat, font, warna]) => {
        yb += u * 1.2;
        teksMuat(ctx, teks, xt, yb - u * 0.22, sisa, { ukuran: u, berat, font, warna });
    });
}
