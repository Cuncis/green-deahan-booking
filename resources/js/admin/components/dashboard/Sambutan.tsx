import { Link } from '@inertiajs/react';
import { CalendarDays, ClipboardList } from 'lucide-react';
import { Badge, varianPaket } from '../ui/badge';

function sapaan(): string {
    const jam = Number(new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: 'numeric', hourCycle: 'h23' }).format(new Date()));

    if (jam < 11) {
        return 'Selamat pagi';
    }
    if (jam < 15) {
        return 'Selamat siang';
    }
    if (jam < 18) {
        return 'Selamat sore';
    }

    return 'Selamat malam';
}

interface SambutanProps {
    nama: string;
    namaBisnis: string;
    paket: string;
    bookingHariIni: number;
    menunggu: number;
}

/** Top banner of the dashboard: greeting, what needs attention, quick links. */
export default function Sambutan({ nama, namaBisnis, paket, bookingHariIni, menunggu }: SambutanProps) {
    const ringkasan =
        menunggu > 0
            ? `${menunggu} booking menunggu konfirmasi, ${bookingHariIni} booking hari ini.`
            : bookingHariIni > 0
              ? `${bookingHariIni} booking hari ini, tidak ada yang menunggu konfirmasi.`
              : 'Belum ada booking hari ini, semua beres.';

    return (
        <section className="mb-6 overflow-hidden rounded-card bg-primary px-5 py-5 text-white shadow-card md:px-[30px] md:py-[25px]" aria-label="Ringkasan hari ini">
            <div className="flex flex-wrap items-start justify-between gap-4">
                <div className="min-w-0">
                    <div className="flex flex-wrap items-center gap-2 text-sm text-white/80">
                        <span className="truncate">{namaBisnis}</span>
                        <Badge variant={varianPaket(paket)} className="ring-1 ring-white/40">
                            {paket}
                        </Badge>
                    </div>
                    <h2 className="mt-1 text-xl font-bold md:text-2xl">
                        {sapaan()}, {nama}
                    </h2>
                    <p className="mt-1 text-sm text-white/90">{ringkasan}</p>
                </div>
                <div className="flex w-full flex-wrap gap-2 sm:w-auto">
                    <Link href="/admin/booking" className="inline-flex h-11 items-center gap-2 rounded-[5px] bg-white px-4 text-sm font-semibold text-primary transition-colors hover:bg-primary-pale md:h-10">
                        <ClipboardList className="size-4" aria-hidden="true" />
                        Semua Booking
                    </Link>
                    <Link href="/admin/jadwal" className="inline-flex h-11 items-center gap-2 rounded-[5px] border border-white/40 px-4 text-sm font-semibold text-white transition-colors hover:bg-white/10 md:h-10">
                        <CalendarDays className="size-4" aria-hidden="true" />
                        Atur Jadwal
                    </Link>
                </div>
            </div>
        </section>
    );
}
