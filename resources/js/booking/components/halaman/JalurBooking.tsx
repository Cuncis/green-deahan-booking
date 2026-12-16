import { useEffect, useRef } from 'react';
import { IkonBola } from './Ikon';

const LANGKAH = [
    { judul: 'Pilih lapangan', isi: 'Tekan tombol Booking, lalu pilih lapangan yang mau dipakai.' },
    { judul: 'Pilih hari dan jam', isi: 'Pilih tanggal, lalu pilih jam yang masih kosong.' },
    { judul: 'Tulis nama dan nomor HP', isi: 'Isi nama dan nomor WhatsApp yang aktif.' },
    { judul: 'Bayar', isi: 'Bayar lewat QRIS, dompet digital, atau transfer bank.' },
    { judul: 'Datang dan main', isi: 'Kode booking dikirim lewat WhatsApp. Tunjukkan ke petugas saat datang.' },
];

const TITIK_GARIS: [number, number][] = [
    [50, 0],
    [50, 90],
    [36, 300],
    [64, 500],
    [38, 700],
    [60, 880],
    [50, 1000],
];

const R_BOLA = 23;

/**
 * "Cara booking" journey: five numbered steps on a dotted path. A ball
 * follows the path while the page scrolls and ends in the goal.
 */
export default function JalurBooking() {
    const wadahJalur = useRef<HTMLDivElement>(null);
    const jalurRef = useRef<HTMLDivElement>(null);

    // Steps fade in once they enter the screen.
    useEffect(() => {
        const jalur = jalurRef.current;
        if (!jalur || !('IntersectionObserver' in window)) {
            return;
        }
        jalur.classList.add('siap');
        const pengamat = new IntersectionObserver(
            (entri) =>
                entri.forEach((e) => {
                    if (e.isIntersecting) {
                        e.target.classList.add('muncul');
                        pengamat.unobserve(e.target);
                    }
                }),
            { threshold: 0.2 },
        );
        jalur.querySelectorAll('.jr-row').forEach((baris) => pengamat.observe(baris));

        return () => pengamat.disconnect();
    }, []);

    // Ball along the path.
    useEffect(() => {
        const wadah = wadahJalur.current;
        if (!wadah) {
            return;
        }
        const bola = wadah.querySelector<HTMLElement>('.jr-bola')!;
        const gawang = wadah.querySelector<HTMLElement>('.jr-end')!;
        const garis = wadah.querySelector<SVGElement>('.jr-line')!;
        const mulai = wadah.querySelector<HTMLElement>('.jr-start')!;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let titik: [number, number][] = [];
        let panjang: number[] = [];
        let total = 0;
        let target = 0;
        let sekarang = 0;
        let jalan = false;
        let sudahGol = false;
        let frame = 0;

        const hitungJalur = () => {
            const pr = wadah.getBoundingClientRect();
            if (!pr.width) {
                return false;
            }
            const sr = mulai.getBoundingClientRect();
            const lr = garis.getBoundingClientRect();
            const gr = gawang.getBoundingClientRect();
            titik = [[sr.left - pr.left + sr.width / 2, sr.top - pr.top + sr.height / 2]];
            TITIK_GARIS.forEach(([x, y]) => titik.push([lr.left - pr.left + (x / 100) * lr.width, lr.top - pr.top + (y / 1000) * lr.height]));
            titik.push([gr.left - pr.left + gr.width / 2, gr.top - pr.top + gr.height * 0.58]);
            panjang = [0];
            total = 0;
            for (let i = 1; i < titik.length; i++) {
                total += Math.hypot(titik[i][0] - titik[i - 1][0], titik[i][1] - titik[i - 1][1]);
                panjang.push(total);
            }
            return true;
        };

        const posisiPada = (d: number): [number, number] => {
            for (let i = 1; i < panjang.length; i++) {
                if (d <= panjang[i] || i === panjang.length - 1) {
                    const seg = panjang[i] - panjang[i - 1] || 1;
                    const t = Math.min(1, Math.max(0, (d - panjang[i - 1]) / seg));
                    return [titik[i - 1][0] + (titik[i][0] - titik[i - 1][0]) * t, titik[i - 1][1] + (titik[i][1] - titik[i - 1][1]) * t];
                }
            }
            return titik[0];
        };

        const gambar = () => {
            if (!total) {
                return;
            }
            const d = sekarang * total;
            const [x, y] = posisiPada(d);
            const putar = (d / (2 * Math.PI * R_BOLA)) * 360;
            // In the last segment the ball shrinks as if it goes into the net.
            const awalAkhir = panjang[panjang.length - 2];
            const k = d > awalAkhir ? (d - awalAkhir) / (total - awalAkhir) : 0;
            bola.style.transform = `translate(${x.toFixed(1)}px,${y.toFixed(1)}px) rotate(${putar.toFixed(1)}deg) scale(${(1 - 0.3 * k).toFixed(3)})`;
            const gol = sekarang > 0.985;
            if (gol !== sudahGol) {
                sudahGol = gol;
                gawang.classList.toggle('gol', gol);
            }
        };

        const langkah = () => {
            const selisih = target - sekarang;
            sekarang = reduce || Math.abs(selisih) < 0.0005 ? target : sekarang + selisih * 0.12;
            gambar();
            if (sekarang !== target) {
                frame = requestAnimationFrame(langkah);
            } else {
                jalan = false;
            }
        };

        const bacaScroll = () => {
            const r = wadah.getBoundingClientRect();
            const vh = window.innerHeight;
            const mulaiY = vh * 0.75;
            const akhirY = vh * 0.7;
            target = Math.min(1, Math.max(0, (mulaiY - r.top) / (r.height + mulaiY - akhirY)));
            if (!jalan) {
                jalan = true;
                frame = requestAnimationFrame(langkah);
            }
        };

        const siapkan = () => {
            if (hitungJalur()) {
                bacaScroll();
                gambar();
            }
        };

        window.addEventListener('scroll', bacaScroll, { passive: true });
        window.addEventListener('resize', siapkan);
        window.addEventListener('load', siapkan);
        siapkan();

        return () => {
            cancelAnimationFrame(frame);
            window.removeEventListener('scroll', bacaScroll);
            window.removeEventListener('resize', siapkan);
            window.removeEventListener('load', siapkan);
        };
    }, []);

    return (
        <div className="jr" ref={jalurRef}>
            <div className="jr-path" ref={wadahJalur} aria-hidden="true">
                <span className="jr-ujung jr-start" />
                <svg className="jr-line" viewBox="0 0 100 1000" preserveAspectRatio="none">
                    <polyline
                        points={TITIK_GARIS.map((p) => p.join(',')).join(' ')}
                        fill="none"
                        stroke="currentColor"
                        strokeWidth={4}
                        strokeDasharray="1 10"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        vectorEffect="non-scaling-stroke"
                    />
                </svg>
                <span className="jr-ujung jr-end">
                    <svg viewBox="0 0 88 66" width="88" height="66" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round">
                        <g className="jaring" strokeWidth={1.4} opacity={0.55}>
                            <path d="M18 6v56M30 6v56M42 6v56M54 6v56M66 6v56M6 18h76M6 30h76M6 42h76M6 54h76" />
                        </g>
                        <path d="M6 62V6h76v56" strokeWidth={4} />
                        <path d="M0 62h88" strokeWidth={2} />
                    </svg>
                    <span className="jr-gol">GOL!</span>
                </span>
                <span className="jr-bola">
                    <IkonBola size={38} />
                </span>
            </div>
            {LANGKAH.map((item, i) => (
                <div className="jr-row" key={item.judul}>
                    <div className="jr-hex" aria-hidden="true">
                        <span className="jr-hexnum">{i + 1}</span>
                    </div>
                    <div className="jr-isi">
                        <h3>
                            <span className="sr-only">Langkah {i + 1}: </span>
                            {item.judul}
                        </h3>
                        <p>{item.isi}</p>
                    </div>
                </div>
            ))}
        </div>
    );
}
