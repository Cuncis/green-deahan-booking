import { router } from '@inertiajs/react';
import { Lock } from 'lucide-react';
import { useState } from 'react';
import { cn } from '../../lib/utils';
import { Badge, varianPaket } from '../ui/badge';
import { Button } from '../ui/button';
import { Card } from '../ui/card';

export interface PanelTerkunciRingkas {
    fitur: string;
    judul: string;
    deskripsi: string;
    paketMinimal: string;
    /** Package to request; null when an upgrade would not unlock it. */
    paketTujuan: string | null;
}

const kapital = (teks: string) => teks.charAt(0).toUpperCase() + teks.slice(1);

/** Same endpoint as the upgrade cards on the Lapangan page. */
function mintaUpgrade(paket: string, setMemproses: (nilai: boolean) => void): void {
    router.post('/admin/lapangan/minta-upgrade', { paket_tujuan: paket }, { preserveScroll: true, onStart: () => setMemproses(true), onFinish: () => setMemproses(false) });
}

/**
 * A dashboard feature the current package does not include. Static copy only,
 * no data from the real panel, so nothing leaks past the package gate.
 */
export function KartuTerkunci({ panel, ringkas = false }: { panel: PanelTerkunciRingkas; ringkas?: boolean }) {
    const [memproses, setMemproses] = useState(false);

    return (
        <Card className={cn('flex flex-col justify-between gap-4 border-dashed bg-cream/60 shadow-none', ringkas ? 'p-4 md:p-5' : 'p-5')}>
            <div className="flex items-start gap-3">
                <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-cream-dark text-ink-soft">
                    <Lock className="size-5" aria-hidden="true" />
                </span>
                <div className="min-w-0">
                    <div className="flex flex-wrap items-center gap-2">
                        <span className="text-sm font-bold">{panel.judul}</span>
                        <Badge variant={varianPaket(panel.paketMinimal)}>{panel.paketMinimal}</Badge>
                    </div>
                    <p className="mt-1 text-xs text-ink-mid md:text-sm">{panel.deskripsi}</p>
                </div>
            </div>
            {panel.paketTujuan ? (
                <Button variant="outline" size="sm" className="self-start" disabled={memproses} onClick={() => mintaUpgrade(panel.paketTujuan ?? '', setMemproses)}>
                    Upgrade ke {kapital(panel.paketTujuan)}
                </Button>
            ) : (
                <p className="text-xs text-ink-mid">Fitur ini sedang dinonaktifkan untuk akunmu. Hubungi tim kami untuk mengaktifkannya.</p>
            )}
        </Card>
    );
}

/** Locked features as a titled grid at the end of the dashboard. */
export default function PanelTerkunci({ panel }: { panel: PanelTerkunciRingkas[] }) {
    if (panel.length === 0) {
        return null;
    }

    return (
        <section aria-labelledby="judul-fitur-terkunci" className="mb-6">
            <h2 id="judul-fitur-terkunci" className="mb-1 text-xs font-bold uppercase tracking-wide text-green">
                Fitur di paket lebih tinggi
            </h2>
            <p className="mb-3 text-sm text-muted-foreground">Buka fitur berikut dengan upgrade paket. Permintaanmu langsung kami terima.</p>
            <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                {panel.map((item) => (
                    <KartuTerkunci key={item.fitur} panel={item} />
                ))}
            </div>
        </section>
    );
}
