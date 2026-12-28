import type { Page } from '@inertiajs/core';
import { router } from '@inertiajs/react';
import type { ComponentType, ReactNode } from 'react';
import { Component, useCallback, useEffect, useRef, useState } from 'react';
import '../../../../fuzio/css/gd-chatbot.css';
import { waLink } from '../../../data/greendeahan';
import type { BatasChat } from './useChatbot';

/**
 * The only pages with the chat. New pages stay without it until listed here;
 * /daftar in particular shares this React entry and opens on any domain.
 */
const HALAMAN = [
    /^\/$/,
    /^\/(tentang-kami|bangun-lapangan|perawatan|upgrade-lapangan|sistem-booking|galeri|kontak)$/,
    /^\/(blog|toko)(\/[^/]+)?$/,
];

const KUNCI_BUKA = 'gd-chatbot-buka';

/**
 * Most links on the site reload the page. A popup the visitor left open comes
 * back on the next page, on desktop only: on a phone it would cover the page.
 */
function dibiarkanTerbuka(): boolean {
    try {
        return window.sessionStorage.getItem(KUNCI_BUKA) === '1' && window.matchMedia('(min-width: 768px)').matches;
    } catch {
        return false;
    }
}

function ingatBuka(terbuka: boolean): void {
    try {
        if (terbuka) window.sessionStorage.setItem(KUNCI_BUKA, '1');
        else window.sessionStorage.removeItem(KUNCI_BUKA);
    } catch {
        // Penyimpanan diblokir: popup hanya tidak dibuka lagi di halaman berikutnya.
    }
}

const muatPanel = () => import('./ChatbotPanel');

type Panel = Awaited<ReturnType<typeof muatPanel>>['default'];

/** A bug in the chat must never take down the page, which shares this React root. */
class PenahanGalat extends Component<{ children: ReactNode }, { rusak: boolean }> {
    state = { rusak: false };

    static getDerivedStateFromError() {
        return { rusak: true };
    }

    render() {
        return this.state.rusak ? null : this.props.children;
    }
}

function batasUntuk(halaman: Page): BatasChat | null {
    const path = halaman.url.split(/[?#]/)[0].replace(/\/+$/, '') || '/';
    const batas = (halaman.props as { chatbot?: BatasChat | null }).chatbot ?? null;

    return HALAMAN.some((pola) => pola.test(path)) ? batas : null;
}

function TombolChatbot({ batas }: { batas: BatasChat }) {
    const [terbuka, setTerbuka] = useState(false);
    const [Panel, setPanel] = useState<ComponentType<Parameters<Panel>[0]> | null>(null);
    const [gagalMuat, setGagalMuat] = useState(false);
    const tombol = useRef<HTMLButtonElement>(null);
    /** False when the popup comes back by itself: it must not take the keyboard focus. */
    const [ambilFokus, setAmbilFokus] = useState(true);

    const tutup = useCallback(() => {
        setTerbuka(false);
        ingatBuka(false);
    }, []);

    const buka = useCallback((fokus: boolean) => {
        setAmbilFokus(fokus);
        setTerbuka(true);
        setGagalMuat(false);
        muatPanel()
            .then((modul) => {
                setPanel(() => modul.default);
                ingatBuka(true);
            })
            .catch(() => {
                setTerbuka(false);
                setGagalMuat(fokus);
            });
    }, []);

    useEffect(() => {
        if (dibiarkanTerbuka()) buka(false);
    }, [buka]);

    const panelTerbuka = terbuka && Panel !== null;

    useEffect(() => {
        document.body.classList.toggle('gd-chat-buka', panelTerbuka);

        return () => document.body.classList.remove('gd-chat-buka');
    }, [panelTerbuka]);

    return (
        <>
            {panelTerbuka && <Panel batas={batas} ambilFokus={ambilFokus} onTutup={tutup} tombol={tombol} />}
            {gagalMuat && (
                <p className="gd-chat-gagal" role="alert">
                    Chat belum bisa dibuka. Periksa koneksi internet lalu muat ulang halaman, atau{' '}
                    <a href={waLink('Halo Green Deahan, saya ingin bertanya soal lapangan olahraga.')} target="_blank" rel="noopener noreferrer">
                        chat lewat WhatsApp
                    </a>
                    .
                </p>
            )}
            <button
                ref={tombol}
                type="button"
                className="gd-chat-tombol"
                aria-label={panelTerbuka ? 'Tutup chat' : 'Buka chat dengan Asisten Green Deahan'}
                aria-expanded={panelTerbuka}
                aria-controls={panelTerbuka ? 'gd-chat-panel' : undefined}
                aria-busy={terbuka && !Panel}
                onClick={() => (terbuka ? tutup() : buka(true))}
            >
                <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    {panelTerbuka ? (
                        <path d="M6 9l6 6 6-6" />
                    ) : (
                        <>
                            {/* Robot dengan headset: bando, penutup telinga, kepala, mikrofon. */}
                            <path d="M4.4 12v-1.4a7.6 7.6 0 0 1 15.2 0V12M12 3V1.5" />
                            <rect x="2.6" y="10.8" width="3.2" height="5.4" rx="1.4" fill="currentColor" stroke="none" />
                            <rect x="18.2" y="10.8" width="3.2" height="5.4" rx="1.4" fill="currentColor" stroke="none" />
                            <rect x="6.7" y="7.2" width="10.6" height="10" rx="3.2" fill="currentColor" stroke="none" />
                            <circle cx="9.9" cy="11.3" r="1.25" fill="#feb046" stroke="none" />
                            <circle cx="14.1" cy="11.3" r="1.25" fill="#feb046" stroke="none" />
                            <path d="M10.2 14.2c1.1.9 2.5.9 3.6 0" stroke="#feb046" strokeWidth="1.2" />
                            <path d="M19.8 16.2v1a3.2 3.2 0 0 1-3.2 3.2h-3" strokeWidth="1.5" />
                            <circle cx="12.7" cy="20.4" r="1.4" fill="currentColor" stroke="none" />
                        </>
                    )}
                </svg>
            </button>
        </>
    );
}

/**
 * AI chat for the corporate site and shop, mounted once beside the Inertia app
 * (resources/js/inertia.tsx) so it survives page changes. It sits outside
 * <App>, so the current page comes from the router instead of usePage().
 */
export default function Chatbot({ halamanAwal }: { halamanAwal: Page }) {
    const [batas, setBatas] = useState(() => batasUntuk(halamanAwal));

    useEffect(() => router.on('navigate', (event) => setBatas(batasUntuk(event.detail.page))), []);

    return batas ? (
        <PenahanGalat>
            <TombolChatbot batas={batas} />
        </PenahanGalat>
    ) : null;
}
