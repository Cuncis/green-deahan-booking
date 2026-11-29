import { Head, router } from '@inertiajs/react';
import { Info, Search } from 'lucide-react';
import { useState, type FormEvent } from 'react';
import AdminLayout from '../../components/layout/AdminLayout';
import Pagination, { type Paginated } from '../../components/Pagination';
import { Badge, type BadgeProps } from '../../components/ui/badge';
import { Button } from '../../components/ui/button';
import { Card } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { Label } from '../../components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '../../components/ui/select';

interface Alasan {
    label: string;
    skor: number;
    catatan: string;
}

interface Entri {
    id: number;
    waktu: string;
    berhasil: boolean;
    diblokir: boolean;
    pengguna: { nama: string; email: string; superadmin: boolean } | null;
    emailDiketik: string | null;
    tenant: string | null;
    host: string | null;
    ip: string | null;
    lokasi: string | null;
    perangkat: string;
    userAgent: string | null;
    skor: number | null;
    risiko: 'low' | 'medium' | 'high' | null;
    labelRisiko: string | null;
    alasan: Alasan[];
}

interface Props {
    daftar: Paginated<Entri>;
    filter: { q: string; jenis: string; perHalaman: number };
    pilihanJenis: { nilai: string; label: string }[];
    pilihanPerHalaman: number[];
    ringkasan: { berhasil24Jam: number; gagal24Jam: number; mencurigakan7Hari: number; risikoTinggi7Hari: number };
    lokasiAktif: boolean;
}

const varianRisiko = (risiko: Entri['risiko']): BadgeProps['variant'] => (risiko === 'high' ? 'cancelled' : risiko === 'medium' ? 'pending' : 'confirmed');

function AngkaRingkas({ label, nilai, sorot = false }: { label: string; nilai: number; sorot?: boolean }) {
    return (
        <Card className="p-4 md:p-5">
            <div className="text-xs font-semibold text-muted-foreground">{label}</div>
            <div className={`mt-1.5 font-display text-2xl font-semibold ${sorot && nilai > 0 ? 'text-danger' : ''}`}>{nilai.toLocaleString('id-ID')}</div>
        </Card>
    );
}

function Status({ entri }: { entri: Entri }) {
    if (entri.diblokir) {
        return <Badge variant="cancelled">Diblokir</Badge>;
    }

    if (!entri.berhasil) {
        return <Badge variant="cancelled">Gagal</Badge>;
    }

    return <Badge variant="info">Berhasil</Badge>;
}

