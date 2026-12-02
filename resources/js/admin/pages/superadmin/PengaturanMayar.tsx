import { Head, Link, router, useForm } from '@inertiajs/react';
import { CircleCheck, Copy, ExternalLink, PlugZap, TriangleAlert } from 'lucide-react';
import { useState, type FormEvent } from 'react';
import { toast } from 'sonner';
import Field from '../../components/form/Field';
import KonfirmasiDialog from '../../components/KonfirmasiDialog';
import AdminLayout from '../../components/layout/AdminLayout';
import { Badge } from '../../components/ui/badge';
import { Button } from '../../components/ui/button';
import { Card, CardDescription, CardHeader, CardTitle } from '../../components/ui/card';
import { Input } from '../../components/ui/input';
import { cn } from '../../lib/utils';

type Mode = 'sandbox' | 'production';

interface Lingkungan {
    label: string;
    baseUrl: string;
    baseUrlBawaan: string;
    kunciTerisi: boolean;
    kunciAkhir: string | null;
    sumberKunci: 'halaman' | 'env' | 'kosong';
    dashboard: string;
}

interface Props {
    mode: Mode;
    sumber: 'halaman' | 'env';
    lingkungan: Record<Mode, Lingkungan>;
    webhook: { url: string; tokenTerisi: boolean; tokenTersimpan: boolean };
    bypassAktif: boolean;
    url: { simpan: string; mode: string; uji: string };
}

const URUTAN: Mode[] = ['sandbox', 'production'];

/**
 * Mayar payment settings: sandbox and production credentials side by side,
 * a connection test per environment, and the switch to production once
 * everything checks out. Applies to the shop and to tenant bookings.
 */
