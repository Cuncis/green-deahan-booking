import type { CSSProperties } from 'react';

const HEKS = /^#([0-9a-f]{6})$/i;

/**
 * The tenant's brand colour (Pengaturan > Warna utama) as CSS variables.
 * Text on it is white or dark depending on how light the colour is, so a
 * tenant picking a light yellow still gets readable buttons.
 */
export function variabelAksen(warna: string): CSSProperties {
    const cocok = HEKS.exec(warna);
    const heks = cocok ? cocok[1] : '3A6B4A';
    const [r, g, b] = [0, 2, 4].map((i) => parseInt(heks.slice(i, i + 2), 16) / 255);
    const linear = (c: number) => (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4);
    const luminans = 0.2126 * linear(r) + 0.7152 * linear(g) + 0.0722 * linear(b);

    return {
        '--aksen': `#${heks}`,
        '--aksen-teks': luminans > 0.45 ? '#2C1F14' : '#FFFFFF',
        '--aksen-pucat': `#${heks}1A`,
    } as CSSProperties;
}

/** 1250000 -> "Rp1.250.000" */
export const rupiah = (nilai: number): string => `Rp${Math.round(nilai).toLocaleString('id-ID')}`;

export const hanyaAngka = (teks: string): string => teks.replace(/\D/g, '');

const LATAR_GELAP = [0x12, 0x12, 0x12];

function luminansRgb([r, g, b]: number[]): number {
    const linear = (c: number) => {
        const s = c / 255;
        return s <= 0.03928 ? s / 12.92 : ((s + 0.055) / 1.055) ** 2.4;
    };
    return 0.2126 * linear(r) + 0.7152 * linear(g) + 0.0722 * linear(b);
}

const kontras = (a: number[], b: number[]) => {
    const [terang, gelap] = [luminansRgb(a), luminansRgb(b)].sort((x, y) => y - x);
    return (terang + 0.05) / (gelap + 0.05);
};

const campurPutih = (rgb: number[], porsi: number) => rgb.map((c) => Math.round(c + (255 - c) * porsi));
const keHeks = (rgb: number[]) => `#${rgb.map((c) => c.toString(16).padStart(2, '0')).join('')}`;

/**
 * Tenant brand colour adapted for the dark public booking page. A dark
 * brand colour (the default #3A6B4A, for example) is lightened until it
 * reaches 4.5:1 against the page background, so buttons, links and
 * highlights stay readable for every tenant.
 */
export function variabelAksenGelap(warna: string): CSSProperties {
    const cocok = HEKS.exec(warna);
    const heks = cocok ? cocok[1] : '3A6B4A';
    let rgb = [0, 2, 4].map((i) => parseInt(heks.slice(i, i + 2), 16));

    for (let langkah = 0; langkah < 20 && kontras(rgb, LATAR_GELAP) < 4.5; langkah++) {
        rgb = campurPutih(rgb, 0.1);
    }

    const terang = campurPutih(rgb, 0.18);

    return {
        '--aksen': keHeks(rgb),
        '--aksen-terang': keHeks(terang),
        '--aksen-rgb': rgb.join(' '),
        '--aksen-teks': luminansRgb(rgb) > 0.3 ? '#121212' : '#FFFFFF',
    } as CSSProperties;
}
