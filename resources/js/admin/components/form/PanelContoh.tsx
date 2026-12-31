import { CircleCheck, Eye, Info, LoaderCircle } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { LANGKAH, langkahMasihKosong, type IsianContoh, type KunciLangkah, type PesanContoh } from '../../../booking/lib/contoh';
import { temaHalaman } from '../../../booking/lib/tema';
import { cn } from '../../lib/utils';
import { Button } from '../ui/button';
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

    const tema = temaHalaman(isian.tema);
    const masihKosong = langkahMasihKosong(aktif, isian, lokasiId);
    const keterangan = masihKosong
        ? 'Belum kamu isi lengkap, jadi yang tampil masih contoh.'
        : aktif === 'warna'
          ? 'Tema ini dipakai di seluruh halaman.'
          : 'Ini isian kamu. Bagian lain sengaja diburamkan.';

    return (
        <Sheet open={buka} onOpenChange={ubahBuka}>
            <SheetTrigger asChild>
                <Button type="button" variant="outline" size="sm" aria-label={`Lihat contoh ${judul}`}>
                    <Eye aria-hidden="true" />
                    Lihat contoh
                </Button>
            </SheetTrigger>
            <SheetContent
                side="right"
                className="w-full bg-card ease-[cubic-bezier(0.22,1,0.36,1)] data-[state=closed]:duration-300 data-[state=open]:duration-500 motion-reduce:!animate-none sm:w-[92vw] sm:max-w-[1180px]"
                tutupClassName="text-ink hover:bg-accent"
            >
                <div className="shrink-0 border-b border-border">
                    <div className="px-5 py-4 pr-16">
                        <p className="text-xs font-medium text-muted-foreground">Contoh halaman booking</p>
                        <SheetTitle className="mt-0.5 text-ink">{judul}</SheetTitle>
                    </div>
                    <div className="flex flex-col gap-3 border-t border-border bg-muted px-5 py-3 md:flex-row md:items-center md:justify-between md:gap-6">
                        <div className="flex flex-wrap gap-2" role="group" aria-label="Bagian yang ditampilkan">
                            {langkah.map((kunci) => (
                                <Button key={kunci} type="button" size="sm" variant={kunci === aktif ? 'default' : 'outline'} aria-pressed={kunci === aktif} onClick={() => setAktif(kunci)}>
                                    {LANGKAH[kunci].label}
                                </Button>
                            ))}
                        </div>
                        <SheetDescription className="flex items-start gap-2 text-[13px] leading-5 text-ink-mid" aria-live="polite">
                            {masihKosong ? (
                                <Info className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                            ) : (
                                <CircleCheck className="mt-0.5 size-4 shrink-0 text-primary" aria-hidden="true" />
                            )}
                            {keterangan}
                        </SheetDescription>
                    </div>
                </div>
                <div className="relative min-h-0 flex-1" style={{ backgroundColor: tema?.latar ?? '#121212', color: tema?.teks ?? '#F5F5F5' }}>
                    {!siap && (
                        <p className="absolute inset-0 flex items-center justify-center gap-2 text-sm" role="status">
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
