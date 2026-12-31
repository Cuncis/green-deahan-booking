import type { CSSProperties } from 'react';
import IsiLogo from '../../booking/components/halaman/IsiLogo';
import { cn } from '../lib/utils';

interface UbinLogoProps {
    url: string | null;
    simbol: boolean;
    nama: string;
    /** From gayaLogo(): the tenant's own logo color, or the theme color. */
    gaya: CSSProperties;
    className?: string;
}

/** The tenant's logo tile, drawn the same way as on the public booking page. Decorative: the name is always next to it. */
export default function UbinLogo({ url, simbol, nama, gaya, className }: UbinLogoProps) {
    return (
        <span
            className={cn(
                'grid shrink-0 place-items-center overflow-hidden rounded-xl bg-[--aksen] font-extrabold text-[--aksen-teks] [&_img]:size-full [&_img]:object-cover',
                className,
            )}
            style={gaya}
            aria-hidden="true"
        >
            <IsiLogo url={url} simbol={simbol} nama={nama} />
        </span>
    );
}
