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

    // Moves the scroll-to-top button out of the way (gd-chatbot.css).
    useEffect(() => {
        document.body.classList.add('gd-chat-tampil');

        return () => document.body.classList.remove('gd-chat-tampil');
    }, []);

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
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    {panelTerbuka ? (
                        <path d="M6 9l6 6 6-6" />
                    ) : (
                        <>
                            <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.8-.9L3 20.5l1.6-4.6A8.4 8.4 0 1 1 21 11.5Z" />
                            <path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" strokeWidth="2.4" />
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
