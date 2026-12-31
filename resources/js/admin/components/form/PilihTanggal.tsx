import { CalendarDays, ChevronLeft, ChevronRight, X } from 'lucide-react';
import { useEffect, useId, useRef, useState, type KeyboardEvent } from 'react';
import { cn } from '../../lib/utils';

const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const HARI = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
const HARI_PANJANG = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

interface Tanggal {
    tahun: number;
    bulan: number; // 0-11
    hari: number;
}

/** "2026-12-20" -> parts, without going through Date parsing (which would apply UTC). */
function urai(nilai: string | null): Tanggal | null {
    const cocok = nilai?.match(/^(\d{4})-(\d{2})-(\d{2})$/);

    return cocok ? { tahun: Number(cocok[1]), bulan: Number(cocok[2]) - 1, hari: Number(cocok[3]) } : null;
}

function keTeks({ tahun, bulan, hari }: Tanggal): string {
    return `${tahun}-${String(bulan + 1).padStart(2, '0')}-${String(hari).padStart(2, '0')}`;
}

function hariIni(): Tanggal {
    // The app runs on WIB; the admin's device may not.
    const [tahun, bulan, hari] = new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Jakarta' }).format(new Date()).split('-').map(Number);

    return { tahun, bulan: bulan - 1, hari };
}

/** Normalises overflow (e.g. day 0 or day 32) through Date in local time. */
function geser({ tahun, bulan, hari }: Tanggal, tambahHari = 0, tambahBulan = 0): Tanggal {
    const d = new Date(tahun, bulan + tambahBulan, 1);
    const akhirBulan = new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate();
    const hasil = new Date(d.getFullYear(), d.getMonth(), Math.min(hari, akhirBulan) + tambahHari);

    return { tahun: hasil.getFullYear(), bulan: hasil.getMonth(), hari: hasil.getDate() };
}

const sama = (a: Tanggal | null, b: Tanggal | null) => Boolean(a && b && a.tahun === b.tahun && a.bulan === b.bulan && a.hari === b.hari);

/** Field label, short enough for a half-width column on phones: "Sab, 20 Des 2026". */
function labelPendek({ tahun, bulan, hari }: Tanggal): string {
    return `${HARI_PANJANG[new Date(tahun, bulan, hari).getDay()].slice(0, 3)}, ${hari} ${BULAN[bulan].slice(0, 3)} ${tahun}`;
}

function labelPanjang({ tahun, bulan, hari }: Tanggal): string {
    return `${HARI_PANJANG[new Date(tahun, bulan, hari).getDay()]}, ${hari} ${BULAN[bulan]} ${tahun}`;
}

/** 42 days (6 weeks, Monday first) covering the month of `acuan`. */
function isiKalender(acuan: Tanggal): Tanggal[] {
    const pertama = new Date(acuan.tahun, acuan.bulan, 1);
    const mundur = (pertama.getDay() + 6) % 7;

    return Array.from({ length: 42 }, (_, i) => {
        const d = new Date(acuan.tahun, acuan.bulan, 1 - mundur + i);

        return { tahun: d.getFullYear(), bulan: d.getMonth(), hari: d.getDate() };
    });
}

interface PilihTanggalProps {
    id?: string;
    /** "YYYY-MM-DD" or null. */
    value: string | null;
    onChange: (nilai: string | null) => void;
    placeholder?: string;
    className?: string;
    /** Required field: no clear button, no "Semua tanggal" option. */
    wajib?: boolean;
    /** Earliest allowed date ("YYYY-MM-DD"), e.g. an end date that cannot precede its start. */
    min?: string | null;
    /**
     * Open the calendar in the page flow under the field instead of floating.
     * Use inside dialogs: their scroll box would clip a floating panel.
     */
    menyatu?: boolean;
}

/**
 * Date field with a styled month calendar (replaces the browser's own date
 * picker, which cannot be styled). Keyboard: arrows move a day/week,
 * PageUp/PageDown change month, Home/End jump within the week, Enter picks,
 * Escape closes.
 */
