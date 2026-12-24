import { useEffect, useMemo, useRef, useState, type MouseEvent } from 'react';
import { LANGKAH, lengkapiContoh, type IsianContoh, type KunciLangkah, type PesanContoh, type SorotanContoh } from '../lib/contoh';
import type { BookingProps } from '../lib/types';
import Booking from './Booking';

const kirimKeInduk = (pesan: PesanContoh) => window.parent.postMessage(pesan, window.location.origin);
const terlihat = (elemen: Element) => elemen.getClientRects().length > 0;

/**
 * Blur everything except the elements of this step. Walks up from each one
 * and marks the siblings on the way, so the parents themselves (and with
 * them the highlighted part) stay sharp.
 */
function sorot(akar: HTMLElement, langkah: KunciLangkah) {
    akar.querySelectorAll('[data-kabur], [data-sorot]').forEach((elemen) => {
        elemen.removeAttribute('data-kabur');
        elemen.removeAttribute('data-sorot');
    });

    const { selektor, ...lain } = LANGKAH[langkah];
    const sasaran = [...akar.querySelectorAll<HTMLElement>(selektor)].filter(terlihat);
    const jalur = new Set<Element>();
    sasaran.forEach((elemen) => {
        elemen.setAttribute('data-sorot', '');
        for (let induk: Element | null = elemen; induk && induk !== akar; induk = induk.parentElement) {
            jalur.add(induk);
        }
    });
    jalur.forEach((elemen) => {
        [...(elemen.parentElement?.children ?? [])].filter((saudara) => !jalur.has(saudara)).forEach((saudara) => saudara.setAttribute('data-kabur', ''));
    });

    const tujuan = 'gulir' in lain ? akar.querySelector(lain.gulir) : sasaran[0];
    // The documents open in a fixed drawer, there is nothing to scroll to.
    if (tujuan && !tujuan.closest('.bk-overlay')) {
        // Several parts at once (address and map): keep all of them in view.
        const kotak = ('gulir' in lain ? [tujuan] : sasaran).map((elemen) => elemen.getBoundingClientRect());
        const atas = Math.min(...kotak.map((item) => item.top));
        const tinggi = Math.max(...kotak.map((item) => item.bottom)) - atas;
        // Centred, but never with the top under the sticky header.
        const jarakAtas = Math.max(100, (window.innerHeight - tinggi) / 2);
        const halus = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: window.scrollY + atas - jarakAtas, behavior: halus ? 'smooth' : 'auto' });
    }
}

/**
 * Sample of the booking page, opened in an iframe from Pengaturan
 * (PanelContoh.tsx) to show where one setting appears. Empty settings are
 * filled with examples. It is only to look at: every click is ignored, so
 * nothing can be booked and made-up links never open.
 */
export default function Contoh(dasar: BookingProps) {
    const [isian, setIsian] = useState<IsianContoh | null>(null);
    const [sorotan, setSorotan] = useState<SorotanContoh | null>(null);
    const [urlLogoFile, setUrlLogoFile] = useState<string | null>(null);
    const akar = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const terima = (event: MessageEvent<PesanContoh>) => {
            if (event.origin !== window.location.origin || event.source !== window.parent) {
                return;
            }
            if (event.data?.jenis === 'contoh-isian') {
                setIsian(event.data.isian);
            } else if (event.data?.jenis === 'contoh-sorot') {
                setSorotan(event.data.sorotan);
            }
        };
        // Esc closes the panel, not the layers of the page inside it.
        const tekan = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                event.stopImmediatePropagation();
                kirimKeInduk({ jenis: 'contoh-tutup' });
            }
        };
        window.addEventListener('message', terima);
        window.addEventListener('keydown', tekan, true);
        kirimKeInduk({ jenis: 'contoh-siap' });

        return () => {
            window.removeEventListener('message', terima);
            window.removeEventListener('keydown', tekan, true);
        };
    }, []);

    const logoFile = isian?.logoFile ?? null;
    useEffect(() => {
        const url = logoFile ? URL.createObjectURL(logoFile) : null;
        setUrlLogoFile(url);

        return () => {
            if (url) {
                URL.revokeObjectURL(url);
            }
        };
    }, [logoFile]);

    const lokasiId = sorotan?.lokasiId ?? null;
    const langkah = sorotan?.langkah ?? null;
    const data = useMemo(() => lengkapiContoh(dasar, isian, urlLogoFile, lokasiId), [dasar, isian, urlLogoFile, lokasiId]);
    const contoh = useMemo(() => ({ dokumen: langkah === 'syarat' || langkah === 'pembatalan' ? langkah : null, lokasiId }), [langkah, lokasiId]);

    // After a short wait, so the drawer and the selected branch are already on the page.
    useEffect(() => {
        if (!isian || !langkah) {
            return;
        }
        const tunda = setTimeout(() => akar.current && sorot(akar.current, langkah), 80);

        return () => clearTimeout(tunda);
    }, [data, isian, langkah]);

    const tahan = (event: MouseEvent) => {
        event.preventDefault();
        event.stopPropagation();
    };

    // Wait for the form values, otherwise the page first shows examples the tenant already replaced.
    if (!isian && window.parent !== window) {
        return null;
    }

    return (
        <div ref={akar} className="contoh-sorot" onClickCapture={tahan}>
            <Booking {...data} contoh={contoh} />
        </div>
    );
}
