import { Eye, LoaderCircle } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { LANGKAH, langkahMasihKosong, type IsianContoh, type KunciLangkah, type PesanContoh } from '../../../booking/lib/contoh';
import { cn } from '../../lib/utils';
import { Sheet, SheetContent, SheetDescription, SheetTitle, SheetTrigger } from '../ui/sheet';

/** The iframe starts loading after the slide-in, so the animation stays smooth. */
const LAMA_GESER = 500;

interface PanelContohProps {
    url: string;
    /** Title of the settings section. */
    judul: string;
    /** Parts of the booking page this section fills, shown one at a time. */
    langkah: KunciLangkah[];
    lokasiId: number | null;
    isian: IsianContoh;
}

/**
 * Button for one settings section. Opens a right-hand panel with the booking
 * page, where only the part filled by that section is sharp.
 */
export default function PanelContoh({ url, judul, langkah, lokasiId, isian }: PanelContohProps) {
    const [buka, setBuka] = useState(false);
    const [muat, setMuat] = useState(false);
    const [siap, setSiap] = useState(false);
    const [aktif, setAktif] = useState<KunciLangkah>(langkah[0]);
    const bingkai = useRef<HTMLIFrameElement>(null);
    const isianTerbaru = useRef(isian);
    isianTerbaru.current = isian;

    const kirim = (pesan: PesanContoh) => bingkai.current?.contentWindow?.postMessage(pesan, window.location.origin);

    useEffect(() => {
        if (!buka) {
            return;
        }
        const terima = (event: MessageEvent<PesanContoh>) => {
            if (event.origin !== window.location.origin || !bingkai.current || event.source !== bingkai.current.contentWindow) {
                return;
            }
            if (event.data?.jenis === 'contoh-siap') {
                kirim({ jenis: 'contoh-isian', isian: isianTerbaru.current });
                setSiap(true);
            } else if (event.data?.jenis === 'contoh-tutup') {
                setBuka(false);
            }
        };
        window.addEventListener('message', terima);
        const tunda = setTimeout(() => setMuat(true), LAMA_GESER);

        return () => {
            window.removeEventListener('message', terima);
            clearTimeout(tunda);
            setMuat(false);
            setSiap(false);
        };
    }, [buka]);

    useEffect(() => {
        if (siap) {
            kirim({ jenis: 'contoh-sorot', sorotan: { langkah: aktif, lokasiId } });
        }
    }, [siap, aktif, lokasiId]);

    const ubahBuka = (nilai: boolean) => {
        setBuka(nilai);
        if (nilai) {
            setAktif(langkah[0]);
        }
    };

    return (
        <Sheet open={buka} onOpenChange={ubahBuka}>
            <SheetTrigger
                type="button"
                className="-ml-2 inline-flex min-h-9 items-center gap-1.5 rounded-[5px] px-2 text-xs font-semibold text-primary transition-colors hover:bg-primary-pale focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                aria-label={`Lihat contoh ${judul}`}
            >
                <Eye className="size-4" aria-hidden="true" />
                Lihat contoh
            </SheetTrigger>
            <SheetContent
                side="right"
                className="w-full bg-card ease-[cubic-bezier(0.22,1,0.36,1)] data-[state=closed]:duration-300 data-[state=open]:duration-500 motion-reduce:!animate-none sm:w-[92vw] sm:max-w-[1180px]"
                tutupClassName="text-ink hover:bg-accent"
            >
                <div className="shrink-0 space-y-3 border-b border-border px-5 py-4">
                    <div className="pr-12">
                        <SheetTitle className="text-ink">Contoh: {judul}</SheetTitle>
                        <SheetDescription className="mt-1 leading-relaxed text-muted-foreground">
                            {langkahMasihKosong(aktif, isian, lokasiId)
                                ? 'Bagian yang jelas masih memakai contoh karena belum kamu isi lengkap.'
                                : 'Bagian yang jelas memakai isian kamu. Begini tampilannya di halaman booking.'}
                        </SheetDescription>
                    </div>
                    <div className="flex flex-wrap gap-2" role="group" aria-label="Bagian yang ditampilkan">
                        {langkah.map((kunci) => (
                            <button
                                key={kunci}
                                type="button"
                                aria-pressed={kunci === aktif}
                                onClick={() => setAktif(kunci)}
                                className={cn(
                                    'min-h-9 rounded-full border px-3.5 text-xs font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                    kunci === aktif ? 'border-primary bg-primary text-primary-foreground' : 'border-border text-ink-mid hover:border-primary hover:text-primary',
                                )}
                            >
                                {LANGKAH[kunci].label}
                            </button>
                        ))}
                    </div>
                </div>
                <div className="relative min-h-0 flex-1 bg-[#121212]">
                    {!siap && (
                        <p className="absolute inset-0 flex items-center justify-center gap-2 text-sm text-[#F5F5F5]" role="status">
                            <LoaderCircle className="size-5 animate-spin" aria-hidden="true" />
                            Memuat contoh...
                        </p>
                    )}
                    {muat && (
                        <iframe
                            ref={bingkai}
                            src={url}
                            title={`Contoh halaman booking, bagian ${judul}`}
                            className={cn('size-full border-0 transition-opacity duration-300', siap ? 'opacity-100' : 'opacity-0')}
                        />
                    )}
                </div>
            </SheetContent>
        </Sheet>
    );
}
