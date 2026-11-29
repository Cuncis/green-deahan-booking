import { type RefObject, useEffect, useRef, useState } from 'react';
import GaleriModal from './GaleriModal';
import WhatsAppIcon from '../elements/WhatsAppIcon';
import type { GaleriItem, GaleriKategori } from '../../../data/galeri';
import { waLink } from '../../../data/greendeahan';

/** Fills its tile, like next/image `fill` with object-fit cover. */
const tileImageStyle = { position: 'absolute', inset: 0, width: '100%', height: '100%', objectFit: 'cover' } as const;

/**
 * Replaces the native scrollbar of the horizontal category filter (phones).
 * Writes the scroll state onto the wrapper instead of React state, so
 * swiping never re-renders the photo grid: data-luber (row overflows),
 * data-kiri / data-kanan (more chips on that side, for the edge fades),
 * and --rasio / --posisi for the progress pill.
 */
function useScrollIndicator(wrapRef: RefObject<HTMLDivElement | null>): void {
    useEffect(() => {
        const wrap = wrapRef.current;
        const scroller = wrap?.querySelector<HTMLElement>('.galeri-filter');

        if (!wrap || !scroller) {
            return;
        }

        let frame = 0;

        const update = () => {
            frame = 0;
            const maxScroll = scroller.scrollWidth - scroller.clientWidth;
            const overflows = maxScroll > 1;

            wrap.toggleAttribute('data-luber', overflows);
            wrap.toggleAttribute('data-kiri', overflows && scroller.scrollLeft > 4);
            wrap.toggleAttribute('data-kanan', overflows && scroller.scrollLeft < maxScroll - 4);
            wrap.style.setProperty('--rasio', overflows ? String(scroller.clientWidth / scroller.scrollWidth) : '1');
            wrap.style.setProperty('--posisi', overflows ? String(scroller.scrollLeft / maxScroll) : '0');
        };

        const schedule = () => {
            if (!frame) {
                frame = requestAnimationFrame(update);
            }
        };

        // Mouse support: with the scrollbar hidden a mouse has nothing to
        // grab, so the row can be dragged and the vertical wheel scrolls it
        // sideways. Touch keeps the browser's native swipe.
        let drag: { startX: number; startScroll: number; moved: boolean } | null = null;
        let suppressClick = false;

        // data-mouse shows the arrow buttons and turns off snapping (which
        // fights wheel and drag). Set up front for devices with a fine
        // pointer, and as soon as a mouse is actually used on the row.
        const markMouse = () => wrap.setAttribute('data-mouse', '');

        if (window.matchMedia('(any-pointer: fine)').matches) {
            markMouse();
        }

        const onWrapPointerMove = (event: PointerEvent) => {
            if (event.pointerType === 'mouse') {
                markMouse();
            }
        };

        const onPointerDown = (event: PointerEvent) => {
            if (event.pointerType !== 'mouse' || event.button !== 0 || !wrap.hasAttribute('data-luber')) {
                return;
            }

            drag = { startX: event.clientX, startScroll: scroller.scrollLeft, moved: false };
        };

        const onPointerMove = (event: PointerEvent) => {
            if (!drag) {
                return;
            }

            const distance = event.clientX - drag.startX;

            if (!drag.moved && Math.abs(distance) > 5) {
                drag.moved = true;
                scroller.classList.add('is-dragging');
                scroller.setPointerCapture(event.pointerId);
            }

            if (drag.moved) {
                scroller.scrollLeft = drag.startScroll - distance;
            }
        };

        const onPointerUp = () => {
            if (drag?.moved) {
                // a drag that ends on a chip must not also select it
                suppressClick = true;
                setTimeout(() => (suppressClick = false), 0);
            }

            drag = null;
            scroller.classList.remove('is-dragging');
        };

        const onClickCapture = (event: MouseEvent) => {
            if (suppressClick) {
                event.preventDefault();
                event.stopPropagation();
                suppressClick = false;
            }
        };

        const onWheel = (event: WheelEvent) => {
            // trackpads already scroll sideways natively
            if (!wrap.hasAttribute('data-luber') || Math.abs(event.deltaX) >= Math.abs(event.deltaY)) {
                return;
            }

            const maxScroll = scroller.scrollWidth - scroller.clientWidth;
            const atStart = event.deltaY < 0 && scroller.scrollLeft <= 0;
            const atEnd = event.deltaY > 0 && scroller.scrollLeft >= maxScroll - 1;

            // at either end, let the wheel scroll the page as usual
            if (atStart || atEnd) {
                return;
            }

            event.preventDefault();
            markMouse();
            scroller.scrollLeft += event.deltaY;
        };

        update();
        wrap.addEventListener('pointermove', onWrapPointerMove);
        scroller.addEventListener('scroll', schedule, { passive: true });
        scroller.addEventListener('pointerdown', onPointerDown);
        scroller.addEventListener('pointermove', onPointerMove);
        scroller.addEventListener('pointerup', onPointerUp);
        scroller.addEventListener('pointercancel', onPointerUp);
        scroller.addEventListener('click', onClickCapture, true);
        scroller.addEventListener('wheel', onWheel, { passive: false });
        const observer = new ResizeObserver(schedule);
        observer.observe(scroller);

        return () => {
            cancelAnimationFrame(frame);
            wrap.removeEventListener('pointermove', onWrapPointerMove);
            scroller.removeEventListener('scroll', schedule);
            scroller.removeEventListener('pointerdown', onPointerDown);
            scroller.removeEventListener('pointermove', onPointerMove);
            scroller.removeEventListener('pointerup', onPointerUp);
            scroller.removeEventListener('pointercancel', onPointerUp);
            scroller.removeEventListener('click', onClickCapture, true);
            scroller.removeEventListener('wheel', onWheel);
            observer.disconnect();
        };
    }, [wrapRef]);
}

