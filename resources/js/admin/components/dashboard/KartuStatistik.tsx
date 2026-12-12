import type { LucideIcon } from 'lucide-react';
import { cn } from '../../lib/utils';
import { Card } from '../ui/card';

const NADA = {
    hijau: 'bg-green-pale text-green',
    amber: 'bg-amber-pale text-amber',
    emas: 'bg-gold-pale text-gold',
    netral: 'bg-cream-dark text-ink-mid',
} as const;

interface KartuStatistikProps {
    label: string;
    nilai: string;
    ikon: LucideIcon;
    nada?: keyof typeof NADA;
    /** One short line under the number. */
    petunjuk?: string;
    /** 0-100: draws a thin progress bar under the number. */
    persen?: number;
}

/** One headline number of the dashboard, with a tinted icon tile. */
export default function KartuStatistik({ label, nilai, ikon: Ikon, nada = 'hijau', petunjuk, persen }: KartuStatistikProps) {
    return (
        <Card className="p-4 md:p-5">
            <div className="flex items-start justify-between gap-3">
                <div className="min-w-0">
                    <div className="text-xs font-semibold text-muted-foreground">{label}</div>
                    <div className="mt-1.5 font-display text-2xl font-semibold leading-none md:text-3xl">{nilai}</div>
                </div>
                <span className={cn('flex size-10 shrink-0 items-center justify-center rounded-xl', NADA[nada])}>
                    <Ikon className="size-5" aria-hidden="true" />
                </span>
            </div>
            {persen !== undefined && (
                <div className="mt-3 h-1.5 overflow-hidden rounded-full bg-cream-dark" role="progressbar" aria-valuenow={persen} aria-valuemin={0} aria-valuemax={100} aria-label={label}>
                    <div className="h-full rounded-full bg-green" style={{ width: `${Math.min(100, Math.max(0, persen))}%` }} />
                </div>
            )}
            {petunjuk && <div className="mt-2 text-xs text-muted-foreground">{petunjuk}</div>}
        </Card>
    );
}