export default function PengaturanMayar({ mode, sumber, lingkungan, webhook, bypassAktif, url }: Props) {
    const form = useForm({
        sandbox_api_key: '',
        production_api_key: '',
        sandbox_base_url: lingkungan.sandbox.baseUrl,
        production_base_url: lingkungan.production.baseUrl,
        webhook_token: '',
    });
    const [konfirmasi, setKonfirmasi] = useState<Mode | null>(null);
    const [memproses, setMemproses] = useState<string | null>(null);
    const galat: Record<string, string> = form.errors;
    const produksi = mode === 'production';

    const simpan = (event: FormEvent) => {
        event.preventDefault();
        form.put(url.simpan, { preserveScroll: true, onSuccess: () => form.reset('sandbox_api_key', 'production_api_key', 'webhook_token') });
    };

    const uji = (nama: Mode) =>
        router.post(url.uji, { mode: nama }, { preserveScroll: true, onStart: () => setMemproses(`uji-${nama}`), onFinish: () => setMemproses(null) });

    const pindah = (nama: Mode) =>
        router.post(url.mode, { mode: nama }, {
            preserveScroll: true,
            onStart: () => setMemproses('mode'),
            onFinish: () => {
                setMemproses(null);
                setKonfirmasi(null);
            },
        });

    const salinWebhook = async () => {
        try {
            await navigator.clipboard.writeText(webhook.url);
            toast.success('URL webhook disalin');
        } catch {
            toast.error('Gagal menyalin, salin manual dari kotaknya.');
        }
    };

    return (
        <AdminLayout judul="Pembayaran Mayar" deskripsi="Kredensial Mayar untuk toko online dan booking tenant. Uji di sandbox dulu, pindah ke produksi saat siap jualan.">
            <Head title="Pembayaran Mayar" />

            <Card className={cn('mb-5 border-2 p-4 md:p-6', produksi ? 'border-green bg-green-pale/40' : 'border-amber bg-amber-pale/60')}>
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div className="min-w-0 space-y-1.5">
                        <p className="text-xs font-bold uppercase tracking-wide text-muted-foreground">Mode aktif</p>
                        <p className={cn('font-display text-2xl font-semibold', produksi ? 'text-green' : 'text-amber')}>
                            {produksi ? 'Produksi (uang sungguhan)' : 'Sandbox (uji coba)'}
                        </p>
                        <p className="max-w-2xl text-sm text-muted-foreground">
                            {produksi
                                ? 'Pembayaran pelanggan toko dan booking tenant diproses dengan uang sungguhan lewat akun Mayar produksi.'
                                : 'Pembayaran hanya simulasi di sandbox Mayar. Tidak ada uang asli yang diproses. Pindah ke produksi setelah API key produksi lolos uji koneksi.'}
                        </p>
                        <p className="text-xs text-muted-foreground">
                            Sumber pengaturan: {sumber === 'halaman' ? 'halaman ini' : 'file .env server (halaman ini belum pernah disimpan)'}
                        </p>
                    </div>
                    {produksi ? (
                        <Button type="button" variant="outline" disabled={memproses !== null} onClick={() => setKonfirmasi('sandbox')}>
                            Kembali ke Sandbox
                        </Button>
                    ) : (
                        <Button type="button" disabled={memproses !== null || !lingkungan.production.kunciTerisi} onClick={() => setKonfirmasi('production')}>
                            Pindah ke Produksi
                        </Button>
                    )}
                </div>
                {!produksi && !lingkungan.production.kunciTerisi && (
                    <p className="mt-3 text-xs text-muted-foreground">Isi dan simpan API key produksi dulu untuk mengaktifkan tombol pindah ke produksi.</p>
                )}
                {bypassAktif && (
                    <p className="mt-3 flex items-start gap-2 rounded-lg bg-orange-100 px-3 py-2 text-sm text-orange-900">
                        <TriangleAlert className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                        <span>
                            Mode uji bayar (lewati Mayar) masih aktif untuk superadmin. Matikan di{' '}
                            <Link href="/superadmin/toko/pesanan" className="font-semibold underline">
                                Pesanan Toko
                            </Link>{' '}
                            sebelum jualan sungguhan.
                        </span>
                    </p>
                )}
            </Card>

            <form onSubmit={simpan} className="space-y-5 pb-24 md:pb-0">
                <div className="grid gap-5 lg:grid-cols-2">
                    {URUTAN.map((nama) => {
                        const data = lingkungan[nama];
                        const aktif = mode === nama;
                        return (
                            <Card key={nama} className={cn('grid grid-cols-1 gap-4 p-4 md:p-6', aktif && 'ring-2 ring-green/40')}>
                                <CardHeader className="p-0 pb-1">
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <CardTitle>{data.label}</CardTitle>
                                        {aktif ? <Badge variant="confirmed">Sedang dipakai</Badge> : <Badge variant="info">Tidak aktif</Badge>}
                                    </div>
                                    <CardDescription>
                                        {nama === 'sandbox' ? 'Untuk uji coba, tanpa uang sungguhan.' : 'Untuk jualan sungguhan.'} Ambil API key di{' '}
                                        <a href={data.dashboard} target="_blank" rel="noopener noreferrer" className="inline-flex items-center gap-0.5 font-semibold text-green underline">
                                            {data.dashboard.replace('https://', '')}
                                            <ExternalLink className="size-3" aria-hidden="true" />
                                        </a>{' '}
                                        (Integration, API Key).
                                    </CardDescription>
                                </CardHeader>

                                <div className="flex items-center gap-2 rounded-lg bg-muted/60 px-3 py-2 text-sm">
                                    {data.kunciTerisi ? (
                                        <>
                                            <CircleCheck className="size-4 shrink-0 text-green" aria-hidden="true" />
                                            <span>
                                                API key tersimpan, berakhiran <span className="font-mono font-semibold">{data.kunciAkhir}</span>
                                                {data.sumberKunci === 'env' && ' (dari .env)'}
                                            </span>
                                        </>
                                    ) : (
                                        <>
                                            <TriangleAlert className="size-4 shrink-0 text-amber" aria-hidden="true" />
                                            <span>API key belum diisi.</span>
                                        </>
                                    )}
                                </div>

                                <Field
                                    id={`${nama}-key`}
                                    label={data.kunciTerisi ? 'Ganti API key' : 'API key'}
                                    error={galat[`${nama}_api_key`]}
                                    hint={data.kunciTerisi ? 'Kosongkan kalau tidak ingin mengganti kunci yang tersimpan.' : undefined}
                                >
                                    <Input
                                        id={`${nama}-key`}
                                        type="password"
                                        autoComplete="off"
                                        spellCheck={false}
                                        value={form.data[`${nama}_api_key`]}
                                        onChange={(event) => form.setData(`${nama}_api_key`, event.target.value)}
                                        placeholder={data.kunciTerisi ? '••••••••' : 'Tempel API key dari dashboard Mayar'}
                                    />
                                </Field>
                                <Field id={`${nama}-url`} label="Alamat API" error={galat[`${nama}_base_url`]} hint={`Bawaan: ${data.baseUrlBawaan}`}>
                                    <Input id={`${nama}-url`} value={form.data[`${nama}_base_url`]} onChange={(event) => form.setData(`${nama}_base_url`, event.target.value)} />
                                </Field>

                                <Button type="button" variant="outline" className="justify-self-start" disabled={memproses !== null || !data.kunciTerisi} onClick={() => uji(nama)}>
                                    <PlugZap />
                                    {memproses === `uji-${nama}` ? 'Menguji...' : 'Uji koneksi'}
                                </Button>
                                <p className="-mt-2 text-xs text-muted-foreground">Uji koneksi hanya membaca saldo akun, tidak membuat transaksi. Simpan dulu kalau baru mengganti kunci.</p>
                            </Card>
                        );
                    })}
                </div>

                <Card className="grid grid-cols-1 gap-4 p-4 md:p-6">
                    <CardHeader className="p-0 pb-1">
                        <CardTitle>Webhook</CardTitle>
                        <CardDescription>
                            Daftarkan URL ini di dashboard Mayar (sandbox dan produksi) supaya status pembayaran otomatis berubah jadi Dibayar. Token di ujung URL adalah
                            pengaman; Mayar tidak menandatangani webhook-nya.
                        </CardDescription>
                    </CardHeader>
                    <div className="flex gap-2">
                        <Input readOnly value={webhook.tokenTerisi ? webhook.url : 'Isi token webhook dulu'} className="font-mono text-xs" aria-label="URL webhook" />
                        <Button type="button" variant="outline" className="shrink-0" disabled={!webhook.tokenTerisi} onClick={() => void salinWebhook()}>
                            <Copy />
                            Salin
                        </Button>
                    </div>
                    <Field
                        id="webhook-token"
                        label={webhook.tokenTerisi ? 'Ganti token webhook' : 'Token webhook'}
                        error={galat.webhook_token}
                        hint="Minimal 16 karakter acak. Kalau diganti, daftarkan ulang URL baru di dashboard Mayar."
                    >
                        <Input
                            id="webhook-token"
                            type="password"
                            autoComplete="off"
                            value={form.data.webhook_token}
                            onChange={(event) => form.setData('webhook_token', event.target.value)}
                            placeholder={webhook.tokenTerisi ? '••••••••' : 'Misal hasil dari generator password'}
                        />
                    </Field>
                </Card>

                <Card className="p-4 md:p-6">
                    <CardHeader className="p-0 pb-3">
                        <CardTitle>Sebelum pindah ke produksi</CardTitle>
                    </CardHeader>
                    <ol className="list-decimal space-y-1.5 pl-5 text-sm text-muted-foreground">
                        <li>Coba alur pembayaran sampai selesai di sandbox: checkout, bayar, status jadi Dibayar.</li>
                        <li>Isi API key produksi di atas, simpan, lalu tekan Uji koneksi pada kartu Produksi.</li>
                        <li>Daftarkan URL webhook di dashboard Mayar produksi.</li>
                        <li>Matikan mode uji bayar di Pesanan Toko.</li>
                        <li>Tekan Pindah ke Produksi. Pengaturan bisa dikembalikan ke sandbox kapan saja.</li>
                    </ol>
                </Card>

                <div className="fixed inset-x-0 bottom-0 z-20 flex gap-2 border-t border-border bg-background/95 p-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] backdrop-blur md:static md:border-0 md:bg-transparent md:p-0">
                    <Button type="submit" className="flex-1 md:flex-none" disabled={form.processing}>
                        {form.processing ? 'Menyimpan...' : 'Simpan Pengaturan'}
                    </Button>
                </div>
            </form>

            <KonfirmasiDialog
                terbuka={konfirmasi !== null}
                onTutup={() => setKonfirmasi(null)}
                onLanjut={() => konfirmasi && pindah(konfirmasi)}
                judul={konfirmasi === 'production' ? 'Pindah ke mode produksi?' : 'Kembali ke mode sandbox?'}
                deskripsi={
                    konfirmasi === 'production'
                        ? 'Setelah ini, pelanggan toko dan booking tenant membayar dengan uang sungguhan. Sistem menguji API key produksi dulu dan membatalkan kalau gagal.'
                        : 'Pembayaran baru akan memakai sandbox (uji coba). Pesanan yang sudah dibayar di produksi tidak berubah.'
                }
                labelLanjut={memproses === 'mode' ? 'Memproses...' : konfirmasi === 'production' ? 'Ya, pindah ke produksi' : 'Ya, kembali ke sandbox'}
                memproses={memproses === 'mode'}
            />
        </AdminLayout>
    );
}
