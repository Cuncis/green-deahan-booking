import { Head, usePage, usePoll } from '@inertiajs/react';
import { CalendarCheck, CalendarRange, Clock3, Crown, Gauge, Medal, Trophy } from 'lucide-react';
import { useEffect } from 'react';
import DaftarBooking, { type BookingRingkas } from '../../components/booking/DaftarBooking';
import FilterCabang, { type DataFilterCabang } from '../../components/FilterCabang';
import PanelReminder, { type ReminderRingkas } from '../../components/dashboard/PanelReminder';
import KartuStatistik from '../../components/dashboard/KartuStatistik';
import PanelStaf, { type StafRingkas } from '../../components/dashboard/PanelStaf';
import PanelTerkunci, { KartuTerkunci, type PanelTerkunciRingkas } from '../../components/dashboard/PanelTerkunci';
import Sambutan from '../../components/dashboard/Sambutan';
import AdminLayout from '../../components/layout/AdminLayout';
import { Card, CardHeader, CardTitle } from '../../components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '../../components/ui/table';
import { angka, rupiah } from '../../lib/format';
import type { SharedProps } from '../../types';

interface Props {
    filterCabang: DataFilterCabang | null;
    statistik: {
        bookingHariIni: number;
        menungguKonfirmasi: number;
        bookingMingguIni: number | null;
        tingkatKeterisian: number | null;
    };
    bookingTerbaru: BookingRingkas[];
    perbandinganCabang:
        | {
              nama: string;
              totalBooking: number;
              pendapatan: number;
              keterisian: number;
          }[]
        | null;
    staf: StafRingkas[] | null;
    membership: { tier: string; label: string; jumlah: number; persen: number }[] | null;
    reminder: ReminderRingkas[] | null;
    terkunci: PanelTerkunciRingkas[];
}

/** Everything except the shared layout props, so polling refreshes only the dashboard data. */
const DATA_DASHBOARD = ['filterCabang', 'statistik', 'bookingTerbaru', 'perbandinganCabang', 'staf', 'membership', 'reminder', 'terkunci'];

