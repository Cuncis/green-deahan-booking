import { ImagePlus } from 'lucide-react';
import { useEffect, useState, type CSSProperties } from 'react';
import UbinLogo from '../UbinLogo';
import { Button } from '../ui/button';

export interface PilihanLogo {
    kunci: string;
    label: string;
    url: string;
}

interface PilihLogoProps {
    id: string;
    nama: string;
    /** Colors of the logo tile. */
    gaya: CSSProperties;
    /** Background and text of the booking page, for the preview. */
    latar: string;
    teks: string;
    /** Saved logo. */
    logoUrl: string | null;
    logoSiapPakai: string | null;
    pilihan: PilihanLogo[];
    /** Unsaved changes: an uploaded file, a ready-made key, or 'huruf' (no logo). */
    file: File | null;
    siapPakai: string | null;
    onUbah: (perubahan: { logo: File | null; logo_siap_pakai: string | null }) => void;
    maksMb: number;
}

const HURUF = 'huruf';

/**
 * Logo field: upload your own, or pick a ready-made symbol. Symbols and the
 * preview use the logo color the same way the public booking page does.
 */
export default function PilihLogo({ id, nama, gaya, latar, teks, logoUrl, logoSiapPakai, pilihan, file, siapPakai, onUbah, maksMb }: PilihLogoProps) {
    const [urlFile, setUrlFile] = useState<string | null>(null);

    useEffect(() => {
        if (!file) {
            setUrlFile(null);
            return;
        }
        const url = URL.createObjectURL(file);
        setUrlFile(url);

        return () => URL.revokeObjectURL(url);
    }, [file]);

    // What the page will show after saving: new file, then new pick, then the saved logo.
    const kunciAktif = file ? null : (siapPakai ?? logoSiapPakai ?? (logoUrl ? null : HURUF));
    const simbol = pilihan.find((item) => item.kunci === kunciAktif);
    const urlTampil = file ? urlFile : kunciAktif === HURUF ? null : (simbol?.url ?? logoUrl);

    return (
        <div className="space-y-4">
            <div className="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div className="flex min-w-0 items-center gap-3 rounded-lg border border-border px-4 py-4 sm:max-w-[60%]" style={{ backgroundColor: latar, color: teks }} role="img" aria-label="Pratinjau logo di halaman booking">
                    <UbinLogo url={urlTampil} simbol={Boolean(simbol)} nama={nama || 'G'} gaya={gaya} className="size-12 text-xl" />
                    <span className="truncate text-lg font-extrabold">{nama || 'Nama bisnis'}</span>
                </div>
                <div className="min-w-0 space-y-1.5">
                    <Button asChild variant="outline">
                        <label htmlFor={id} className="cursor-pointer">
                            <ImagePlus />
                            {file || (logoUrl && !logoSiapPakai) ? 'Ganti logo' : 'Unggah logo sendiri'}
                        </label>
                    </Button>
                    <input
                        id={id}
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        className="sr-only"
                        onChange={(event) => {
                            const dipilih = event.target.files?.[0];
                            // Let the same file be chosen again after switching to a ready-made logo.
                            event.target.value = '';
                            if (dipilih) {
                                onUbah({ logo: dipilih, logo_siap_pakai: null });
                            }
                        }}
                    />
                    <p className="max-w-xs truncate text-xs text-muted-foreground">{file ? file.name : `JPG, PNG, atau WebP, maksimal ${maksMb} MB.`}</p>
                    {/* Logos are shown in a small square tile with object-cover, so other shapes lose their edges. */}
                    <p className="text-xs text-muted-foreground">Disarankan persegi, 512 x 512 piksel.</p>
                </div>
            </div>

            <fieldset className="min-w-0">
                <legend className="text-xs font-semibold text-ink">Belum punya logo? Pilih yang siap pakai</legend>
                <p className="mb-3 mt-1 text-xs text-muted-foreground">Warnanya mengikuti warna logo di atas.</p>
                <div className="grid grid-cols-[repeat(auto-fill,minmax(4.75rem,1fr))] gap-2.5">
                    {[{ kunci: HURUF, label: 'Huruf awal', url: null }, ...pilihan].map((item) => (
                        <label
                            key={item.kunci}
                            className="flex cursor-pointer flex-col items-center gap-2 rounded-lg border border-border px-1 py-2.5 text-center text-xs font-medium text-ink-mid transition-colors hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary-pale has-[:checked]:text-primary has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ring"
                        >
                            <input
                                type="radio"
                                name={`${id}-siap-pakai`}
                                className="sr-only"
                                checked={kunciAktif === item.kunci}
                                onChange={() => onUbah({ logo: null, logo_siap_pakai: item.kunci })}
                            />
                            <UbinLogo url={item.url} simbol nama={nama || 'G'} gaya={gaya} className="size-12 text-xl" />
                            {item.label}
                        </label>
                    ))}
                </div>
            </fieldset>
        </div>
    );
}
