import type { BookingProps, Fasilitas, KunciSosialMedia, Lapangan, Lokasi, UlasanPublik } from './types';

/**
 * Sample version of the booking page (Lihat contoh in Pengaturan): the
 * tenant's own data, with the empty parts filled in by the examples below.
 */

/** What is typed in the Pengaturan form right now, saved or not. */
export interface IsianContoh {
    nama: string;
    tema: string | null;
    warnaUtama: string;
    warnaLogo: string | null;
    logoUrl: string | null;
    logoSimbol: boolean;
    /** Chosen but not uploaded yet, wins over logoUrl. */
    logoFile: File | null;
    whatsapp: string;
    email: string;
    deskripsi: string;
    sosialMedia: Record<string, string>;
    fasilitas: Fasilitas[];
    syarat: string;
    pembatalan: string;
    lokasi: Pick<Lokasi, 'id' | 'nama' | 'alamat' | 'kota' | 'jamBuka' | 'jamTutup'>[];
}

/** The part of the page that stands out while the rest is blurred. */
export interface SorotanContoh {
    langkah: KunciLangkah;
    /** Branch being edited, for tenants with more than one. */
    lokasiId: number | null;
}

/** Messages between the Pengaturan page and the sample inside its iframe. */
export type PesanContoh = { jenis: 'contoh-siap' } | { jenis: 'contoh-tutup' } | { jenis: 'contoh-isian'; isian: IsianContoh } | { jenis: 'contoh-sorot'; sorotan: SorotanContoh };

interface Langkah {
    label: string;
    /** Elements on the booking page. The page scrolls to `gulir`, or else to all of `selektor`. */
    selektor: string;
    gulir?: string;
    /** Still empty in the form, so the page shows an example. */
    kosong: (isian: IsianContoh, lokasiId: number | null) => boolean;
}

const lokasiIsian = (isian: IsianContoh, lokasiId: number | null) => isian.lokasi.find((item) => item.id === lokasiId) ?? isian.lokasi[0];
const CABANG_AKTIF = '[data-kontak="cabang"][aria-pressed="true"]';

export const LANGKAH = {
    nama: { label: 'Nama bisnis', selektor: '.site-header .logo-teks, .hero-nama', gulir: '.hero-nama', kosong: (isian) => !isian.nama.trim() },
    whatsapp: { label: 'WhatsApp', selektor: '[data-kontak="whatsapp"]', kosong: (isian) => !isian.whatsapp.trim() },
    logo: { label: 'Logo', selektor: '.site-header .logo-teks', gulir: '.hero', kosong: () => false },
    warna: { label: 'Tema warna', selektor: '.gdb', gulir: '.site-header', kosong: () => false },
    email: { label: 'Email', selektor: '[data-kontak="email"]', kosong: (isian) => !isian.email.trim() },
    sosmed: { label: 'Sosial media', selektor: '.sosmed-row', kosong: (isian) => Object.values(isian.sosialMedia).some((url) => !url.trim()) },
    deskripsi: { label: 'Deskripsi', selektor: '.hero-desc', kosong: (isian) => !isian.deskripsi.trim() },
    fasilitas: { label: 'Fasilitas', selektor: '.card-fasilitas', kosong: (isian) => isian.fasilitas.length === 0 },
    syarat: { label: 'Syarat dan ketentuan', selektor: '.info-overlay .bk-modal', kosong: (isian) => !isian.syarat.trim() },
    pembatalan: { label: 'Kebijakan pembatalan', selektor: '.info-overlay .bk-modal', kosong: (isian) => !isian.pembatalan.trim() },
    alamat: {
        label: 'Alamat dan peta',
        selektor: `[data-kontak="alamat"], ${CABANG_AKTIF}, .peta`,
        kosong: (isian, lokasiId) => !lokasiIsian(isian, lokasiId)?.alamat?.trim(),
    },
    jam: { label: 'Jam buka', selektor: `[data-kontak="jam"], ${CABANG_AKTIF}`, kosong: () => false },
} satisfies Record<string, Langkah>;

export type KunciLangkah = keyof typeof LANGKAH;