/** Scrolls the category filter by most of its visible width (arrow buttons). */
function scrollFilter(wrap: HTMLDivElement | null, direction: -1 | 1): void {
    const scroller = wrap?.querySelector<HTMLElement>('.galeri-filter');

    scroller?.scrollBy({ left: direction * scroller.clientWidth * 0.7, behavior: 'smooth' });
}

function ChevronIcon({ direction }: { direction: 'kiri' | 'kanan' }) {
    return (
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" focusable="false">
            <path d={direction === 'kiri' ? 'M15 18l-6-6 6-6' : 'M9 18l6-6-6-6'} />
        </svg>
    );
}

/**
 * Port of the Fuzio clone's gallery (features/galeri/GaleriSec.tsx): category
 * filter with counts, photo grid with big tiles and hover captions. Clicking a
 * photo opens the project popup (GaleriModal). Styles: brand-greendeahan.css section 21.
 */
export default function GaleriSec({ kategori, items }: { kategori: GaleriKategori[]; items: GaleriItem[] }) {
    const [filter, setFilter] = useState('semua');
    const [index, setIndex] = useState(-1);
    const filterWrapRef = useRef<HTMLDivElement>(null);

    useScrollIndicator(filterWrapRef);

    const shown = filter === 'semua' ? items : items.filter((item) => item.kategori === filter);
    const count = (id: string) => (id === 'semua' ? items.length : items.filter((item) => item.kategori === id).length);

    return (
        <section className="gallery-masionary galeri-sec sec-padding">
            <div className="container">
                <div className="galeri-filter-wrap" ref={filterWrapRef}>
                    <div className="galeri-filter-baris">
                        <button type="button" className="galeri-filter-panah is-kiri" aria-label="Geser kategori ke kiri" onClick={() => scrollFilter(filterWrapRef.current, -1)}>
                            <ChevronIcon direction="kiri" />
                        </button>
                        <button type="button" className="galeri-filter-panah is-kanan" aria-label="Geser kategori ke kanan" onClick={() => scrollFilter(filterWrapRef.current, 1)}>
                            <ChevronIcon direction="kanan" />
                        </button>
                        <div className="galeri-filter" role="group" aria-label="Filter kategori proyek">
                            {kategori.map((tab) => (
                                <button
                                    key={tab.id}
                                    type="button"
                                    className={filter === tab.id ? 'active' : ''}
                                    aria-pressed={filter === tab.id}
                                    onClick={(event) => {
                                        setFilter(tab.id);
                                        event.currentTarget.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                                    }}
                                >
                                    {tab.label} <span className="count">{count(tab.id)}</span>
                                </button>
                            ))}
                        </div>
                    </div>
                    <div className="galeri-filter-indikator" aria-hidden="true">
                        <span />
                    </div>
                </div>

                {shown.length === 0 ? (
                    <p className="text-center py-5">Belum ada foto untuk kategori ini.</p>
                ) : (
                    // key: replay the fade-in when the filter changes
                    <div className="galeri-grid" key={filter}>
                        {shown.map((item, itemIndex) => (
                            <button
                                key={item.id}
                                type="button"
                                className={`galeri-item${item.besar ? ' is-big' : ''}`}
                                style={{ animationDelay: `${Math.min(itemIndex, 8) * 50}ms` }}
                                onClick={() => setIndex(itemIndex)}
                                aria-label={`Lihat foto: ${item.judul}, ${item.kota}`}
                            >
                                <img src={item.foto} alt={item.judul} loading="lazy" style={tileImageStyle} />
                                <span className="galeri-overlay" aria-hidden="true">
                                    <i className="feather-icon icon-maximize-2" />
                                    <strong>{item.judul}</strong>
                                    <span>
                                        {item.kota} · {item.material}
                                    </span>
                                </span>
                            </button>
                        ))}
                    </div>
                )}

                <div className="galeri-cta text-center">
                    <p>Tertarik membangun lapangan seperti ini?</p>
                    <a href={waLink('Halo Green Deahan, saya lihat galeri proyek dan ingin konsultasi pembuatan lapangan.')} target="_blank" rel="noopener noreferrer" className="btn btn-primary btn-whatsapp">
                        <WhatsAppIcon className="me-2" />
                        Minta Penawaran
                    </a>
                </div>
            </div>

            {index >= 0 && <GaleriModal items={shown} kategori={kategori} index={index} onIndex={setIndex} onClose={() => setIndex(-1)} />}
        </section>
    );
}
