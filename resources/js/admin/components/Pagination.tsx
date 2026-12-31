import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { Button } from './ui/button';

export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

/** Laravel paginator: "1-15 dari 40" plus previous/next (big enough to tap). */
export default function Pagination({ halaman }: { halaman: Paginated<unknown> }) {
    if (halaman.last_page <= 1) {
        return null;
    }

    const tombol = (url: string | null, label: string, ikon: React.ReactNode) =>
        url ? (
            <Button asChild variant="outline" size="icon">
                <Link href={url} preserveScroll={false} prefetch aria-label={label}>
                    {ikon}
                </Link>
            </Button>
        ) : (
            <Button type="button" variant="outline" size="icon" disabled aria-label={label}>
                {ikon}
            </Button>
        );

    return (
        <nav className="flex items-center justify-between gap-3 border-t border-border px-4 py-3 md:px-5" aria-label="Halaman">
            <p className="text-sm text-muted-foreground">
                {halaman.from}-{halaman.to} dari {halaman.total}
            </p>
            <div className="flex items-center gap-2">
                {tombol(halaman.prev_page_url, 'Halaman sebelumnya', <ChevronLeft />)}
                <span className="min-w-[4.5rem] text-center text-sm font-semibold">
                    {halaman.current_page} / {halaman.last_page}
                </span>
                {tombol(halaman.next_page_url, 'Halaman berikutnya', <ChevronRight />)}
            </div>
        </nav>
    );
}