export default function PilihTanggal({ id, value, onChange, placeholder, className, wajib = false, min = null, menyatu = false }: PilihTanggalProps) {
    const terpilih = urai(value);
    const batasAwal = urai(min);
    const sebelumBatas = (t: Tanggal) => Boolean(batasAwal && keTeks(t) < keTeks(batasAwal));
    const teksKosong = placeholder ?? (wajib ? 'Pilih tanggal' : 'Semua tanggal');
    const [buka, setBuka] = useState(false);
    const [fokus, setFokus] = useState<Tanggal>(() => terpilih ?? hariIni());
    const wadah = useRef<HTMLDivElement>(null);
    const tombol = useRef<HTMLButtonElement>(null);
    const grid = useRef<HTMLDivElement>(null);
    const judulId = useId();
    const sekarang = hariIni();

    const tutup = (kembalikanFokus = true) => {
        setBuka(false);
        if (kembalikanFokus) {
            tombol.current?.focus();
        }
    };

    const pilih = (tanggal: Tanggal | null) => {
        onChange(tanggal ? keTeks(tanggal) : null);
        tutup();
    };

    // Close on a click outside.
    useEffect(() => {
        if (!buka) {
            return;
        }
        const diLuar = (event: PointerEvent) => {
            if (!wadah.current?.contains(event.target as Node)) {
                tutup(false);
            }
        };
        document.addEventListener('pointerdown', diLuar);

        return () => document.removeEventListener('pointerdown', diLuar);
    }, [buka]);

    // Keep keyboard focus on the active day.
    useEffect(() => {
        if (buka) {
            grid.current?.querySelector<HTMLButtonElement>('[data-fokus="true"]')?.focus();
        }
    }, [buka, fokus]);

    const bukaKalender = () => {
        setFokus(terpilih ?? (batasAwal && sebelumBatas(sekarang) ? batasAwal : sekarang));
        setBuka((b) => !b);
    };

    const tombolGrid = (event: KeyboardEvent<HTMLDivElement>) => {
        const langkah: Record<string, () => Tanggal> = {
            ArrowLeft: () => geser(fokus, -1),
            ArrowRight: () => geser(fokus, 1),
            ArrowUp: () => geser(fokus, -7),
            ArrowDown: () => geser(fokus, 7),
            PageUp: () => geser(fokus, 0, -1),
            PageDown: () => geser(fokus, 0, 1),
            Home: () => geser(fokus, -((new Date(fokus.tahun, fokus.bulan, fokus.hari).getDay() + 6) % 7)),
            End: () => geser(fokus, 6 - ((new Date(fokus.tahun, fokus.bulan, fokus.hari).getDay() + 6) % 7)),
        };
        if (langkah[event.key]) {
            event.preventDefault();
            const tujuan = langkah[event.key]();
            // Disabled days cannot take focus, so stop at the earliest allowed one.
            setFokus(batasAwal && sebelumBatas(tujuan) ? batasAwal : tujuan);
        }
    };

    return (
        <div
            ref={wadah}
            data-kalender-terbuka={buka || undefined}
            className={cn('relative', className)}
            onKeyDown={(event) => event.key === 'Escape' && buka && (event.stopPropagation(), tutup())}
        >
            <button
                ref={tombol}
                id={id}
                type="button"
                data-slot="input"
                onClick={bukaKalender}
                aria-haspopup="dialog"
                aria-expanded={buka}
                className={cn(
                    'flex h-11 w-full items-center gap-2 rounded-lg border border-input bg-card pl-3 pr-10 text-left text-base shadow-sm transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-ring/25 md:h-10 md:text-sm',
                    buka && 'border-primary',
                )}
            >
                <CalendarDays className="size-4 shrink-0 text-ink-soft" aria-hidden="true" />
                <span className={cn('truncate', !terpilih && 'text-muted-foreground')}>{terpilih ? labelPendek(terpilih) : teksKosong}</span>
            </button>
            {terpilih && !wajib && (
                <button
                    type="button"
                    onClick={() => onChange(null)}
                    className="absolute right-1 top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-md text-ink-soft hover:bg-accent hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary md:size-8"
                    aria-label="Kosongkan tanggal"
                >
                    <X className="size-4" />
                </button>
            )}

            {buka && !menyatu && (
                // Phones: dimmed backdrop + bottom panel, so the calendar never runs off-screen.
                <div className="fixed inset-0 z-40 bg-ink/40 animate-in fade-in-0 md:hidden" aria-hidden="true" onClick={() => tutup()} />
            )}
            {buka && (
                <div
                    role="dialog"
                    aria-modal="false"
                    aria-labelledby={judulId}
                    className={cn(
                        'rounded-card border border-border bg-card p-4',
                        menyatu
                            ? 'mt-2 w-full max-w-[19.5rem] animate-in fade-in-0'
                            : 'fixed inset-x-3 bottom-[max(0.75rem,env(safe-area-inset-bottom))] z-50 shadow-[0_10px_30px_-8px_rgb(40_60_80_/_0.25)] animate-in fade-in-0 slide-in-from-bottom-4 md:absolute md:inset-x-auto md:bottom-auto md:left-0 md:top-full md:mt-2 md:w-[19.5rem] md:slide-in-from-bottom-0 md:zoom-in-95',
                    )}
                >
                    <div className="mb-3 flex items-center justify-between gap-2">
                        <button
                            type="button"
                            onClick={() => setFokus(geser(fokus, 0, -1))}
                            className="flex size-9 items-center justify-center rounded-md text-ink-mid hover:bg-accent hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            aria-label="Bulan sebelumnya"
                        >
                            <ChevronLeft className="size-4" />
                        </button>
                        <div id={judulId} className="text-sm font-bold text-ink" aria-live="polite">
                            {BULAN[fokus.bulan]} {fokus.tahun}
                        </div>
                        <button
                            type="button"
                            onClick={() => setFokus(geser(fokus, 0, 1))}
                            className="flex size-9 items-center justify-center rounded-md text-ink-mid hover:bg-accent hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            aria-label="Bulan berikutnya"
                        >
                            <ChevronRight className="size-4" />
                        </button>
                    </div>

                    <div className="grid grid-cols-7 pb-1 text-center text-[11px] font-bold uppercase tracking-wide text-ink-soft" aria-hidden="true">
                        {HARI.map((hari, i) => (
                            <div key={hari} className={cn('py-1', i === 6 && 'text-danger')}>
                                {hari}
                            </div>
                        ))}
                    </div>

                    <div ref={grid} role="grid" aria-labelledby={judulId} className="grid grid-cols-7 gap-0.5" onKeyDown={tombolGrid}>
                        {isiKalender(fokus).map((tanggal) => {
                            const diBulanIni = tanggal.bulan === fokus.bulan;
                            const dipilih = sama(tanggal, terpilih);
                            const adalahHariIni = sama(tanggal, sekarang);
                            const difokus = sama(tanggal, fokus);
                            const terkunci = sebelumBatas(tanggal);

                            return (
                                <button
                                    key={keTeks(tanggal)}
                                    type="button"
                                    role="gridcell"
                                    tabIndex={difokus ? 0 : -1}
                                    data-fokus={difokus}
                                    aria-selected={dipilih}
                                    disabled={terkunci}
                                    aria-label={labelPanjang(tanggal) + (adalahHariIni ? ', hari ini' : '')}
                                    onClick={() => pilih(tanggal)}
                                    className={cn(
                                        'relative flex aspect-square items-center justify-center rounded-md text-[13px] tabular-nums transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                                        dipilih
                                            ? 'bg-primary font-bold text-primary-foreground shadow-sm'
                                            : cn('hover:bg-primary-pale hover:text-primary', diBulanIni ? 'font-medium text-ink' : 'text-ink-soft/60'),
                                        adalahHariIni && !dipilih && 'font-bold text-primary ring-1 ring-inset ring-primary/40',
                                        terkunci && 'cursor-not-allowed text-ink-soft/40 line-through hover:bg-transparent hover:text-ink-soft/40',
                                    )}
                                >
                                    {tanggal.hari}
                                </button>
                            );
                        })}
                    </div>

                    <div className="mt-3 flex items-center justify-between gap-2 border-t border-border pt-3">
                        {wajib ? (
                            <button
                                type="button"
                                onClick={() => tutup()}
                                className="inline-flex min-h-9 items-center rounded-[5px] px-2 text-[13px] font-semibold text-ink-soft hover:bg-accent hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                Tutup
                            </button>
                        ) : (
                            <button
                                type="button"
                                onClick={() => pilih(null)}
                                className="inline-flex min-h-9 items-center rounded-[5px] px-2 text-[13px] font-semibold text-ink-soft hover:bg-accent hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                Semua tanggal
                            </button>
                        )}
                        <button
                            type="button"
                            disabled={sebelumBatas(sekarang)}
                            onClick={() => pilih(sekarang)}
                            className="inline-flex min-h-9 items-center rounded-[5px] bg-primary-pale px-3 text-[13px] font-semibold text-primary hover:bg-primary hover:text-primary-foreground disabled:pointer-events-none disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            Hari ini
                        </button>
                    </div>
                </div>
            )}
        </div>
    );
}