function PerbandinganCabang({ data }: { data: NonNullable<Props['perbandinganCabang']> }) {
    return (
        <Card id="analitik" className="mb-6 scroll-mt-24 overflow-hidden">
            <CardHeader className="border-b border-border py-4">
                <CardTitle className="flex items-center gap-2 text-xs uppercase tracking-wide text-green">
                    <Trophy className="size-4" aria-hidden="true" />
                    Perbandingan Performa Cabang
                </CardTitle>
            </CardHeader>
            {data.length === 0 ? (
                <p className="px-5 py-6 text-center text-sm text-muted-foreground">Belum ada cabang.</p>
            ) : (
                <>
                    <div className="hidden md:block">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Ranking</TableHead>
                                    <TableHead>Cabang</TableHead>
                                    <TableHead>Booking</TableHead>
                                    <TableHead>Pendapatan</TableHead>
                                    <TableHead>Keterisian</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {data.map((item, index) => (
                                    <TableRow key={item.nama}>
                                        <TableCell>
                                            <span className="inline-flex items-center gap-1.5 font-bold">
                                                {index === 0 ? <Trophy className="size-4 text-gold" aria-hidden="true" /> : <Medal className="size-4 text-ink-soft" aria-hidden="true" />}#{index + 1}
                                            </span>
                                        </TableCell>
                                        <TableCell>{item.nama}</TableCell>
                                        <TableCell>{angka(item.totalBooking)}</TableCell>
                                        <TableCell>{rupiah(item.pendapatan)}</TableCell>
                                        <TableCell>{item.keterisian}%</TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>
                    </div>
                    <ol className="divide-y divide-cream md:hidden">
                        {data.map((item, index) => (
                            <li key={item.nama} className="flex items-center gap-3 px-4 py-3.5">
                                <span className="flex size-9 shrink-0 items-center justify-center rounded-full bg-green-pale text-sm font-bold text-green">#{index + 1}</span>
                                <div className="min-w-0 flex-1">
                                    <div className="truncate font-bold">{item.nama}</div>
                                    <div className="text-xs text-muted-foreground">
                                        {angka(item.totalBooking)} booking, keterisian {item.keterisian}%
                                    </div>
                                </div>
                                <div className="shrink-0 text-right text-sm font-bold">{rupiah(item.pendapatan)}</div>
                            </li>
                        ))}
                    </ol>
                </>
            )}
        </Card>
    );
}

/** Crown color per member tier. */
const WARNA_TIER: Record<string, string> = { bronze: 'text-brown', silver: 'text-ink-soft', gold: 'text-gold' };

function PanelMembership({ data }: { data: NonNullable<Props['membership']> }) {
    return (
        <Card id="membership" className="mb-6 scroll-mt-24 p-5">
            <div className="mb-4 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-green">
                <Crown className="size-4" aria-hidden="true" />
                Membership Tiers
            </div>
            <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                {data.map((tier) => (
                    <div key={tier.tier} className="rounded-xl border border-border bg-cream/50 p-4">
                        <div className="mb-2 flex items-center gap-2">
                            <Crown className={`size-4 ${WARNA_TIER[tier.tier] ?? 'text-gold'}`} aria-hidden="true" />
                            <span className="font-bold">{tier.label}</span>
                        </div>
                        <div className="font-display text-xl font-semibold">{angka(tier.jumlah)}</div>
                        <div className="text-xs text-muted-foreground">member, diskon {tier.persen}%</div>
                    </div>
                ))}
            </div>
        </Card>
    );
}

export default function Dashboard(props: Props) {
    const { tenant } = usePage<SharedProps>().props;
    const { statistik } = props;
    const statistikLengkap = statistik.bookingMingguIni !== null;

    // Same as the old wire:poll.30s, but only the dashboard data is refreshed.
    usePoll(30000, { only: DATA_DASHBOARD });

    // Sidebar links like /admin#staf: scroll to the section once it has rendered.
    useEffect(() => {
        const id = window.location.hash.slice(1);
        if (id) {
            document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }, []);

    const { auth } = usePage<SharedProps>().props;
    const namaDepan = (auth.user?.name ?? 'Admin').split(' ')[0];
    const kunciStatistik = props.terkunci.find((panel) => panel.fitur === 'laporan_pendapatan');
    const kunciLain = props.terkunci.filter((panel) => panel.fitur !== 'laporan_pendapatan');

    return (
        <AdminLayout judul="Dashboard" deskripsi={`Ringkasan booking dan performa ${tenant?.nama_bisnis ?? ''}.`}>
            <Head title="Dashboard" />

            <Sambutan nama={namaDepan} namaBisnis={tenant?.nama_bisnis ?? ''} paket={tenant?.paket ?? 'basic'} bookingHariIni={statistik.bookingHariIni} menunggu={statistik.menungguKonfirmasi} />

            {props.filterCabang && <FilterCabang filter={props.filterCabang} url="/admin" only={DATA_DASHBOARD} />}

            <div className="mb-6 grid grid-cols-2 gap-3 md:gap-4 lg:grid-cols-4">
                <KartuStatistik label="Booking Hari Ini" nilai={angka(statistik.bookingHariIni)} ikon={CalendarCheck} petunjuk="Tidak termasuk yang dibatalkan" />
                <KartuStatistik
                    label="Menunggu Konfirmasi"
                    nilai={angka(statistik.menungguKonfirmasi)}
                    ikon={Clock3}
                    nada={statistik.menungguKonfirmasi > 0 ? 'amber' : 'netral'}
                    petunjuk={statistik.menungguKonfirmasi > 0 ? 'Perlu ditindaklanjuti' : 'Tidak ada antrean'}
                />
                {statistikLengkap ? (
                    <>
                        <KartuStatistik label="Booking Minggu Ini" nilai={angka(statistik.bookingMingguIni ?? 0)} ikon={CalendarRange} petunjuk="Senin sampai Minggu" />
                        <KartuStatistik label="Tingkat Keterisian" nilai={`${statistik.tingkatKeterisian ?? 0}%`} ikon={Gauge} persen={statistik.tingkatKeterisian ?? 0} />
                    </>
                ) : (
                    kunciStatistik && (
                        <div className="col-span-2">
                            <KartuTerkunci panel={kunciStatistik} ringkas />
                        </div>
                    )
                )}
            </div>

            <DaftarBooking booking={props.bookingTerbaru} lihatSemuaUrl="/admin/booking" />
            {props.perbandinganCabang && <PerbandinganCabang data={props.perbandinganCabang} />}
            {props.staf && <PanelStaf staf={props.staf} />}
            {props.membership && <PanelMembership data={props.membership} />}
            {props.reminder && <PanelReminder reminder={props.reminder} />}
            <PanelTerkunci panel={kunciLain} />
        </AdminLayout>
    );
}