export const langkahMasihKosong = (langkah: KunciLangkah, isian: IsianContoh, lokasiId: number | null): boolean => (LANGKAH[langkah] as Langkah).kosong(isian, lokasiId);

const SOSMED: Record<KunciSosialMedia, string> = {
    instagram: 'https://instagram.com/namabisnis',
    facebook: 'https://facebook.com/namabisnis',
    tiktok: 'https://tiktok.com/@namabisnis',
    x: 'https://x.com/namabisnis',
    youtube: 'https://youtube.com/@namabisnis',
};

const FASILITAS: Fasilitas[] = [
    { kunci: 'parkir', label: 'Parkir luas' },
    { kunci: 'ruang_ganti', label: 'Ruang ganti' },
    { kunci: 'toilet', label: 'Toilet' },
    { kunci: 'kantin', label: 'Kantin' },
    { kunci: 'musala', label: 'Musala' },
    { kunci: 'wifi', label: 'Wi-Fi' },
    { kunci: 'sewa_bola', label: 'Sewa bola' },
    { kunci: 'loker', label: 'Loker' },
];

const DESKRIPSI = 'Lapangan indoor yang bersih dan terang di tengah kota. Buka setiap hari, parkir luas, cocok untuk main bareng teman atau latihan rutin.';
const EMAIL = 'halo@bisniskamu.com';
const ALAMAT = 'Jl. Merdeka No. 10';
const KOTA = 'Bandung';

const SYARAT = [
    'Datang 15 menit sebelum jam main.',
    'Tunjukkan kode booking ke petugas saat datang.',
    'Pakai sepatu olahraga yang sesuai dengan jenis lapangan.',
    'Dilarang merokok di dalam area lapangan.',
    'Waktu main tidak bertambah kalau kamu datang terlambat.',
].join('\n');

const PEMBATALAN = [
    'Batal lebih dari 24 jam sebelum main, uang kembali 100%.',
    'Batal 12 sampai 24 jam sebelum main, uang kembali 50%.',
    'Batal kurang dari 12 jam sebelum main, uang tidak kembali.',
    'Pindah jadwal bisa satu kali, paling lambat 24 jam sebelum main.',
].join('\n');

const ULASAN: UlasanPublik[] = [
    { id: -1, rating: 5, komentar: 'Lapangannya bersih dan lampunya terang. Booking dari HP cuma sebentar.', nama: 'Budi S.' },
    { id: -2, rating: 5, komentar: 'Jadwalnya jelas, tidak pernah bentrok sama tim lain.', nama: 'Rina A.' },
    { id: -3, rating: 4, komentar: 'Parkir luas dan petugasnya ramah. Pasti main di sini lagi.', nama: 'Dimas P.' },
    { id: -4, rating: 5, komentar: 'Bayarnya gampang, kode booking langsung masuk ke WhatsApp.', nama: 'Sari W.' },
];

const FOTO = {
    futsal: '/sample-assets/002/futsal-a.jpg',
    badminton: '/sample-assets/002/badminton.jpg',
    sepakBola: '/sample-assets/002/mini-soccer.jpg',
};

/** Only sports with a matching photo; the others keep the drawn court. */
function fotoContoh(jenis: string): string | null {
    if (/futsal/i.test(jenis)) {
        return FOTO.futsal;
    }
    if (/badminton|bulu/i.test(jenis)) {
        return FOTO.badminton;
    }

    return /soccer|sepak/i.test(jenis) ? FOTO.sepakBola : null;
}

