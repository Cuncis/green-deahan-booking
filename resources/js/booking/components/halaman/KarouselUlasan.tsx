import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useCallback, useEffect, useRef, useState } from 'react';
import type { UlasanPublik } from '../../lib/types';

const JEDA_OTOMATIS_MS = 7000;
const AMBANG_GESER_PX = 50;

const bintang = (rating: number) => '★'.repeat(rating) + '☆'.repeat(5 - rating);

function IsiUlasan({ ulasan }: { ulasan: UlasanPublik }) {
    return (
        <figure>
            <blockquote>{ulasan.komentar}</blockquote>
            <div className="tc-bintang" aria-label={`Rating ${ulasan.rating} dari 5`}>
                {bintang(ulasan.rating)}
            </div>
            <figcaption>{ulasan.nama}</figcaption>
        </figure>
    );
}

/**
 * Reviews: one large quote in the middle with the neighbours peeking in
 * grey. Loops endlessly using two clones on each side; moves are always
 * relative to where the track is drawn, so fast clicking stays smooth.
 */
export default function KarouselUlasan({ ulasan }: { ulasan: UlasanPublik[] }) {
    const n = ulasan.length;
    const K = Math.min(2, n);
    const daftar = n > 1 ? [...ulasan.slice(n - K), ...ulasan, ...ulasan.slice(0, K)] : ulasan;

    const viewport = useRef<HTMLDivElement>(null);
    const track = useRef<HTMLDivElement>(null);
    const pos = useRef(K);
    const [aktif, setAktif] = useState(0);
    const [jeda, setJeda] = useState(false);

    const slides = () => Array.from(track.current?.children ?? []) as HTMLElement[];

    const offsetUntuk = useCallback((p: number) => {
        const slide = slides()[p];
        if (!slide || !viewport.current) {
            return 0;
        }
        return viewport.current.clientWidth / 2 - (slide.offsetLeft + slide.offsetWidth / 2);
    }, []);

    const pasangX = (x: number, animasi: boolean) => {
        const el = track.current;
        if (!el) {
            return;
        }
        el.style.transition = animasi ? '' : 'none';
        el.style.transform = `translate3d(${x}px,0,0)`;
    };

    const tandaiAktif = () => {
        slides().forEach((slide, i) => {
            slide.classList.toggle('aktif', i === pos.current);
            slide.setAttribute('aria-hidden', i === pos.current ? 'false' : 'true');
        });
        setAktif((((pos.current - K) % n) + n) % n);
    };

    /** Jump from a clone to its real slide without a visible move. */
    const rapikan = () => {
        const lama = pos.current;
        let baru = lama;
        if (lama < K) {
            baru = lama + n;
        } else if (lama >= K + n) {
            baru = lama - n;
        }
        if (baru === lama || !track.current) {
            return;
        }
        const xSekarang = new DOMMatrixReadOnly(getComputedStyle(track.current).transform).m41;
        pos.current = baru;
        track.current.classList.add('instan');
        pasangX(xSekarang + (offsetUntuk(baru) - offsetUntuk(lama)), false);
        tandaiAktif();
        void track.current.offsetWidth;
        track.current.classList.remove('instan');
    };

    const geser = (delta: number) => {
        if (n < 2) {
            return;
        }
        rapikan();
        pos.current += delta;
        pasangX(offsetUntuk(pos.current), true);
        tandaiAktif();
    };

    const keAsli = (i: number) => {
        rapikan();
        geser(i - (pos.current - K));
    };

    // Initial position and on resize.
    useEffect(() => {
        if (n < 2) {
            return;
        }
        const atur = () => {
            pasangX(offsetUntuk(pos.current), false);
            tandaiAktif();
        };
        atur();
        window.addEventListener('resize', atur);
        return () => window.removeEventListener('resize', atur);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [n]);

    // Autoplay, paused while hovered, focused, or dragged.
    useEffect(() => {
        if (n < 2 || jeda || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        const id = window.setInterval(() => geser(1), JEDA_OTOMATIS_MS);
        return () => window.clearInterval(id);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [n, jeda]);

    // Drag and swipe: the track follows the finger, then snaps.
    useEffect(() => {
        const vp = viewport.current;
        if (n < 2 || !vp) {
            return;
        }
        let mulaiX = 0;
        let xAwal = 0;
        let seret = false;
        let geserJauh = false;

        const turun = (event: PointerEvent) => {
            if (event.button !== 0) {
                return;
            }
            rapikan();
            seret = true;
            geserJauh = false;
            mulaiX = event.clientX;
            xAwal = new DOMMatrixReadOnly(getComputedStyle(track.current!).transform).m41;
            pasangX(xAwal, false);
            vp.classList.add('drag');
        };
        const gerak = (event: PointerEvent) => {
            if (!seret) {
                return;
            }
            const dx = event.clientX - mulaiX;
            if (Math.abs(dx) > 6 && !geserJauh) {
                geserJauh = true;
                vp.setPointerCapture(event.pointerId);
            }
            pasangX(xAwal + dx, false);
        };
        const naik = (event: PointerEvent) => {
            if (!seret) {
                return;
            }
            seret = false;
            vp.classList.remove('drag');
            const dx = event.clientX - mulaiX;
            if (Math.abs(dx) > AMBANG_GESER_PX) {
                const lebar = slides()[pos.current]?.offsetWidth ?? 1;
                geser(dx < 0 ? Math.max(1, Math.round(-dx / lebar)) : -Math.max(1, Math.round(dx / lebar)));
            } else {
                pasangX(offsetUntuk(pos.current), true);
            }
        };
        const klik = (event: MouseEvent) => {
            if (geserJauh) {
                event.preventDefault();
                event.stopPropagation();
                geserJauh = false;
            }
        };

        vp.addEventListener('pointerdown', turun);
        vp.addEventListener('pointermove', gerak);
        vp.addEventListener('pointerup', naik);
        vp.addEventListener('pointercancel', naik);
        vp.addEventListener('click', klik, true);
        return () => {
            vp.removeEventListener('pointerdown', turun);
            vp.removeEventListener('pointermove', gerak);
            vp.removeEventListener('pointerup', naik);
            vp.removeEventListener('pointercancel', naik);
            vp.removeEventListener('click', klik, true);
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [n]);

    if (n === 1) {
        return (
            <div className="tc-tunggal">
                <div className="tc-slide aktif">
                    <IsiUlasan ulasan={ulasan[0]} />
                </div>
            </div>
        );
    }

    return (
        <div
            className="tc"
            role="region"
            aria-roledescription="carousel"
            aria-label="Ulasan pemain"
            onMouseEnter={() => setJeda(true)}
            onMouseLeave={() => setJeda(false)}
            onFocus={() => setJeda(true)}
            onBlur={() => setJeda(false)}
        >
            <div
                className="tc-viewport"
                ref={viewport}
                tabIndex={0}
                onKeyDown={(event) => {
                    if (event.key === 'ArrowRight') {
                        event.preventDefault();
                        geser(1);
                    } else if (event.key === 'ArrowLeft') {
                        event.preventDefault();
                        geser(-1);
                    }
                }}
            >
                <div className="tc-track" ref={track} aria-live="polite">
                    {daftar.map((item, i) => (
                        <div
                            key={`${item.id}-${i}`}
                            className="tc-slide"
                            aria-roledescription="slide"
                            onClick={() => i !== pos.current && geser(i - pos.current)}
                        >
                            <IsiUlasan ulasan={item} />
                        </div>
                    ))}
                </div>
            </div>
            <div className="tc-nav">
                <button type="button" className="tc-btn" aria-label="Ulasan sebelumnya" onClick={() => geser(-1)}>
                    <ChevronLeft size={20} aria-hidden="true" />
                </button>
                <div className="tc-dots">
                    {ulasan.map((item, i) => (
                        <button key={item.id} type="button" className="tc-dot" aria-label={`Ulasan ${i + 1}`} aria-current={i === aktif} onClick={() => keAsli(i)} />
                    ))}
                </div>
                <button type="button" className="tc-btn" aria-label="Ulasan berikutnya" onClick={() => geser(1)}>
                    <ChevronRight size={20} aria-hidden="true" />
                </button>
            </div>
        </div>
    );
}
