import { Check } from 'lucide-react';
import { useMemo } from 'react';
import { temaHalaman } from '../../../booking/lib/tema';

export const TEMA_BAWAAN = 'bawaan';

interface PilihTemaProps {
    id: string;
    /** Theme keys, each four colors joined with a dash. */
    pilihan: string[];
    /** Chosen key, 'bawaan', or null while an older custom color is still in use. */
    nilai: string | null;
    onUbah: (kunci: string) => void;
}

function Kotak({ id, label, warna, dipilih, onPilih }: { id: string; label: string; warna: string[]; dipilih: boolean; onPilih: () => void }) {
    return (
        <label
            title={label}
            className="relative block h-14 cursor-pointer overflow-hidden rounded-lg border border-border transition-shadow hover:ring-2 hover:ring-border has-[:checked]:ring-2 has-[:checked]:ring-primary has-[:checked]:ring-offset-2 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ring"
        >
            <input type="radio" name={id} className="sr-only" checked={dipilih} onChange={onPilih} aria-label={label} />
            <span className="flex h-full" aria-hidden="true">
                {warna.map((item, index) => (
                    <span key={index} className="h-full flex-1" style={{ backgroundColor: item }} />
                ))}
            </span>
            {dipilih && (
                <span className="absolute right-1.5 top-1.5 grid size-5 place-items-center rounded-full bg-primary text-primary-foreground" aria-hidden="true">
                    <Check className="size-3.5" strokeWidth={3} />
                </span>
            )}
        </label>
    );
}

/** Color theme of the booking page: ready-made combinations of four colors. */
export default function PilihTema({ id, pilihan, nilai, onUbah }: PilihTemaProps) {
    const grup = useMemo(
        () => [
            { judul: 'Halaman terang', isi: pilihan.filter((kunci) => !temaHalaman(kunci)?.gelap) },
            { judul: 'Halaman gelap', isi: pilihan.filter((kunci) => temaHalaman(kunci)?.gelap) },
        ],
        [pilihan],
    );
    const kelasGrid = 'grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4';

    return (
        <div id={id} role="radiogroup" aria-label="Tema warna" className="relative max-h-96 space-y-5 overflow-y-auto rounded-lg border border-border p-4">
            <div>
                <p className="mb-2 text-xs font-semibold text-ink">Bawaan</p>
                <div className={kelasGrid}>
                    <Kotak id={id} label="Tema bawaan, hitam dan hijau" warna={['#121212', '#242424', '#60876c', '#e6dbcd']} dipilih={nilai === TEMA_BAWAAN} onPilih={() => onUbah(TEMA_BAWAAN)} />
                </div>
            </div>
            {grup.map(({ judul, isi }) => (
                <div key={judul}>
                    <p className="mb-2 text-xs font-semibold text-ink">{judul}</p>
                    <div className={kelasGrid}>
                        {isi.map((kunci) => {
                            const warna = kunci.split('-').map((item) => `#${item}`);
                            return <Kotak key={kunci} id={id} label={`Tema ${warna.join(', ')}`} warna={warna} dipilih={nilai === kunci} onPilih={() => onUbah(kunci)} />;
                        })}
                    </div>
                </div>
            ))}
        </div>
    );
}
