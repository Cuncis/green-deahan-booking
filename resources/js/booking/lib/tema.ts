import type { CSSProperties } from 'react';
import { variabelAksenGelap } from './aksen';

/**
 * Color themes of the public booking page (Pengaturan > Tema warna). A theme
 * is four colors, stored as "71C9CE-A6E3E9-CBF1F5-E3FDFD" (config/tema_warna.php).
 * The page needs more than four, so the rest (cards, lines, text) is mixed
 * from them here, and shifted where needed to keep text at 4.5:1 or better.
 */

type Rgb = [number, number, number];

const HITAM: Rgb = [0, 0, 0];
const PUTIH: Rgb = [255, 255, 255];
const TINTA: Rgb = [0x12, 0x12, 0x12];
const KUNCI = /^[0-9A-F]{6}(-[0-9A-F]{6}){3}$/i;

const keRgb = (heks: string): Rgb => {
    const nilai = heks.replace('#', '');
    return [0, 2, 4].map((i) => parseInt(nilai.slice(i, i + 2), 16)) as Rgb;
};
const keHeks = (rgb: Rgb) => `#${rgb.map((c) => c.toString(16).padStart(2, '0')).join('')}`;
const campur = (dari: Rgb, ke: Rgb, porsi: number) => dari.map((c, i) => Math.round(c + (ke[i] - c) * porsi)) as Rgb;
const kroma = (rgb: Rgb) => Math.max(...rgb) - Math.min(...rgb);

