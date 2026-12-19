import { Link } from '@inertiajs/react';
import { ArrowRight, type LucideIcon } from 'lucide-react';
import { angka } from '../../lib/format';
import { cn } from '../../lib/utils';
import { Card } from '../ui/card';

interface Progres {
    label: string;
    nilai: number;
    dari: number;
    warna: string;
}

/**
 * Superadmin statistic card in the Duralux style: icon, big number, title,
 * and a progress line (or a short note on a flat line).
 */
export default function KartuStatistik({
    ikon: Ikon,
    judul,
    nilai,
    href,
    keterangan,
    progres,
    sorot = false,
}: {
    ikon: LucideIcon;
    judul: string;
    nilai: number;
    href?: string;
    keterangan?: string;
    progres?: Progres;
    /** Number and icon in red when above zero (warnings). */
    sorot?: boolean;
}) {
    const persen = progres && progres.dari > 0 ? Math.round((progres.nilai / progres.dari) * 100) : 0;

    return (
        <Card className="flex h-full flex-col p-[25px]">
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 items-center gap-4">
                    <span
                        className={cn('flex size-12 shrink-0 items-center justify-center rounded-lg', sorot && nilai > 0 ? 'bg-danger-pale text-danger' : 'bg-cream-dark text-ink')}
                        aria-hidden="true"
                    >
                        <Ikon className="size-[18px]" strokeWidth={1.8} />
                    </span>
                    <div className="min-w-0">
                        <div className={cn('text-2xl font-bold leading-tight tabular-nums', sorot && nilai > 0 ? 'text-danger' : 'text-ink')}>{angka(nilai)}</div>
                        <h2 className="truncate text-[13px] font-semibold text-ink-mid">{judul}</h2>
                    </div>
                </div>
                {href && (
                    <Link href={href} className="-m-2 rounded-md p-2 text-ink-soft hover:bg-accent hover:text-ink" aria-label={`Buka ${judul}`}>
                        <ArrowRight className="size-4" />
                    </Link>
                )}
            </div>
            <div className="mt-auto pt-6">
                {progres ? (
                    <>
                        <div className="flex items-center justify-between gap-2 text-xs">
                            <span className="truncate font-medium text-ink-soft">{progres.label}</span>
                            <span className="shrink-0 text-ink">
                                {angka(progres.nilai)} dari {angka(progres.dari)} <span className="text-[11px] text-ink-soft">({persen}%)</span>
                            </span>
                        </div>
                        <div
                            className="mt-2 h-[3px] overflow-hidden rounded-full bg-cream-dark"
                            role="progressbar"
                            aria-valuenow={persen}
                            aria-valuemin={0}
                            aria-valuemax={100}
                            aria-label={progres.label}
                        >
                            <div className={`h-full rounded-full ${progres.warna}`} style={{ width: `${persen}%` }} />
                        </div>
                    </>
                ) : (
                    <>
                        <div className="text-xs font-medium text-ink-soft">{keterangan}</div>
                        <div className="mt-2 h-[3px] rounded-full bg-cream-dark" aria-hidden="true" />
                    </>
                )}
            </div>
        </Card>
    );
}
