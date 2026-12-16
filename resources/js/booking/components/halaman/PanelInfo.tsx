import { useEffect, useRef } from 'react';
import type { Dokumen } from '../../lib/types';

export type JenisDokumen = 'syarat' | 'pembatalan';

const JUDUL: Record<JenisDokumen, string> = {
    syarat: 'Syarat dan Ketentuan',
    pembatalan: 'Kebijakan Pembatalan',
};

interface Props {
    dokumen: Dokumen;
    jenis: JenisDokumen | null;
    onPilih: (jenis: JenisDokumen) => void;
    onTutup: () => void;
}

/**
 * Terms and cancellation policy in a drawer, so visitors read them without
 * leaving the booking page. The text is written by the tenant in
 * Pengaturan and shown as plain text with its line breaks.
 */
export default function PanelInfo({ dokumen, jenis, onPilih, onTutup }: Props) {
    const tombolTutup = useRef<HTMLButtonElement>(null);
    const badan = useRef<HTMLDivElement>(null);
    const tersedia = (Object.keys(JUDUL) as JenisDokumen[]).filter((kunci) => Boolean(dokumen[kunci]));
    const terbuka = jenis !== null;
    const aktif = jenis ?? tersedia[0] ?? 'syarat';

    useEffect(() => {
        if (terbuka) {
            tombolTutup.current?.focus({ preventScroll: true });
        }
    }, [terbuka]);

    useEffect(() => {
        badan.current?.scrollTo({ top: 0 });
    }, [aktif]);

    return (
        <div className={`bk-overlay info-overlay${terbuka ? ' open' : ''}`} aria-hidden={!terbuka} inert={!terbuka} onClick={(event) => event.target === event.currentTarget && onTutup()}>
            <div className="bk-modal" role="dialog" aria-modal="true" aria-labelledby="infoJudul">
                <button ref={tombolTutup} className="bk-close" type="button" aria-label="Tutup" onClick={onTutup}>
                    &times;
                </button>
                <div className="info-head">
                    <h2 id="infoJudul">{JUDUL[aktif]}</h2>
                    {tersedia.length > 1 && (
                        <div className="info-tabs" role="tablist" aria-label="Pilih dokumen">
                            {tersedia.map((kunci, i) => (
                                <button
                                    key={kunci}
                                    type="button"
                                    role="tab"
                                    className="info-tab"
                                    id={`tab-${kunci}`}
                                    aria-controls="infoDok"
                                    aria-selected={kunci === aktif}
                                    tabIndex={kunci === aktif ? 0 : -1}
                                    onClick={() => onPilih(kunci)}
                                    onKeyDown={(event) => {
                                        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
                                            return;
                                        }
                                        const berikut = tersedia[(i + (event.key === 'ArrowRight' ? 1 : -1) + tersedia.length) % tersedia.length];
                                        onPilih(berikut);
                                        document.getElementById(`tab-${berikut}`)?.focus();
                                    }}
                                >
                                    {JUDUL[kunci]}
                                </button>
                            ))}
                        </div>
                    )}
                </div>
                <div className="bk-body" ref={badan}>
                    <div className="info-doc" id="infoDok" role={tersedia.length > 1 ? 'tabpanel' : undefined} aria-labelledby={tersedia.length > 1 ? `tab-${aktif}` : undefined}>
                        {dokumen[aktif]}
                    </div>
                </div>
                <div className="bk-foot info-foot">
                    <button type="button" className="btn btn-aksen" onClick={onTutup}>
                        Saya mengerti
                    </button>
                </div>
            </div>
        </div>
    );
}
