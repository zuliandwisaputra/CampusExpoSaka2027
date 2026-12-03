// Admin → Pesan anonim → "Gambar Story": membuat gambar 1080 × 1920 berisi pesan anonim (gaya NGL)
// supaya panitia bisa menjawabnya di Instagram Story. Ruang kosong di bawah kartu untuk teks jawaban di Instagram.
// Dimuat hanya saat tombolnya diketuk.

import { W, H, WARNA, JUDUL, ISI, kanvas, bentukPop, kotak, pil, stiker, bunga, konfeti, sinar, titikTitik, teksMuat, teksBungkus, gambarLogo } from './fotobooth/gambar.js';

function muatGambar(src) {
    return new Promise((resolve) => {
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = () => resolve(null);
        img.src = src;
    });
}

export async function buatGambarPesan(isi, { logo: logoUrl, akun = '', tautan = '', id = '1' } = {}) {
    await Promise.all([
        document.fonts?.load(`700 64px ${JUDUL}`),
        document.fonts?.load(`800 32px ${ISI}`),
    ]).catch(() => {});
    const logo = logoUrl ? await muatGambar(logoUrl) : null;

    const c = kanvas(W, H);
    const ctx = c.getContext('2d');

    // Latar magenta bersinar dengan konfeti.
    ctx.fillStyle = WARNA.magenta;
    ctx.fillRect(0, 0, W, H);
    sinar(ctx, W / 2, 760, 'rgba(255, 255, 255, 0.07)', 22, 100);
    titikTitik(ctx, 'rgba(255, 255, 255, 0.09)');
    // Konfeti hanya di atas dan paling bawah: ruang di bawah kartu dan teks ajakan dibiarkan bersih.
    const warnaKonfeti = [WARNA.oranye, WARNA.rose, WARNA.krem, WARNA.zaitunMuda];
    konfeti(ctx, Number(id) || 1, 30, { x: 0, y: 0, w: W, h: 250 }, warnaKonfeti);
    konfeti(ctx, (Number(id) || 1) + 7, 12, { x: 0, y: 1790, w: W, h: 110 }, warnaKonfeti);

    pil(ctx, 'PESAN ANONIM', W / 2, 300, { warna: WARNA.oranye, ukuran: 40, sudut: -3, rata: 'center' });

    // Kartu pesan.
    const x = 90;
    const y = 390;
    const w = 900;
    const h = 780;
    bentukPop(ctx, () => kotak(ctx, x, y, w, h, 48), { isi: WARNA.putih, geser: 18, tebal: 9 });
    ctx.save();
    kotak(ctx, x, y, w, h, 48);
    ctx.clip();
    ctx.fillStyle = WARNA.roseMuda;
    ctx.fillRect(x, y, w, 190);
    ctx.restore();
    ctx.beginPath();
    ctx.moveTo(x, y + 190);
    ctx.lineTo(x + w, y + 190);
    ctx.lineWidth = 7;
    ctx.strokeStyle = WARNA.tinta;
    ctx.stroke();

    const lebarLogo = gambarLogo(ctx, logo, x + 36, y + 30, 130);
    const xt = x + 36 + (lebarLogo || 0) + (lebarLogo ? 28 : 0);
    if (akun) teksMuat(ctx, akun, xt, y + 82, x + w - 40 - xt, { ukuran: 32, berat: 800, font: ISI, warna: WARNA.magentaTua });
    teksMuat(ctx, 'kirimi kami pesan anonim!', xt, y + (akun ? 145 : 115), x + w - 40 - xt, { ukuran: 54 });

    teksBungkus(ctx, isi, W / 2, y + 190 + (h - 190) / 2, w - 120, {
        ukuran: 68, minimal: 34, maksBaris: 7, jarak: 1.22, rata: 'center', tengah: true,
    });

    stiker(ctx, 'bintang', x + 10, y + 4, 96, WARNA.oranye, -14);
    stiker(ctx, 'kilau', x + w - 6, y + 300, 74, WARNA.oranye);
    bunga(ctx, x + 30, y + h + 6, 120, WARNA.rose);

    // Ajakan di bawah (ruang di antara kartu dan ajakan dipakai untuk jawaban di Instagram).
    teksMuat(ctx, 'Kirim pesan anonimmu di', W / 2, 1640, 960, { ukuran: 36, berat: 800, font: ISI, warna: WARNA.krem, rata: 'center' });
    if (tautan) teksMuat(ctx, tautan, W / 2, 1712, 960, { ukuran: 54, minimal: 30, warna: WARNA.putih, rata: 'center', bayangan: 5 });

    return new Promise((resolve) => c.toBlob(resolve, 'image/jpeg', 0.92));
}

// Bagikan langsung (HP) atau unduh (laptop).
export async function simpanGambarPesan(isi, data = {}) {
    const blob = await buatGambarPesan(isi, data);
    if (!blob) throw new Error('gagal');
    const nama = `pesan-anonim-${data.id || 'campus-expo'}.jpg`;
    const file = new File([blob], nama, { type: 'image/jpeg' });
    if (navigator.canShare?.({ files: [file] })) {
        try {
            await navigator.share({ files: [file] });
            return;
        } catch (e) {
            if (e?.name === 'AbortError') return;
        }
    }
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = nama;
    document.body.append(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 4000);
}
