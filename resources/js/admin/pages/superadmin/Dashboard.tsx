import { Head, Link } from '@inertiajs/react';
import { ArrowRight, Building2, CalendarCheck, PackageCheck, PowerOff } from 'lucide-react';
import AdminLayout from '../../components/layout/AdminLayout';
import StatistikPengunjung, { type Statistik } from '../../components/StatistikPengunjung';
import PemakaianOngkir, { type DataOngkir } from '../../components/toko/PemakaianOngkir';
import RingkasanToko, { type DataRingkasanToko } from '../../components/toko/RingkasanToko';
import { Badge, varianPaket } from '../../components/ui/badge';
import KartuStatistik from '../../components/superadmin/KartuStatistik';
import { Card } from '../../components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '../../components/ui/table';
import { angka } from '../../lib/format';

interface TenantRingkas {
    id: number;
    namaBisnis: string;
    domain: string;
    paket: string;
    aktif: boolean;
    url: string;
}

interface Props {
    statistikPengunjung: Statistik;
    ringkasan: {
        totalTenant: number;
        tenantAktif: number;
        bookingHariIni: number;
    };
    tenantTerbaru: TenantRingkas[];
    semuaTenantUrl: string;
    toko: DataRingkasanToko;
    ongkir: DataOngkir & { url: string };
    pesananTokoUrl: string;
}

/** Card header in the Duralux style: bold title, optional link on the right. */
function KepalaKartu({ judul, href, labelTautan }: { judul: string; href?: string; labelTautan?: string }) {
    return (
        <div className="flex min-h-[70px] items-center justify-between gap-3 border-b border-border px-[25px] py-4">
            <h2 className="text-base font-bold text-ink">{judul}</h2>
            {href && labelTautan && (
                <Link href={href} className="inline-flex min-h-10 items-center gap-1 text-[13px] font-semibold text-primary hover:underline">
                    {labelTautan}
                    <ArrowRight className="size-3.5" />
                </Link>
            )}
        </div>
    );
}

function StatusTenant({ aktif }: { aktif: boolean }) {
    return <Badge variant={aktif ? 'confirmed' : 'cancelled'}>{aktif ? 'Aktif' : 'Nonaktif'}</Badge>;
}

export default function Dashboard({ statistikPengunjung, ringkasan, tenantTerbaru, semuaTenantUrl, toko, pesananTokoUrl, ongkir }: Props) {
    return (
        <AdminLayout judul="Dashboard" deskripsi="Ringkasan seluruh tenant dan pengunjung website di platform.">
            <Head title="Dashboard" />

            <div className="mb-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                <KartuStatistik
                    ikon={Building2}
                    judul="Total tenant"
                    nilai={ringkasan.totalTenant}
                    href={semuaTenantUrl}
                    progres={{
                        label: 'Tenant aktif',
                        nilai: ringkasan.tenantAktif,
                        dari: ringkasan.totalTenant,
                        warna: 'bg-primary',
                    }}
                />
                <KartuStatistik
                    ikon={PowerOff}
                    judul="Tenant nonaktif"
                    nilai={ringkasan.totalTenant - ringkasan.tenantAktif}
                    href={semuaTenantUrl}
                    progres={{
                        label: 'Dari semua tenant',
                        nilai: ringkasan.totalTenant - ringkasan.tenantAktif,
                        dari: ringkasan.totalTenant,
                        warna: 'bg-danger',
                    }}
                />
                <KartuStatistik ikon={CalendarCheck} judul="Booking hari ini" nilai={ringkasan.bookingHariIni} keterangan="Gabungan semua tenant" />
                <KartuStatistik
                    ikon={PackageCheck}
                    judul="Pesanan toko perlu diproses"
                    nilai={toko.perluDiproses}
                    href={pesananTokoUrl}
                    keterangan={`${angka(toko.hariIni.pesanan)} pesanan masuk hari ini`}
                />
            </div>

            <RingkasanToko data={toko} pesananUrl={pesananTokoUrl} />

            <div className="mb-6 grid gap-6 xl:grid-cols-12">
                <Card className="overflow-hidden xl:col-span-8">
                    <KepalaKartu judul="Tenant terbaru" href={semuaTenantUrl} labelTautan="Lihat semua" />
                    {tenantTerbaru.length === 0 ? (
                        <p className="px-5 py-6 text-center text-sm text-muted-foreground">Belum ada tenant terdaftar.</p>
                    ) : (
                        <>
                            <div className="hidden md:block">
                                <Table>
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead>Nama Bisnis</TableHead>
                                            <TableHead>Domain</TableHead>
                                            <TableHead>Paket</TableHead>
                                            <TableHead>Status</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        {tenantTerbaru.map((tenant) => (
                                            <TableRow key={tenant.id}>
                                                <TableCell className="font-bold">
                                                    <Link href={tenant.url} className="text-ink hover:text-primary hover:underline">
                                                        {tenant.namaBisnis}
                                                    </Link>
                                                </TableCell>
                                                <TableCell className="text-ink-mid">{tenant.domain}</TableCell>
                                                <TableCell>
                                                    <Badge variant={varianPaket(tenant.paket)}>{tenant.paket}</Badge>
                                                </TableCell>
                                                <TableCell>
                                                    <StatusTenant aktif={tenant.aktif} />
                                                </TableCell>
                                            </TableRow>
                                        ))}
                                    </TableBody>
                                </Table>
                            </div>

                            <ul className="divide-y divide-border md:hidden">
                                {tenantTerbaru.map((tenant) => (
                                    <li key={tenant.id}>
                                        <Link href={tenant.url} className="flex items-center justify-between gap-3 px-4 py-3.5 active:bg-muted">
                                            <div className="min-w-0">
                                                <div className="truncate font-bold">{tenant.namaBisnis}</div>
                                                <div className="truncate text-xs text-muted-foreground">{tenant.domain}</div>
                                            </div>
                                            <div className="flex shrink-0 flex-col items-end gap-1.5">
                                                <Badge variant={varianPaket(tenant.paket)}>{tenant.paket}</Badge>
                                                <StatusTenant aktif={tenant.aktif} />
                                            </div>
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                        </>
                    )}
                </Card>

                <Card className="overflow-hidden xl:col-span-4">
                    <KepalaKartu judul="Ongkir hari ini" href={ongkir.url} labelTautan="Atur batas" />
                    <PemakaianOngkir data={ongkir} />
                </Card>
            </div>

            <section aria-labelledby="judul-statistik-pengunjung">
                <StatistikPengunjung data={statistikPengunjung} />
            </section>
        </AdminLayout>
    );
}
