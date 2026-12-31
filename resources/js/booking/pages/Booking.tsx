import '../../../css/booking-halaman.css';
import { Head } from '@inertiajs/react';
import { ArrowUp, BellRing, CalendarCheck, ChevronDown, Clock, CreditCard, Mail, MapPin, MessageCircle, ShieldCheck, Tags, Wallet } from 'lucide-react';
import { useCallback, useEffect, useLayoutEffect, useMemo, useRef, useState, type CSSProperties, type MouseEvent as ReactMouseEvent } from 'react';
import IsiLogo from '../components/halaman/IsiLogo';
import { GambarLapangan, IkonFasilitas, ikonSosmed, LABEL_SOSMED, WARNA_SOSMED } from '../components/halaman/Ikon';
import JalurBooking from '../components/halaman/JalurBooking';
import KarouselUlasan from '../components/halaman/KarouselUlasan';
import PanelBooking, { type PermintaanBuka } from '../components/halaman/PanelBooking';
import PanelInfo, { type JenisDokumen } from '../components/halaman/PanelInfo';
import TabelJadwal from '../components/halaman/TabelJadwal';
import StatusPembayaran from '../components/StatusPembayaran';
import { rupiah } from '../lib/aksen';
import { gayaHalaman, gayaLogo, temaHalaman } from '../lib/tema';
import type { Bisnis, BookingProps, KunciSosialMedia, Lokasi } from '../lib/types';

interface Props extends BookingProps {
    /** Sample page only (Contoh.tsx): which document is open and which branch is selected. */
    contoh?: { dokumen: JenisDokumen | null; lokasiId: number | null };
}

interface StatusDialog {
    kode: string;
    total: number | null;
    galatPembayaran: string | null;
}

const kapital = (teks: string) => teks.charAt(0).toUpperCase() + teks.slice(1);

const reduksiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Scroll to a section without adding #hash to the address bar. */
function keBagian(id: string) {
    document.getElementById(id)?.scrollIntoView({ behavior: reduksiGerak() ? 'auto' : 'smooth', block: 'start' });
}

const keAtas = () => window.scrollTo({ top: 0, behavior: reduksiGerak() ? 'auto' : 'smooth' });

function urlPeta(lokasi: Lokasi | undefined): string | null {
    if (!lokasi) {
        return null;
    }
    if (lokasi.lat !== null && lokasi.lng !== null) {
        return `https://www.google.com/maps?q=${lokasi.lat},${lokasi.lng}&z=16&output=embed`;
    }
    const alamat = [lokasi.alamat, lokasi.kota].filter(Boolean).join(', ');
    return alamat ? `https://www.google.com/maps?q=${encodeURIComponent(alamat)}&output=embed` : null;
}

function Logo({ bisnis, className }: { bisnis: Bisnis; className: string }) {
    return (
        <>
            <span className="logo-ikon" style={gayaLogo(bisnis)} aria-hidden="true">
                <IsiLogo url={bisnis.logoUrl} simbol={bisnis.logoSimbol} nama={bisnis.nama} />
            </span>
            <span className={className}>{bisnis.nama}</span>
        </>
    );
}

/**
 * Public booking page on the tenant's domain: a landing page with the
 * courts, live schedule, reviews and contact, plus the booking drawer.
 * Sections without data (reviews, facilities, map, documents) are hidden.
 */