/** Put the form values over the data from the server. */
function terapkanIsian(dasar: BookingProps, isian: IsianContoh, urlLogoFile: string | null, lokasiId: number | null): BookingProps {
    // The public page only lists branches that have a court. Keep the one being edited, or else the first.
    const punyaLapangan = isian.lokasi.filter((item) => item.id === lokasiId || dasar.lokasi.some((lama) => lama.id === item.id));
    const lokasi = (punyaLapangan.length > 0 ? punyaLapangan : isian.lokasi.slice(0, 1)).map((item) => {
        const lama = dasar.lokasi.find((calon) => calon.id === item.id);

        return { ...item, lat: lama?.lat ?? null, lng: lama?.lng ?? null };
    });

    return {
        ...dasar,
        bisnis: {
            nama: isian.nama.trim() || dasar.bisnis.nama,
            tema: isian.tema,
            warnaUtama: isian.warnaUtama,
            warnaLogo: isian.warnaLogo,
            logoUrl: urlLogoFile ?? isian.logoUrl,
            logoSimbol: !urlLogoFile && isian.logoSimbol,
            whatsapp: isian.whatsapp.replace(/\D/g, '') || null,
            email: isian.email.trim() || null,
            deskripsi: isian.deskripsi.trim() || null,
            sosialMedia: Object.fromEntries(Object.entries(isian.sosialMedia).filter(([, url]) => url.trim() !== '')),
        },
        fasilitas: isian.fasilitas,
        dokumen: { syarat: isian.syarat.trim() || null, pembatalan: isian.pembatalan.trim() || null },
        lokasi,
        cabang: dasar.cabang.map((item) => ({ ...item, nama: isian.lokasi.find((calon) => calon.id === item.id)?.nama || item.nama })),
        lapangan: dasar.lapangan.map((item) => {
            const cabang = isian.lokasi.find((calon) => calon.id === item.cabangId);

            return cabang ? { ...item, jamBuka: cabang.jamBuka || item.jamBuka, jamTutup: cabang.jamTutup || item.jamTutup } : item;
        }),
    };
}

/** Fill every part that is still empty. Features outside the tenant's plan (reviews = null) stay hidden. */
function isiYangKosong(data: BookingProps): BookingProps {
    const lokasi: Lokasi[] = (
        data.lokasi.length > 0 ? data.lokasi : [{ id: 0, nama: data.bisnis.nama, alamat: null, kota: null, lat: null, lng: null, jamBuka: '', jamTutup: '' }]
    ).map((item) => ({
        ...item,
        alamat: item.alamat || ALAMAT,
        kota: item.kota || (item.alamat ? null : KOTA),
        jamBuka: item.jamBuka || '08:00',
        jamTutup: item.jamTutup || '22:00',
    }));

    const lapanganContoh = (id: number, nama: string, jenis: string, hargaPerJam: number): Lapangan => ({
        id,
        nama,
        jenis,
        hargaPerJam,
        fotoUrl: null,
        cabangId: null,
        alamat: lokasi[0].alamat,
        jamBuka: lokasi[0].jamBuka,
        jamTutup: lokasi[0].jamTutup,
    });

    const lapangan = (
        data.lapangan.length > 0
            ? data.lapangan
            : [lapanganContoh(-1, 'Lapangan A', 'futsal', 150_000), lapanganContoh(-2, 'Lapangan B', 'badminton', 80_000), lapanganContoh(-3, 'Lapangan C', 'mini soccer', 350_000)]
    ).map((item) => ({ ...item, fotoUrl: item.fotoUrl ?? fotoContoh(item.jenis) }));

    return {
        ...data,
        bisnis: {
            ...data.bisnis,
            whatsapp: data.bisnis.whatsapp ?? '6281234567890',
            email: data.bisnis.email ?? EMAIL,
            deskripsi: data.bisnis.deskripsi ?? DESKRIPSI,
            sosialMedia: { ...SOSMED, ...data.bisnis.sosialMedia },
        },
        fasilitas: data.fasilitas.length > 0 ? data.fasilitas : FASILITAS,
        dokumen: { syarat: data.dokumen.syarat ?? SYARAT, pembatalan: data.dokumen.pembatalan ?? PEMBATALAN },
        ulasan: data.ulasan?.length === 0 ? ULASAN : data.ulasan,
        lokasi,
        lapangan,
        lapanganAwal: data.lapanganAwal ?? lapangan[0].id,
    };
}

export const lengkapiContoh = (dasar: BookingProps, isian: IsianContoh | null, urlLogoFile: string | null, lokasiId: number | null): BookingProps =>
    isiYangKosong(isian ? terapkanIsian(dasar, isian, urlLogoFile, lokasiId) : dasar);