function luminans(rgb: Rgb): number {
    const [r, g, b] = rgb.map((c) => {
        const s = c / 255;
        return s <= 0.03928 ? s / 12.92 : ((s + 0.055) / 1.055) ** 2.4;
    });
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

export function kontras(a: Rgb, b: Rgb): number {
    const [terang, gelap] = [luminans(a), luminans(b)].sort((x, y) => y - x);
    return (terang + 0.05) / (gelap + 0.05);
}

/** Move a color toward another in small steps until it is good enough. */
function geser(rgb: Rgb, ke: Rgb, cukup: (calon: Rgb) => boolean): Rgb {
    let hasil = rgb;
    for (let porsi = 0; porsi <= 1; porsi += 0.04) {
        hasil = campur(rgb, ke, porsi);
        if (cukup(hasil)) {
            break;
        }
    }
    return hasil;
}

const teksDiAtas = (latar: Rgb): Rgb => (kontras(PUTIH, latar) >= kontras(TINTA, latar) ? PUTIH : TINTA);

export interface TemaHalaman {
    gelap: boolean;
    latar: string;
    teks: string;
    aksen: string;
    aksenTeks: string;
    variabel: CSSProperties;
}

/** All colors of a theme, or null for the standard dark look. */
export function temaHalaman(kunci: string | null): TemaHalaman | null {
    if (!kunci || !KUNCI.test(kunci)) {
        return null;
    }

    const warna = kunci
        .split('-')
        .map(keRgb)
        .sort((a, b) => luminans(a) - luminans(b));
    // Two dark colors make a dark page. Otherwise the lightest color is the page.
    const gelap = luminans(warna[0]) < 0.09 && luminans(warna[1]) < 0.3;

    const latar = gelap ? geser(warna[0], HITAM, (c) => luminans(c) < 0.045) : geser(warna[3], PUTIH, (c) => luminans(c) > 0.75);
    const teks = gelap ? PUTIH : geser(warna[0], HITAM, (c) => kontras(c, latar) >= 11);
    const pill = campur(latar, teks, gelap ? 0.1 : 0.08);
    const pill2 = campur(latar, teks, 0.16);
    const surface = campur(latar, PUTIH, gelap ? 0.05 : 0.55);

    // The most colorful of the palette becomes the button color.
    const calon = gelap ? warna.slice(1) : warna.slice(0, 3);
    const dasar = calon.reduce((pilihan, c) => (kroma(c) > kroma(pilihan) ? c : pilihan));
    const terlihat = geser(dasar, teks, (c) => kontras(c, latar) >= (gelap ? 3 : 1.7));
    const aksenTeks = teksDiAtas(terlihat);
    const aksen = geser(terlihat, aksenTeks === PUTIH ? HITAM : PUTIH, (c) => kontras(c, aksenTeks) >= 4.5);
    const aksenHover = campur(aksen, aksenTeks === PUTIH ? HITAM : PUTIH, 0.16);
    const aksenTulis = geser(dasar, teks, (c) => kontras(c, pill2) >= 4.5);

    const pasir = geser(gelap ? warna[3] : warna[2], PUTIH, (c) => luminans(c) > 0.6);
    const pita = geser(warna[2], teksDiAtas(warna[2]) === PUTIH ? HITAM : PUTIH, (c) => kontras(c, teksDiAtas(warna[2])) >= 4.5);
    const kartuGelap = gelap ? campur(latar, HITAM, 0.35) : geser(warna[0], HITAM, (c) => luminans(c) < 0.03);
    const kartuWa = geser(gelap ? warna[1] : warna[0], HITAM, (c) => kontras(c, PUTIH) >= 6);

    return {
        gelap,
        latar: keHeks(latar),
        teks: keHeks(teks),
        aksen: keHeks(aksen),
        aksenTeks: keHeks(aksenTeks),
        variabel: {
            '--bg': keHeks(latar),
            '--bg-rgb': latar.join(' '),
            '--surface': keHeks(surface),
            '--pop': keHeks(surface),
            '--pill': keHeks(pill),
            '--pill-2': keHeks(pill2),
            '--line': keHeks(campur(latar, teks, 0.18)),
            '--teks': keHeks(teks),
            '--text-2': keHeks(campur(latar, teks, 0.86)),
            '--text-3': keHeks(geser(campur(latar, teks, 0.66), teks, (c) => kontras(c, pill) >= 4.5)),
            '--redup': keHeks(campur(latar, teks, 0.5)),
            '--balik': keHeks(gelap ? campur(latar, HITAM, 0.5) : teks),
            '--balik-teks': keHeks(gelap ? PUTIH : latar),
            '--aksen': keHeks(aksen),
            '--aksen-terang': keHeks(aksenHover),
            '--aksen-rgb': aksen.join(' '),
            '--aksen-teks': keHeks(aksenTeks),
            '--aksen-tulis': keHeks(aksenTulis),
            '--pasir': keHeks(pasir),
            '--kartu': keHeks(campur(pasir, PUTIH, 0.8)),
            '--kartu-2': keHeks(campur(pasir, PUTIH, 0.55)),
            '--terang': keHeks(campur(pasir, PUTIH, 0.7)),
            '--pita': keHeks(pita),
            '--pita-teks': keHeks(teksDiAtas(warna[2])),
            '--kartu-gelap': keHeks(kartuGelap),
            '--kartu-wa': keHeks(kartuWa),
            '--bayang': gelap ? 'rgba(0,0,0,.5)' : 'rgba(0,0,0,.16)',
            ...(gelap ? { '--galat': '#ffa8a8' } : { '--galat': '#a3201a', '--peringatan': '#8a3a0c' }),
        } as Record<string, string> as CSSProperties,
    };
}

export interface WarnaTenant {
    /** Theme key, null for the standard dark look. */
    tema: string | null;
    /** Accent of the standard look only. */
    warnaUtama: string;
    /** Logo tile only, null to follow the theme. */
    warnaLogo: string | null;
}

export const gayaHalaman = ({ tema, warnaUtama }: WarnaTenant): CSSProperties => temaHalaman(tema)?.variabel ?? variabelAksenGelap(warnaUtama);

/** Colors of the logo tile, the same on the booking page and in the dashboard. */
export function gayaLogo({ tema, warnaUtama, warnaLogo }: WarnaTenant): CSSProperties {
    const halaman = temaHalaman(tema);

    if (halaman && !warnaLogo) {
        return { '--aksen': halaman.aksen, '--aksen-teks': halaman.aksenTeks } as CSSProperties;
    }
    if (halaman && !halaman.gelap && warnaLogo) {
        return { '--aksen': warnaLogo, '--aksen-teks': keHeks(teksDiAtas(keRgb(warnaLogo))) } as CSSProperties;
    }
    // On a dark page a dark logo color is lightened, or the tile would disappear.
    return variabelAksenGelap(warnaLogo ?? warnaUtama);
}
