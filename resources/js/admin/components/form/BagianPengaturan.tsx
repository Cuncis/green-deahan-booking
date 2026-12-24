import type { LucideIcon } from 'lucide-react';
import type { ReactNode } from 'react';
import { cn } from '../../lib/utils';
import { Card, CardDescription, CardTitle } from '../ui/card';

interface BagianPengaturanProps {
    ikon: LucideIcon;
    judul: string;
    deskripsi: string;
    /** Button under the explanation. */
    aksi?: ReactNode;
    /** Classes for the field grid. Default: two columns when there is room (one on phones, and on tablets where the sidebar takes the space). */
    className?: string;
    children: ReactNode;
}

/**
 * One settings section: title and explanation beside the fields on wide
 * screens, above them on phones and tablets.
 */
export default function BagianPengaturan({ ikon: Ikon, judul, deskripsi, aksi, className, children }: BagianPengaturanProps) {
    return (
        <Card className="xl:grid xl:grid-cols-[18rem_minmax(0,1fr)]">
            <div className="flex items-start gap-3.5 border-b border-border p-4 sm:p-[25px] xl:border-b-0 xl:border-r">
                <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary-pale text-primary" aria-hidden="true">
                    <Ikon className="size-[18px]" strokeWidth={1.8} />
                </span>
                <div className="min-w-0 space-y-1">
                    <CardTitle>{judul}</CardTitle>
                    <CardDescription className="leading-relaxed">{deskripsi}</CardDescription>
                    {aksi && <div className="pt-2">{aksi}</div>}
                </div>
            </div>
            <div className={cn('grid min-w-0 grid-cols-1 content-start gap-x-5 gap-y-4 p-4 sm:grid-cols-2 sm:p-[25px] md:grid-cols-1 lg:grid-cols-2', className)}>{children}</div>
        </Card>
    );
}