export default function Booking({
    bisnis,
    fitur,
    cabang,
    lapangan,
    lapanganAwal,
    tanggalPilihan,
    kodeBookingKembali,
    menitHold,
    persenDp,
    fasilitas,
    lokasi,
    ulasan,
    dokumen,
    contoh,
}: Props) {
    const [lapanganHero, setLapanganHero] = useState<number | null>(lapanganAwal);
    const [bookingBuka, setBookingBuka] = useState(false);
    const [permintaan, setPermintaan] = useState<PermintaanBuka | null>(null);
    const [info, setInfo] = useState<JenisDokumen | null>(null);
    const [menuBuka, setMenuBuka] = useState(false);
    const [bantuanBuka, setBantuanBuka] = useState(false);
    const [lokasiAktif, setLokasiAktif] = useState(0);
    const [dialog, setDialog] = useState<StatusDialog | null>(kodeBookingKembali ? { kode: kodeBookingKembali, total: null, galatPembayaran: null } : null);
    const [lewatHero, setLewatHero] = useState(false);
    const [bagianAktif, setBagianAktif] = useState<string | null>(null);

    const header = useRef<HTMLElement>(null);
    const hero = useRef<HTMLElement>(null);

    const adaLapangan = lapangan.length > 0;
    const adaSyarat = Boolean(dokumen.syarat);
    const adaPembatalan = Boolean(dokumen.pembatalan);
    const adaDokumen = adaSyarat || adaPembatalan;
    const adaUlasan = (ulasan?.length ?? 0) > 0;
    const hargaTermurah = adaLapangan ? Math.min(...lapangan.map((item) => item.hargaPerJam)) : 0;
    const lapanganTerpilih = lapangan.find((item) => item.id === lapanganHero) ?? lapangan[0];
    const namaCabang = useMemo<Record<number, string>>(() => Object.fromEntries(cabang.map((item) => [item.id, item.nama])), [cabang]);
    const sosmed = (Object.keys(LABEL_SOSMED) as KunciSosialMedia[]).filter((kunci) => bisnis.sosialMedia[kunci]);
    const lokasiTampil = lokasi[lokasiAktif] ?? lokasi[0];
    const peta = urlPeta(lokasiTampil);
    const linkWa = bisnis.whatsapp ? `https://wa.me/${bisnis.whatsapp}` : null;
    const adaKontak = Boolean(lokasiTampil || linkWa || bisnis.email);
    const adaBantuan = adaDokumen || adaKontak;

    // Came back from the payment page: show the status, tidy the URL.
    useEffect(() => {
        if (!kodeBookingKembali) {
            return;
        }
        const url = new URL(window.location.href);
        url.searchParams.delete('kode_booking');
        window.history.replaceState(window.history.state, '', url.pathname + url.search);
    }, [kodeBookingKembali]);

    useEffect(() => {
        if (contoh) {
            setInfo(contoh.dokumen);
            setLokasiAktif(Math.max(0, lokasi.findIndex((item) => item.id === contoh.lokasiId)));
        }
    }, [contoh, lokasi]);

    const tutupMenu = () => {
        setMenuBuka(false);
        setBantuanBuka(false);
    };

    const bukaBooking = useCallback((opsi: Omit<PermintaanBuka, 'nomor'> = {}) => {
        setMenuBuka(false);
        setBantuanBuka(false);
        setPermintaan((lama) => ({ ...opsi, nomor: (lama?.nomor ?? 0) + 1 }));
        setBookingBuka(true);
    }, []);

    const bukaInfo = useCallback((jenis: JenisDokumen) => {
        setMenuBuka(false);
        setBantuanBuka(false);
        setInfo(jenis);
    }, []);

    const navigasi = (id: string) => (event: ReactMouseEvent) => {
        event.preventDefault();
        tutupMenu();
        keBagian(id);
    };

    // Page scroll is locked while a drawer or the mobile menu is open.
    useEffect(() => {
        document.documentElement.style.overflow = bookingBuka || info || menuBuka ? 'hidden' : '';
    }, [bookingBuka, info, menuBuka]);

    // Esc closes the top-most layer only.
    useEffect(() => {
        const tekan = (event: KeyboardEvent) => {
            if (event.key !== 'Escape') {
                return;
            }
            if (info) {
                setInfo(null);
            } else if (bookingBuka) {
                setBookingBuka(false);
            } else {
                tutupMenu();
            }
        };
        document.addEventListener('keydown', tekan);
        return () => document.removeEventListener('keydown', tekan);
    }, [info, bookingBuka]);

    // Help dropdown closes on any click outside it.
    useEffect(() => {
        if (!bantuanBuka) {
            return;
        }
        const klik = (event: MouseEvent) => {
            if (!(event.target as HTMLElement).closest('.nav-item')) {
                setBantuanBuka(false);
            }
        };
        document.addEventListener('click', klik);
        return () => document.removeEventListener('click', klik);
    }, [bantuanBuka]);

    // Header state, reading progress, active nav link and the sticky mobile button.
    useEffect(() => {
        let frame = 0;
        const baca = () => {
            frame = 0;
            const y = window.scrollY;
            const maks = document.documentElement.scrollHeight - window.innerHeight;
            header.current?.classList.toggle('scrolled', y > 10);
            header.current?.style.setProperty('--progres', `${maks > 0 ? Math.min(100, (y / maks) * 100) : 0}%`);
            setLewatHero(hero.current ? hero.current.getBoundingClientRect().bottom < 0 : false);

            const batas = window.innerHeight * 0.4;
            let aktif: string | null = null;
            ['cara-booking', 'jadwal', 'ulasan', 'lokasi'].forEach((id) => {
                const top = document.getElementById(id)?.getBoundingClientRect().top;
                if (top !== undefined && top < batas) {
                    aktif = id;
                }
            });
            setBagianAktif(aktif);
        };
        const jadwalkan = () => {
            if (!frame) {
                frame = requestAnimationFrame(baca);
            }
        };
        baca();
        window.addEventListener('scroll', jadwalkan, { passive: true });
        window.addEventListener('resize', jadwalkan);
        return () => {
            cancelAnimationFrame(frame);
            window.removeEventListener('scroll', jadwalkan);
            window.removeEventListener('resize', jadwalkan);
        };
    }, []);

    const keunggulan = [
        { ikon: CalendarCheck, judul: 'Jadwal selalu terbaru', isi: 'Jam yang kosong langsung terlihat dari HP, tanpa perlu chat atau telepon dulu.' },
        { ikon: CreditCard, judul: 'Bayar online', isi: 'Bayar lewat QRIS, dompet digital, atau transfer bank. Booking langsung terkonfirmasi.' },
        { ikon: ShieldCheck, judul: 'Tidak ada jadwal bentrok', isi: 'Satu jam hanya bisa dipesan satu orang. Jam yang sudah dibayar aman untuk kamu.' },
        fitur.reminder
            ? { ikon: BellRing, judul: 'Pengingat lewat WhatsApp', isi: 'Kode booking dan pengingat sebelum jam main dikirim ke WhatsApp kamu.' }
            : { ikon: MessageCircle, judul: 'Konfirmasi lewat WhatsApp', isi: 'Kode booking dikirim ke WhatsApp kamu setelah pembayaran diterima.' },
        {
            ikon: Tags,
            judul: 'Harga jelas',
            isi: fitur.kodePromo ? 'Harga per jam tertulis di depan. Kode promo langsung dihitung saat booking.' : 'Harga per jam tertulis di depan, tanpa biaya tersembunyi.',
        },
        fitur.tipePembayaran.includes('dp')
            ? { ikon: Wallet, judul: `Cukup bayar DP ${persenDp}%`, isi: 'Amankan jadwal dengan DP dulu, sisanya dibayar di tempat sebelum main.' }
            : {
                  ikon: Clock,
                  judul: 'Booking kapan saja',
                  isi: lokasiTampil ? `Pesan online 24 jam untuk jam main ${lokasiTampil.jamBuka} sampai ${lokasiTampil.jamTutup}.` : 'Pesan online 24 jam, tanpa menunggu admin membalas.',
              },
    ];

    const jamContoh = (() => {
        const buka = Number.parseInt(lokasiTampil?.jamBuka ?? '16', 10);
        const mulai = Math.max(Number.isNaN(buka) ? 16 : buka, 16);
        return Array.from({ length: 6 }, (_, i) => `${String((mulai + i) % 24).padStart(2, '0')}.00`);
    })();

    // The area around the page (overscroll, phone browser bar) follows the theme.
    const latarHalaman = temaHalaman(bisnis.tema)?.latar ?? '#121212';
    useLayoutEffect(() => {
        document.documentElement.style.background = latarHalaman;
        document.body.style.background = latarHalaman;
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', latarHalaman);
    }, [latarHalaman]);

    const alamatLengkap = (item: Lokasi) => [item.alamat, item.kota].filter(Boolean).join(', ');

    return (
        <div className={`gdb${lewatHero && adaLapangan ? ' ada-cta' : ''}`} style={gayaHalaman(bisnis)}>
            <Head title={`Booking Lapangan, ${bisnis.nama}`} />

            <header className="site-header" ref={header}>
                <div className="gdb-wrap header-inner">
                    <a
                        href="/"
                        className="logo-teks"
                        onClick={(event) => {
                            event.preventDefault();
                            keAtas();
                        }}
                    >
                        <Logo bisnis={bisnis} className="" />
                    </a>

                    {adaLapangan && (
                        <nav className="main-nav nav-pill" aria-label="Menu utama">
                            <a href="#cara-booking" className={`nav-link${bagianAktif === 'cara-booking' ? ' aktif' : ''}`} onClick={navigasi('cara-booking')}>
                                Cara Booking
                            </a>
                            <a href="#jadwal" className={`nav-link${bagianAktif === 'jadwal' ? ' aktif' : ''}`} onClick={navigasi('jadwal')}>
                                Jadwal &amp; Harga
                            </a>
                            {adaUlasan && (
                                <a href="#ulasan" className={`nav-link${bagianAktif === 'ulasan' ? ' aktif' : ''}`} onClick={navigasi('ulasan')}>
                                    Ulasan
                                </a>
                            )}
                            {adaBantuan && (
                                <div className={`nav-item${bantuanBuka ? ' open' : ''}`}>
                                    <button type="button" className="nav-link" aria-expanded={bantuanBuka} onClick={() => setBantuanBuka((lama) => !lama)}>
                                        Bantuan
                                        <ChevronDown size={14} className="chev" aria-hidden="true" />
                                    </button>
                                    <div className="dropdown" inert={!bantuanBuka}>
                                        {adaSyarat && (
                                            <button type="button" onClick={() => bukaInfo('syarat')}>
                                                Syarat dan Ketentuan
                                            </button>
                                        )}
                                        {adaPembatalan && (
                                            <button type="button" onClick={() => bukaInfo('pembatalan')}>
                                                Kebijakan Pembatalan
                                            </button>
                                        )}
                                        {adaKontak && (
                                            <a href="#lokasi" onClick={navigasi('lokasi')}>
                                                Hubungi Kami
                                            </a>
                                        )}
                                    </div>
                                </div>
                            )}
                        </nav>
                    )}

                    {adaLapangan && (
                        <button type="button" className="btn btn-aksen header-cta" onClick={() => bukaBooking()}>
                            Booking Sekarang
                        </button>
                    )}
                    <button type="button" className="burger" aria-label="Buka menu" aria-expanded={menuBuka} onClick={() => setMenuBuka(true)}>
                        <span />
                        <span />
                        <span />
                    </button>
                </div>
            </header>

            <div className={`mobile-menu${menuBuka ? ' open' : ''}`} aria-hidden={!menuBuka} inert={!menuBuka}>
                <button type="button" className="mobile-close" aria-label="Tutup menu" onClick={() => setMenuBuka(false)}>
                    &times;
                </button>
                {adaLapangan && (
                    <>
                        <a href="#cara-booking" className="mobile-top" onClick={navigasi('cara-booking')}>
                            Cara Booking
                        </a>
                        <a href="#jadwal" className="mobile-top" onClick={navigasi('jadwal')}>
                            Jadwal &amp; Harga
                        </a>
                        {adaUlasan && (
                            <a href="#ulasan" className="mobile-top" onClick={navigasi('ulasan')}>
                                Ulasan
                            </a>
                        )}
                    </>
                )}
                {adaSyarat && (
                    <button type="button" className="mobile-top" onClick={() => bukaInfo('syarat')}>
                        Syarat dan Ketentuan
                    </button>
                )}
                {adaPembatalan && (
                    <button type="button" className="mobile-top" onClick={() => bukaInfo('pembatalan')}>
                        Kebijakan Pembatalan
                    </button>
                )}
                {adaKontak && (
                    <a href="#lokasi" className="mobile-top" onClick={navigasi('lokasi')}>
                        Hubungi Kami
                    </a>
                )}
                {adaLapangan && (
                    <button type="button" className="btn btn-aksen" onClick={() => bukaBooking()}>
                        Booking Sekarang
                    </button>
                )}
            </div>

            <main>
                {!adaLapangan ? (
                    <section className="hero-kosong">
                        <div className="gdb-wrap">
                            <h1>{bisnis.nama}</h1>
                            <p>Belum ada lapangan yang bisa dibooking online saat ini. Hubungi kami untuk informasi jadwal.</p>
                            {linkWa && (
                                <a className="btn btn-aksen" href={linkWa} target="_blank" rel="noopener noreferrer">
                                    <MessageCircle size={18} aria-hidden="true" />
                                    Chat WhatsApp
                                </a>
                            )}
                        </div>
                    </section>
                ) : (
                    <>
                        <section className="hero" ref={hero}>
                            <div className="gdb-wrap hero-inner">
                                <div className="hero-left">
                                    <h1 className="hero-nama">{bisnis.nama}</h1>
                                    <p className="hero-harga">
                                        Mulai {rupiah(hargaTermurah)} <small>/ jam</small>
                                    </p>
                                    {lapangan.length > 1 && (
                                        <div className="presets" role="radiogroup" aria-label="Lihat lapangan">
                                            {lapangan.map((item) => (
                                                <button
                                                    key={item.id}
                                                    type="button"
                                                    role="radio"
                                                    className="preset"
                                                    aria-checked={item.id === lapanganTerpilih?.id}
                                                    onClick={() => setLapanganHero(item.id)}
                                                >
                                                    <span className="dot" aria-hidden="true" />
                                                    {item.nama}
                                                </button>
                                            ))}
                                        </div>
                                    )}
                                    <p className="hero-desc">
                                        {bisnis.deskripsi || `Booking lapangan di ${bisnis.nama} secara online. Pilih jam yang masih kosong, bayar, dan jadwal langsung terkunci untuk kamu.`}
                                    </p>
                                    <div className="hero-buttons">
                                        <button type="button" className="btn btn-aksen" onClick={() => bukaBooking({ lapanganId: lapanganTerpilih?.id })}>
                                            Booking Sekarang
                                        </button>
                                        <a href="#jadwal" className="btn btn-gelap" onClick={navigasi('jadwal')}>
                                            Lihat Jadwal
                                        </a>
                                    </div>
                                </div>
                                <div className="hero-right">
                                    <div className="preset-images">
                                        {lapangan.map((item) => {
                                            const aktif = item.id === lapanganTerpilih?.id;

                                            return (
                                                <div key={item.id} className={`court${aktif ? ' aktif' : ''}`} role="img" aria-label={`Lapangan ${item.nama}`} aria-hidden={!aktif}>
                                                    <GambarLapangan jenis={item.jenis} />
                                                    {item.fotoUrl && <img src={item.fotoUrl} alt="" loading={aktif ? 'eager' : 'lazy'} />}
                                                    <span className="court-label">
                                                        {item.nama}, {kapital(item.jenis)}
                                                        {fitur.multiCabang && item.cabangId && namaCabang[item.cabangId] ? `, ${namaCabang[item.cabangId]}` : ''}
                                                    </span>
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div className="marquee" aria-hidden="true">
                            <div className="marquee-track">
                                {Array.from({ length: 4 }, (_, i) => (
                                    <span key={i}>Kenapa booking di {bisnis.nama}?</span>
                                ))}
                            </div>
                        </div>

                        <section className="keunggulan">
                            <div className="gdb-wrap">
                                <div className="section-head">
                                    <h2>Booking tanpa ribet</h2>
                                    <p>Dari pilih jam sampai bayar, semuanya ada di satu halaman.</p>
                                </div>
                                <div className="features">
                                    {keunggulan.map(({ ikon: Ikon, judul, isi }) => (
                                        <div className="feature" key={judul}>
                                            <span className="f-icon" aria-hidden="true">
                                                <Ikon size={24} />
                                            </span>
                                            <div>
                                                <h3>{judul}</h3>
                                                <p>{isi}</p>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </section>

                        <section className="bento">
                            <div className="gdb-wrap">
                                <div className="bento-row three">
                                    <div className="card card-jadwal">
                                        <div style={{ marginBottom: 200 }}>
                                            <h3>Jadwal selalu terbaru</h3>
                                            <p>Jam yang sudah dipesan langsung tercoret. Jam yang masih berwarna bisa langsung kamu ambil.</p>
                                        </div>
                                        <div className="slot-grid" aria-hidden="true">
                                            {jamContoh.map((jam, i) => (
                                                <span key={jam} className={`slot-mock${i === 1 || i === 4 ? ' penuh' : ''}`}>
                                                    {jam}
                                                </span>
                                            ))}
                                        </div>
                                    </div>
                                    <div className="card card-bayar">
                                        <div className="invoice" aria-hidden="true">
                                            <div>
                                                <span>Lapangan</span>
                                                <span>{lapangan[0].nama}</span>
                                            </div>
                                            <div>
                                                <span>Durasi</span>
                                                <span>1 jam</span>
                                            </div>
                                            <div>
                                                <span>
                                                    Status <span className="lunas">Lunas</span>
                                                </span>
                                                <span>{rupiah(lapangan[0].hargaPerJam)}</span>
                                            </div>
                                        </div>
                                        <div className="card-body">
                                            <h3>Bayar online, langsung pasti</h3>
                                            <p>Begitu pembayaran masuk, jadwal terkunci atas nama kamu. Tidak perlu kirim bukti transfer.</p>
                                        </div>
                                    </div>
                                    <div className="card card-wa">
                                        <div>
                                            <h3>{fitur.reminder ? 'Pengingat lewat WhatsApp' : 'Kode booking lewat WhatsApp'}</h3>
                                            <p>Konfirmasi dikirim ke WhatsApp kamu, jadi tidak ada yang terlewat.</p>
                                        </div>
                                        <div className="chat" aria-hidden="true">
                                            <span>Halo, booking kamu di {bisnis.nama} sudah terkonfirmasi.</span>
                                            <span>Siap, terima kasih!</span>
                                            {fitur.reminder && <span>Pengingat: jadwal main kamu 2 jam lagi.</span>}
                                        </div>
                                    </div>
                                </div>
                                <div className={`bento-row ${fasilitas.length > 0 ? 'two' : 'one'}`}>
                                    <div className="card card-harga">
                                        <h3>Daftar harga</h3>
                                        <p>Harga per jam untuk setiap lapangan.</p>
                                        <ul className="daftar">
                                            {lapangan.map((item) => (
                                                <li key={item.id}>
                                                    <span>
                                                        {item.nama}
                                                        <small>{kapital(item.jenis)}</small>
                                                    </span>
                                                    <b>{rupiah(item.hargaPerJam)}</b>
                                                </li>
                                            ))}
                                        </ul>
                                    </div>
                                    {fasilitas.length > 0 && (
                                        <div className="card card-fasilitas">
                                            <h3>Fasilitas</h3>
                                            <p>Datang, ganti baju, main. Ini yang tersedia di tempat kami.</p>
                                            <ul className="fasilitas" aria-label="Daftar fasilitas">
                                                {fasilitas.map((item) => (
                                                    <li className="fas" key={item.kunci}>
                                                        <IkonFasilitas kunci={item.kunci} />
                                                        {item.label}
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </section>

                        {adaUlasan && (
                            <section id="ulasan" className="testimonials">
                                <div className="gdb-wrap testi-head">
                                    <h2>Kata pemain yang sudah booking</h2>
                                </div>
                                <KarouselUlasan ulasan={ulasan ?? []} />
                            </section>
                        )}

                        <section id="cara-booking" className="cara">
                            <div className="gdb-wrap">
                                <div className="section-head" style={{ marginBottom: 0 }}>
                                    <h2>Cara booking</h2>
                                    <p>Lima langkah mudah, selesai dalam beberapa menit.</p>
                                </div>
                                <JalurBooking />
                            </div>
                        </section>

                        <section id="jadwal" className="jadwal">
                            <div className="gdb-wrap">
                                <div className="section-head">
                                    <h2>Jadwal &amp; harga lapangan</h2>
                                    <p>Tekan "Lihat jadwal" untuk melihat jam yang masih kosong mulai hari ini. Tekan jam yang tersedia untuk langsung booking.</p>
                                </div>
                                <TabelJadwal
                                    lapangan={lapangan}
                                    tanggalPilihan={tanggalPilihan}
                                    namaCabang={fitur.multiCabang ? namaCabang : {}}
                                    onPilihSlot={(lapanganId, tanggal, slotId) => bukaBooking({ lapanganId, tanggal, slotId })}
                                />
                            </div>
                        </section>
                    </>
                )}

                {adaKontak && (
                    <section id="lokasi" className="lokasi">
                        <div className="gdb-wrap">
                            <div className="section-head">
                                <h2>Lokasi &amp; kontak</h2>
                                <p>Ada pertanyaan? Hubungi kami lewat WhatsApp atau datang langsung.</p>
                            </div>
                            <div className={`lokasi-grid${peta ? '' : ' tanpa-peta'}`}>
                                <div className="kontak-list">
                                    {lokasi.length > 1
                                        ? lokasi.map((item, i) => (
                                              <button key={item.id} type="button" className="kontak-kartu" data-kontak="cabang" aria-pressed={i === lokasiAktif} onClick={() => setLokasiAktif(i)}>
                                                  <span className="kontak-ikon" aria-hidden="true">
                                                      <MapPin size={20} />
                                                  </span>
                                                  <span>
                                                      <h3>{item.nama}</h3>
                                                      <p>{alamatLengkap(item) || 'Alamat belum diisi'}</p>
                                                      <p style={{ color: 'var(--text-3)', fontSize: 14 }}>
                                                          Buka {item.jamBuka} sampai {item.jamTutup}
                                                      </p>
                                                  </span>
                                              </button>
                                          ))
                                        : lokasiTampil &&
                                          alamatLengkap(lokasiTampil) && (
                                              <div className="kontak-kartu" data-kontak="alamat">
                                                  <span className="kontak-ikon" aria-hidden="true">
                                                      <MapPin size={20} />
                                                  </span>
                                                  <div>
                                                      <h3>Alamat</h3>
                                                      <p>{alamatLengkap(lokasiTampil)}</p>
                                                  </div>
                                              </div>
                                          )}
                                    {linkWa && (
                                        <div className="kontak-kartu" data-kontak="whatsapp">
                                            <span className="kontak-ikon" aria-hidden="true">
                                                <MessageCircle size={20} />
                                            </span>
                                            <div>
                                                <h3>WhatsApp</h3>
                                                <p>
                                                    <a href={linkWa} target="_blank" rel="noopener noreferrer">
                                                        +{bisnis.whatsapp}
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                    {bisnis.email && (
                                        <div className="kontak-kartu" data-kontak="email">
                                            <span className="kontak-ikon" aria-hidden="true">
                                                <Mail size={20} />
                                            </span>
                                            <div>
                                                <h3>Email</h3>
                                                <p>
                                                    <a href={`mailto:${bisnis.email}`}>{bisnis.email}</a>
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                    {lokasi.length === 1 && lokasiTampil && (
                                        <div className="kontak-kartu" data-kontak="jam">
                                            <span className="kontak-ikon" aria-hidden="true">
                                                <Clock size={20} />
                                            </span>
                                            <div>
                                                <h3>Jam buka</h3>
                                                <p>
                                                    Setiap hari, {lokasiTampil.jamBuka} sampai {lokasiTampil.jamTutup}
                                                </p>
                                            </div>
                                        </div>
                                    )}
                                </div>
                                {peta && (
                                    <div className="peta">
                                        <iframe key={peta} src={peta} title={`Peta lokasi ${lokasiTampil?.nama ?? bisnis.nama}`} loading="lazy" referrerPolicy="no-referrer-when-downgrade" />
                                    </div>
                                )}
                            </div>
                        </div>
                    </section>
                )}
            </main>

            <footer className="site-footer">
                <div className="gdb-wrap footer-cols">
                    <div>
                        <div className="logo-teks logo-footer">
                            <Logo bisnis={bisnis} className="" />
                        </div>
                        {bisnis.deskripsi && <p className="footer-desc">{bisnis.deskripsi}</p>}
                    </div>
                    <div>
                        <h6>Bantuan</h6>
                        <ul>
                            {adaLapangan && (
                                <>
                                    <li>
                                        <a href="#cara-booking" onClick={navigasi('cara-booking')}>
                                            Cara booking
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#jadwal" onClick={navigasi('jadwal')}>
                                            Jadwal dan harga
                                        </a>
                                    </li>
                                </>
                            )}
                            {adaSyarat && (
                                <li>
                                    <button type="button" onClick={() => bukaInfo('syarat')}>
                                        Syarat dan ketentuan
                                    </button>
                                </li>
                            )}
                            {adaPembatalan && (
                                <li>
                                    <button type="button" onClick={() => bukaInfo('pembatalan')}>
                                        Kebijakan pembatalan
                                    </button>
                                </li>
                            )}
                            {adaKontak && (
                                <li>
                                    <a href="#lokasi" onClick={navigasi('lokasi')}>
                                        Hubungi kami
                                    </a>
                                </li>
                            )}
                        </ul>
                    </div>
                    {sosmed.length > 0 && (
                        <div>
                            <h6>Ikuti kami</h6>
                            <div className="sosmed-row">
                                {sosmed.map((kunci) => (
                                    <a
                                        key={kunci}
                                        className={`sosmed s-${kunci}`}
                                        href={bisnis.sosialMedia[kunci]}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label={LABEL_SOSMED[kunci]}
                                        style={{ '--c': WARNA_SOSMED[kunci] } as CSSProperties}
                                    >
                                        {ikonSosmed(kunci)}
                                    </a>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
                <div className="footer-bottom">
                    <div className="gdb-wrap fb-inner">
                        <p className="copy">
                            &copy; {new Date().getFullYear()} {bisnis.nama}
                        </p>
                        <button type="button" className="to-top" onClick={keAtas}>
                            Ke atas
                            <ArrowUp size={16} aria-hidden="true" />
                        </button>
                    </div>
                </div>
            </footer>

            {adaLapangan && (
                <div className={`mobile-cta${lewatHero ? ' show' : ''}`} inert={!lewatHero}>
                    <div className="mc-info">
                        <strong>{bisnis.nama}</strong>
                        <span>Mulai {rupiah(hargaTermurah)} / jam</span>
                    </div>
                    <button type="button" className="btn btn-aksen" onClick={() => bukaBooking()}>
                        Booking
                    </button>
                </div>
            )}

            {adaLapangan && (
                <PanelBooking
                    terbuka={bookingBuka}
                    permintaan={permintaan}
                    onTutup={() => setBookingBuka(false)}
                    onSelesai={(hasil) => {
                        setBookingBuka(false);
                        setDialog({ kode: hasil.kode, total: hasil.total, galatPembayaran: hasil.galatPembayaran });
                    }}
                    onBukaInfo={adaDokumen ? bukaInfo : null}
                    fitur={fitur}
                    cabang={cabang}
                    lapangan={lapangan}
                    lapanganAwal={lapanganAwal}
                    tanggalPilihan={tanggalPilihan}
                    menitHold={menitHold}
                    persenDp={persenDp}
                    adaSyarat={adaSyarat}
                    adaPembatalan={adaPembatalan}
                />
            )}

            {adaDokumen && <PanelInfo dokumen={dokumen} jenis={info} onPilih={setInfo} onTutup={() => setInfo(null)} />}

            {dialog && (
                <StatusPembayaran
                    kodeBooking={dialog.kode}
                    totalAwal={dialog.total}
                    galatPembayaran={dialog.galatPembayaran}
                    namaBisnis={bisnis.nama}
                    whatsappBisnis={bisnis.whatsapp}
                    menitPantau={menitHold}
                    onTutup={() => setDialog(null)}
                />
            )}
        </div>
    );
}
