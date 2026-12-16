import { Cctv, Lock, ShowerHead, Shirt, SquareParking, Toilet, Utensils, Wifi, type LucideIcon } from 'lucide-react';
import type { KunciSosialMedia } from '../../lib/types';

type PropsSvg = { className?: string; size?: number };

/** Football icon, also used as the ball in the Cara booking journey. */
export function IkonBola({ size = 24, className }: PropsSvg) {
    return (
        <svg viewBox="0 0 24 24" width={size} height={size} fill="none" stroke="currentColor" strokeWidth={1.6} strokeLinecap="round" strokeLinejoin="round" className={className} aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="m12 8 3.5 2.5-1.3 4.1H9.8l-1.3-4.1Z" fill="currentColor" />
            <path d="M12 2v6M3 9.5l5.5 1M21 9.5l-5.5 1M6 19l3.8-4.4M18 19l-3.8-4.4" />
        </svg>
    );
}

function IkonMusala({ size = 24, className }: PropsSvg) {
    return (
        <svg viewBox="0 0 24 24" width={size} height={size} fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" className={className} aria-hidden="true">
            <path d="M3 21h18" />
            <path d="M5 21v-7a7 7 0 0 1 14 0v7" />
            <path d="M12 7V3.5" />
            <path d="M10 21v-3a2 2 0 0 1 4 0v3" />
            <path d="M2.5 21V9.5L3.75 7 5 9.5" />
            <path d="M19 9.5 20.25 7l1.25 2.5V21" />
        </svg>
    );
}

function IkonTribun({ size = 24, className }: PropsSvg) {
    return (
        <svg viewBox="0 0 24 24" width={size} height={size} fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" className={className} aria-hidden="true">
            <path d="M3 20h18M3 15h18M3 10h18" />
            <path d="M6 20v-5M12 15v-5M18 10V5" />
        </svg>
    );
}

function IkonRaket({ size = 24, className }: PropsSvg) {
    return (
        <svg viewBox="0 0 24 24" width={size} height={size} fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" className={className} aria-hidden="true">
            <ellipse cx="15" cy="9" rx="6" ry="6.5" transform="rotate(45 15 9)" />
            <path d="M10.5 13.5 3 21" />
            <path d="M12 6l6 6M10.8 8.8l4.4 4.4M14.6 4.8l4.6 4.6" opacity=".6" />
        </svg>
    );
}

const FASILITAS: Record<string, LucideIcon | ((props: PropsSvg) => React.JSX.Element)> = {
    parkir: SquareParking,
    ruang_ganti: Shirt,
    toilet: Toilet,
    kamar_mandi: ShowerHead,
    kantin: Utensils,
    musala: IkonMusala,
    wifi: Wifi,
    sewa_bola: IkonBola,
    sewa_raket: IkonRaket,
    tribun: IkonTribun,
    loker: Lock,
    cctv: Cctv,
};

export function IkonFasilitas({ kunci }: { kunci: string }) {
    const Ikon = FASILITAS[kunci] ?? SquareParking;

    return <Ikon size={26} aria-hidden="true" />;
}

const PATH_SOSMED: Record<KunciSosialMedia, React.JSX.Element> = {
    instagram: (
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <rect x="2" y="2" width="20" height="20" rx="5" />
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
            <path d="M17.5 6.5h.01" />
        </svg>
    ),
    facebook: (
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
        </svg>
    ),
    tiktok: (
        <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor" aria-hidden="true">
            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
        </svg>
    ),
    x: (
        <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor" aria-hidden="true">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
        </svg>
    ),
    youtube: (
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17" />
            <path d="m10 15 5-3-5-3z" />
        </svg>
    ),
};

export const WARNA_SOSMED: Record<KunciSosialMedia, string> = {
    instagram: '#E4405F',
    facebook: '#1877F2',
    tiktok: '#000000',
    x: '#FFFFFF',
    youtube: '#FF0000',
};

export const LABEL_SOSMED: Record<KunciSosialMedia, string> = {
    instagram: 'Instagram',
    facebook: 'Facebook',
    tiktok: 'TikTok',
    x: 'X (Twitter)',
    youtube: 'YouTube',
};

export const ikonSosmed = (kunci: KunciSosialMedia) => PATH_SOSMED[kunci];

/**
 * Line drawing of the court, shown when the court has no photo. The
 * drawing follows the sport: a pitch for football types, a court with a
 * net for racket sports, a plain court for anything else.
 */
export function GambarLapangan({ jenis }: { jenis: string }) {
    const j = jenis.toLowerCase();
    const garis = { fill: 'none', stroke: '#eef6ee', strokeWidth: 4 };

    if (/badminton|tenis|tennis|padel|voli|volley|pickleball/.test(j)) {
        return (
            <svg viewBox="0 0 800 550" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <rect width="800" height="550" fill="#2a5fdb" />
                <rect x="150" y="30" width="500" height="490" {...garis} />
                <line x1="150" y1="275" x2="650" y2="275" {...garis} strokeWidth={5} />
                <line x1="150" y1="150" x2="650" y2="150" {...garis} strokeWidth={3} />
                <line x1="150" y1="400" x2="650" y2="400" {...garis} strokeWidth={3} />
                <line x1="400" y1="30" x2="400" y2="150" {...garis} strokeWidth={3} />
                <line x1="400" y1="400" x2="400" y2="520" {...garis} strokeWidth={3} />
                <line x1="195" y1="30" x2="195" y2="520" {...garis} strokeWidth={3} />
                <line x1="605" y1="30" x2="605" y2="520" {...garis} strokeWidth={3} />
            </svg>
        );
    }

    if (/basket/.test(j)) {
        return (
            <svg viewBox="0 0 800 550" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <rect width="800" height="550" fill="#b5652b" />
                <rect x="40" y="40" width="720" height="470" {...garis} />
                <line x1="400" y1="40" x2="400" y2="510" {...garis} />
                <circle cx="400" cy="275" r="60" {...garis} />
                <rect x="40" y="200" width="150" height="150" {...garis} />
                <rect x="610" y="200" width="150" height="150" {...garis} />
                <path d="M40 90a220 220 0 0 1 0 370M760 90a220 220 0 0 0 0 370" {...garis} />
            </svg>
        );
    }

    return (
        <svg viewBox="0 0 800 550" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="800" height="550" fill="#1f7a3a" />
            <rect x="40" y="40" width="720" height="470" {...garis} />
            <line x1="400" y1="40" x2="400" y2="510" {...garis} />
            <circle cx="400" cy="275" r="62" {...garis} />
            <rect x="40" y="170" width="110" height="210" {...garis} />
            <rect x="650" y="170" width="110" height="210" {...garis} />
        </svg>
    );
}
