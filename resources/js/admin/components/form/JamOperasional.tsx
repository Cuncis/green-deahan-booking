import { ArrowRight } from 'lucide-react';
import { cn } from '../../lib/utils';
import { Label } from '../ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '../ui/select';

/** "07:30" -> minutes since midnight; null when empty or malformed. */
function keMenit(jam: string): number | null {
    const cocok = jam.match(/^(\d{2}):(\d{2})/);

    return cocok ? Number(cocok[1]) * 60 + Number(cocok[2]) : null;
}

const keJam = (menit: number) => `${String(Math.floor(menit / 60)).padStart(2, '0')}:${String(menit % 60).padStart(2, '0')}`;

/** Indonesian notation: 07.30 */
const tampil = (jam: string) => jam.replace(':', '.');

/** Every 30 minutes from 00:00 to 23:30, plus the saved value if it is off the grid (e.g. 07:15). */
function pilihanJam(sekarang: string): string[] {
    const daftar = Array.from({ length: 48 }, (_, i) => keJam(i * 30));
    if (sekarang && keMenit(sekarang) !== null && !daftar.includes(sekarang)) {
        daftar.push(sekarang);
        daftar.sort();
    }

    return daftar;
}

const PRESET = [
    { buka: '06:00', tutup: '22:00' },
    { buka: '07:00', tutup: '23:00' },
    { buka: '08:00', tutup: '22:00' },
    { buka: '08:00', tutup: '23:30' },
];

function durasi(menit: number): string {
    const jam = Math.floor(menit / 60);
    const sisa = menit % 60;

    return sisa ? `${jam} jam ${sisa} menit` : `${jam} jam`;
}

interface JamOperasionalProps {
    /** Prefix for input ids, unique per branch. */
    id: string;
    buka: string;
    tutup: string;
    onUbah: (kolom: 'jam_buka' | 'jam_tutup', nilai: string) => void;
    errorBuka?: string;
    errorTutup?: string;
}

/**
 * Opening hours editor: two time dropdowns (30-minute steps, closing time
 * must be after opening), quick presets, and a 24-hour bar that shows the
 * open window at a glance. Values stay "HH:MM" as the server expects.
 */
export default function JamOperasional({ id, buka, tutup, onUbah, errorBuka, errorTutup }: JamOperasionalProps) {
    const mBuka = keMenit(buka);
    const mTutup = keMenit(tutup);
    const valid = mBuka !== null && mTutup !== null && mTutup > mBuka;
    const salahUrutan = mBuka !== null && mTutup !== null && mTutup <= mBuka;

    const pilihBuka = (nilai: string) => {
        onUbah('jam_buka', nilai);
        // Keep the pair valid: push closing time past the new opening time.
        const baru = keMenit(nilai);
        if (baru !== null && mTutup !== null && mTutup <= baru) {
            onUbah('jam_tutup', keJam(Math.min(baru + 60, 23 * 60 + 30)));
        }
    };

    const kolom = (jenis: 'buka' | 'tutup') => {
        const nilai = jenis === 'buka' ? buka : tutup;
        const error = jenis === 'buka' ? errorBuka : errorTutup;
        const idKolom = `${id}-${jenis}`;

        return (
            <div className="min-w-0 flex-1 space-y-1.5">
                <Label htmlFor={idKolom}>
                    {jenis === 'buka' ? 'Jam buka' : 'Jam tutup'}
                    <span className="text-destructive"> *</span>
                </Label>
                <Select value={nilai || undefined} onValueChange={(v) => (jenis === 'buka' ? pilihBuka(v) : onUbah('jam_tutup', v))}>
                    <SelectTrigger id={idKolom} aria-invalid={Boolean(error) || (jenis === 'tutup' && salahUrutan)} className="tabular-nums">
                        <SelectValue placeholder="Pilih jam" />
                    </SelectTrigger>
                    <SelectContent className="max-h-72">
                        {pilihanJam(nilai).map((jam) => (
                            <SelectItem key={jam} value={jam} disabled={jenis === 'tutup' && mBuka !== null && (keMenit(jam) ?? 0) <= mBuka} className="tabular-nums">
                                {tampil(jam)}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                {error && (
                    <p className="text-sm text-destructive" role="alert">
                        {error}
                    </p>
                )}
            </div>
        );
    };

    return (
        <div className="rounded-card border border-border bg-cream/50 p-4 md:p-5">
            <div className="flex items-end gap-3">
                {kolom('buka')}
                <ArrowRight className="mb-3 max-[359px]:hidden size-4 shrink-0 text-ink-soft md:mb-2.5" aria-hidden="true" />
                {kolom('tutup')}
            </div>

            {/* 24-hour bar: the filled part is when customers can book. */}
            <div className="mt-5" aria-hidden="true">
                <div className="relative h-2.5 overflow-hidden rounded-full bg-cream-dark">
                    {valid && (
                        <div
                            className="absolute inset-y-0 rounded-full bg-primary transition-all duration-300"
                            style={{ left: `${(mBuka / 1440) * 100}%`, width: `${((mTutup - mBuka) / 1440) * 100}%` }}
                        />
                    )}
                </div>
                <div className="mt-1.5 flex justify-between text-[11px] font-medium tabular-nums text-ink-soft">
                    {['00.00', '06.00', '12.00', '18.00', '24.00'].map((label) => (
                        <span key={label}>{label}</span>
                    ))}
                </div>
            </div>

            <p className={cn('mt-3 text-[13px]', salahUrutan ? 'font-medium text-destructive' : 'text-ink-mid')} role={salahUrutan ? 'alert' : undefined}>
                {valid
                    ? `Buka ${durasi(mTutup - mBuka)} setiap hari, ${tampil(buka)} sampai ${tampil(tutup)} WIB. Slot jadwal dibuat di dalam jam ini.`
                    : salahUrutan
                      ? 'Jam tutup harus setelah jam buka.'
                      : 'Pilih jam buka dan jam tutup.'}
            </p>

            <div className="mt-3 flex flex-wrap items-center gap-2">
                <span className="text-xs font-semibold text-ink-soft">Pilih cepat:</span>
                {PRESET.map((preset) => {
                    const aktif = preset.buka === buka && preset.tutup === tutup;

                    return (
                        <button
                            key={`${preset.buka}-${preset.tutup}`}
                            type="button"
                            aria-pressed={aktif}
                            onClick={() => {
                                onUbah('jam_buka', preset.buka);
                                onUbah('jam_tutup', preset.tutup);
                            }}
                            className={cn(
                                'inline-flex min-h-9 items-center rounded-[5px] border px-3 text-xs font-semibold tabular-nums transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary md:min-h-8',
                                aktif ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-card text-ink-mid hover:border-primary hover:text-primary',
                            )}
                        >
                            {tampil(preset.buka)} - {tampil(preset.tutup)}
                        </button>
                    );
                })}
            </div>
        </div>
    );
}
