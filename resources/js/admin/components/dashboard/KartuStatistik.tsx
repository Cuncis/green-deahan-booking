import type { LucideIcon } from 'lucide-react';
import { cn } from '../../lib/utils';
import { Card } from '../ui/card';

const NADA = {
    hijau: 'bg-primary-pale text-primary',
    amber: 'bg-amber-pale text-amber',
    emas: 'bg-gold-pale text-gold',
    netral: 'bg-cream-dark text-ink',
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
        <Card className="p-5 md:p-[25px]">
            <div className="flex items-start justify-between gap-3">
                <div className="min-w-0">
                    <div className="text-[13px] font-semibold text-ink-mid">{label}</div>
                    <div className="mt-2 text-2xl font-bold leading-none text-ink tabular-nums">{nilai}</div>
                </div>
                <span className={cn('flex size-12 shrink-0 items-center justify-center rounded-lg', NADA[nada])}>
                    <Ikon className="size-[18px]" strokeWidth={1.8} aria-hidden="true" />
                </span>
            </div>
            {persen !== undefined && (
                <div className="mt-4 h-[3px] overflow-hidden rounded-full bg-cream-dark" role="progressbar" aria-valuenow={persen} aria-valuemin={0} aria-valuemax={100} aria-label={label}>
                    <div className="h-full rounded-full bg-primary" style={{ width: `${Math.min(100, Math.max(0, persen))}%` }} />
                </div>
            )}
            {petunjuk && <div className="mt-2 text-xs text-muted-foreground">{petunjuk}</div>}
        </Card>
    );
}
