import IsiLogo from '../../booking/components/halaman/IsiLogo';
import { variabelAksenGelap } from '../../booking/lib/aksen';
import { cn } from '../lib/utils';

interface UbinLogoProps {
    url: string | null;
    simbol: boolean;
    nama: string;
    /** Brand color (Pengaturan > Warna utama). */
    warna: string;
    className?: string;
}

/** The tenant's logo tile, drawn the same way as on the public booking page. Decorative: the name is always next to it. */
export default function UbinLogo({ url, simbol, nama, warna, className }: UbinLogoProps) {
    return (
        <span
            className={cn(
                'grid shrink-0 place-items-center overflow-hidden rounded-xl bg-[--aksen] font-extrabold text-[--aksen-teks] [&_img]:size-full [&_img]:object-cover',
                className,
            )}
            style={variabelAksenGelap(warna)}
            aria-hidden="true"
        >
            <IsiLogo url={url} simbol={simbol} nama={nama} />
        </span>
    );
}