/** Logins of every platform user (superadmin and tenant staff), scored by spatie/laravel-suspicious-login. Read only. */
export default function KeamananLogin({ daftar, filter, pilihanJenis, pilihanPerHalaman, ringkasan, lokasiAktif }: Props) {
    const [kata, setKata] = useState(filter.q);

    const buka = (perubahan: Partial<{ q: string; jenis: string; per_halaman: number }>) =>
        router.get(
            '/superadmin/keamanan-login',
            { q: kata, jenis: filter.jenis, per_halaman: filter.perHalaman, ...perubahan },
            { preserveScroll: true, preserveState: true, replace: true },
        );

    const cari = (event: FormEvent) => {
        event.preventDefault();
        buka({ q: kata });
    };

    return (
        <AdminLayout judul="Keamanan Login" deskripsi="Riwayat login semua pengguna platform dengan skor risiko. Hanya dicatat, tidak ada login yang diblokir.">
            <Head title="Keamanan Login" />

            <div className="mb-5 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-3.5">
                <AngkaRingkas label="Login berhasil (24 jam)" nilai={ringkasan.berhasil24Jam} />
                <AngkaRingkas label="Login gagal (24 jam)" nilai={ringkasan.gagal24Jam} />
                <AngkaRingkas label="Mencurigakan (7 hari)" nilai={ringkasan.mencurigakan7Hari} sorot />
                <AngkaRingkas label="Risiko tinggi (7 hari)" nilai={ringkasan.risikoTinggi7Hari} sorot />
            </div>

            {!lokasiAktif && (
                <Card className="mb-5 flex gap-3 p-4 text-sm">
                    <Info className="mt-0.5 size-[18px] shrink-0 text-muted-foreground" aria-hidden="true" />
                    <p className="text-muted-foreground">
                        Lokasi login belum aktif karena database MaxMind GeoLite2 belum dipasang di server. Login tetap dicatat dan dinilai, tetapi pemeriksaan negara baru dan
                        pindah lokasi terlalu cepat belum berjalan.
                    </p>
                </Card>
            )}

            <Card className="mb-5 p-4">
                <form onSubmit={cari} className="grid gap-3 md:grid-cols-[minmax(0,1fr)_16rem_9rem_auto] md:items-end">
                    <div className="space-y-1.5">
                        <Label htmlFor="cari-login">Cari</Label>
                        <Input id="cari-login" value={kata} maxLength={100} placeholder="Nama, email, atau alamat IP" onChange={(event) => setKata(event.target.value)} />
                    </div>
                    <div className="space-y-1.5">
                        <Label htmlFor="filter-jenis">Tampilkan</Label>
                        <Select value={filter.jenis} onValueChange={(jenis) => buka({ jenis })}>
                            <SelectTrigger id="filter-jenis">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                {pilihanJenis.map((item) => (
                                    <SelectItem key={item.nilai} value={item.nilai}>
                                        {item.label}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <div className="space-y-1.5">
                        <Label htmlFor="per-halaman">Per halaman</Label>
                        <Select value={String(filter.perHalaman)} onValueChange={(nilai) => buka({ per_halaman: Number(nilai) })}>
                            <SelectTrigger id="per-halaman">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                {pilihanPerHalaman.map((jumlah) => (
                                    <SelectItem key={jumlah} value={String(jumlah)}>
                                        {jumlah}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>
                    <Button type="submit">
                        <Search />
                        Cari
                    </Button>
                </form>
            </Card>

            <Card className="overflow-hidden">
                <div className="border-b border-border px-4 py-3 text-xs font-bold uppercase tracking-wide text-green md:px-5">{daftar.total} Percobaan login</div>
                {daftar.data.length === 0 ? (
                    <p className="px-5 py-8 text-center text-sm text-muted-foreground">Belum ada percobaan login yang cocok.</p>
                ) : (
                    <>
                        <ul className="divide-y divide-border">
                            {daftar.data.map((entri) => (
                                <li key={entri.id}>
                                    <details className="group">
                                        <summary className="flex min-h-14 cursor-pointer list-none flex-col gap-1.5 px-4 py-3 hover:bg-accent md:px-5 [&::-webkit-details-marker]:hidden">
                                            <span className="flex flex-wrap items-center gap-2">
                                                <Status entri={entri} />
                                                {entri.risiko && (
                                                    <Badge variant={varianRisiko(entri.risiko)}>
                                                        Risiko {entri.labelRisiko} ({entri.skor})
                                                    </Badge>
                                                )}
                                                <span className="text-xs text-muted-foreground">{entri.waktu}</span>
                                            </span>
                                            <span className="break-words text-sm font-semibold">
                                                {entri.pengguna ? (
                                                    <>
                                                        {entri.pengguna.nama} <span className="font-normal text-muted-foreground">{entri.pengguna.email}</span>
                                                        {entri.pengguna.superadmin && (
                                                            <Badge variant="premium" className="ml-2 align-middle normal-case">
                                                                Superadmin
                                                            </Badge>
                                                        )}
                                                    </>
                                                ) : (
                                                    <>
                                                        {entri.emailDiketik ?? '(tanpa email)'} <span className="font-normal text-muted-foreground">akun tidak ditemukan</span>
                                                    </>
                                                )}
                                            </span>
                                            <span className="break-words text-xs text-muted-foreground">
                                                {[entri.tenant ?? 'Platform', entri.lokasi ?? 'Lokasi tidak diketahui', entri.ip, entri.perangkat].filter(Boolean).join(' · ')}
                                            </span>
                                            {entri.alasan.length > 0 && (
                                                <span className="flex flex-wrap gap-1.5">
                                                    {entri.alasan.map((alasan) => (
                                                        <span key={alasan.label} className="rounded-md bg-muted px-2 py-0.5 text-xs text-ink-mid">
                                                            {alasan.label}
                                                        </span>
                                                    ))}
                                                </span>
                                            )}
                                        </summary>
                                        <div className="space-y-3 border-t border-border bg-muted/40 px-4 py-3 text-sm md:px-5">
                                            {entri.alasan.length > 0 ? (
                                                <div>
                                                    <div className="mb-1.5 text-xs font-bold uppercase tracking-wide text-muted-foreground">Alasan skor</div>
                                                    <ul className="space-y-1.5">
                                                        {entri.alasan.map((alasan) => (
                                                            <li key={alasan.label} className="flex flex-wrap items-baseline gap-x-2">
                                                                <span className="font-semibold">+{alasan.skor}</span>
                                                                <span>{alasan.label}</span>
                                                                <span className="text-xs text-muted-foreground">{alasan.catatan}</span>
                                                            </li>
                                                        ))}
                                                    </ul>
                                                </div>
                                            ) : (
                                                <p className="text-muted-foreground">
                                                    {entri.berhasil ? 'Tidak ada tanda mencurigakan.' : 'Login gagal hanya dicatat, tidak diberi skor.'}
                                                </p>
                                            )}
                                            <dl className="grid gap-x-4 gap-y-1 text-xs md:grid-cols-[8rem_minmax(0,1fr)]">
                                                <dt className="text-muted-foreground">Domain</dt>
                                                <dd className="break-all">{entri.host ?? '-'}</dd>
                                                <dt className="text-muted-foreground">User agent</dt>
                                                <dd className="break-all">{entri.userAgent ?? '-'}</dd>
                                            </dl>
                                        </div>
                                    </details>
                                </li>
                            ))}
                        </ul>
                        <Pagination halaman={daftar} />
                    </>
                )}
            </Card>
        </AdminLayout>
    );
}
