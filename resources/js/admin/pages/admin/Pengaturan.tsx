import { Head, useForm } from '@inertiajs/react';
import { Mail, MapPin, Palette, PanelsTopLeft, ScrollText, Share2, Store } from 'lucide-react';
import type { FormEvent } from 'react';
import { IkonFasilitas, ikonSosmed } from '../../../booking/components/halaman/Ikon';
import type { IsianContoh, KunciLangkah } from '../../../booking/lib/contoh';
import type { KunciSosialMedia } from '../../../booking/lib/types';
import WhatsAppIcon from '../../../components/fuzio/elements/WhatsAppIcon';
import BagianPengaturan from '../../components/form/BagianPengaturan';
import Field from '../../components/form/Field';
import InputIkon from '../../components/form/InputIkon';
import JamOperasional from '../../components/form/JamOperasional';
import PanelContoh from '../../components/form/PanelContoh';
import PilihLogo, { type PilihanLogo } from '../../components/form/PilihLogo';
import AdminLayout from '../../components/layout/AdminLayout';
import { Button } from '../../components/ui/button';
import PilihTema, { TEMA_BAWAAN } from '../../components/form/PilihTema';
import { gayaLogo, temaHalaman } from '../../../booking/lib/tema';
import { Input, Textarea } from '../../components/ui/input';

/** Icon color on the light tile (TikTok and X keep the text color) and an example link per platform. */
const SOSMED: Record<KunciSosialMedia, { warna?: string; contoh: string }> = {
    instagram: { warna: '#E4405F', contoh: 'https://instagram.com/namabisnis' },
    facebook: { warna: '#1877F2', contoh: 'https://facebook.com/namabisnis' },
    tiktok: { contoh: 'https://tiktok.com/@namabisnis' },
    x: { contoh: 'https://x.com/namabisnis' },
    youtube: { warna: '#FF0000', contoh: 'https://youtube.com/@namabisnis' },
};

interface Cabang {
    id: number;
    nama_cabang: string;
    alamat: string | null;
    kota: string | null;
    jam_buka: string;
    jam_tutup: string;
}

interface Props {
    profil: {
        nama_bisnis: string;
        whatsapp_admin: string | null;
        email_admin: string | null;
        warna_utama: string;
        /** Null: an older custom color, from before there were themes. */
        tema_warna: string | null;
        /** Null: the logo follows the theme. */
        warna_logo: string | null;
        logoUrl: string | null;
        logoSiapPakai: string | null;
    };
    halaman: {
        deskripsi: string;
        email_publik: string;
        sosial_media: Record<string, string>;
        fasilitas: string[];
        syarat_ketentuan: string;
        kebijakan_pembatalan: string;
    };
    pilihanLogo: PilihanLogo[];
    pilihanFasilitas: Pilihan[];
    pilihanSosialMedia: Pilihan[];
    multiCabang: boolean;
    cabang: Cabang[];
    pilihanTema: string[];
    contohUrl: string;
    simpanUrl: string;
}

interface Pilihan {
    kunci: string;
    label: string;
}

type DataCabang = Record<
    string,
    {
        nama_cabang: string;
        alamat: string;
        kota: string;
        jam_buka: string;
        jam_tutup: string;
    }
>;

/**
 * Business profile, branding and opening hours. Multi-branch tenants edit
 * every branch; others edit the opening hours of their single branch.
 */
export default function Pengaturan({ profil, halaman, pilihanLogo, pilihanFasilitas, pilihanSosialMedia, multiCabang, cabang, pilihanTema, contohUrl, simpanUrl }: Props) {
    const cabangAwal: DataCabang = Object.fromEntries(
        cabang.map((item) => [
            String(item.id),
            {
                nama_cabang: item.nama_cabang,
                alamat: item.alamat ?? '',
                kota: item.kota ?? '',
                jam_buka: item.jam_buka,
                jam_tutup: item.jam_tutup,
            },
        ]),
    );

    const form = useForm({
        nama_bisnis: profil.nama_bisnis,
        whatsapp_admin: profil.whatsapp_admin ?? '',
        email_admin: profil.email_admin ?? '',
        tema_warna: profil.tema_warna,
        warna_logo: profil.warna_logo,
        logo: null as File | null,
        logo_siap_pakai: null as string | null,
        jam_buka: cabang[0]?.jam_buka ?? '',
        jam_tutup: cabang[0]?.jam_tutup ?? '',
        alamat: cabang[0]?.alamat ?? '',
        kota: cabang[0]?.kota ?? '',
        cabang: cabangAwal,
        deskripsi: halaman.deskripsi,
        email_publik: halaman.email_publik,
        sosial_media: halaman.sosial_media,
        fasilitas: halaman.fasilitas,
        syarat_ketentuan: halaman.syarat_ketentuan,
        kebijakan_pembatalan: halaman.kebijakan_pembatalan,
    });

    const alihkanFasilitas = (kunci: string) =>
        form.setData('fasilitas', form.data.fasilitas.includes(kunci) ? form.data.fasilitas.filter((item) => item !== kunci) : [...form.data.fasilitas, kunci]);
    const errors = form.errors as Record<string, string | undefined>;

    // Functional update: JamOperasional can change two fields in a row (presets).
    const ubahCabang = (id: string, kolom: keyof DataCabang[string], nilai: string) =>
        form.setData((data) => ({
            ...data,
            cabang: { ...data.cabang, [id]: { ...data.cabang[id], [kolom]: nilai } },
        }));

    // Same order as PilihLogo: new file, then new pick, then the saved logo.
    const simbolLogo = pilihanLogo.find((item) => item.kunci === (form.data.logo_siap_pakai ?? profil.logoSiapPakai));
    const warnaTenant = {
        tema: form.data.tema_warna === TEMA_BAWAAN ? null : form.data.tema_warna,
        warnaUtama: form.data.tema_warna === TEMA_BAWAAN ? '#3A6B4A' : profil.warna_utama,
        warnaLogo: form.data.warna_logo,
    };
    const tema = temaHalaman(warnaTenant.tema);
    const warnaLogoTampil = form.data.warna_logo ?? String((gayaLogo(warnaTenant) as Record<string, string>)['--aksen']);
    const isianContoh: IsianContoh = {
        nama: form.data.nama_bisnis,
        ...warnaTenant,
        logoUrl: form.data.logo_siap_pakai === 'huruf' ? null : (simbolLogo?.url ?? profil.logoUrl),
        logoSimbol: Boolean(simbolLogo),
        logoFile: form.data.logo,
        whatsapp: form.data.whatsapp_admin,
        email: form.data.email_publik,
        deskripsi: form.data.deskripsi,
        sosialMedia: form.data.sosial_media,
        fasilitas: pilihanFasilitas.filter((item) => form.data.fasilitas.includes(item.kunci)),
        syarat: form.data.syarat_ketentuan,
        pembatalan: form.data.kebijakan_pembatalan,
        lokasi: cabang.map((item, index) => {
            const isi = multiCabang ? form.data.cabang[String(item.id)] : index === 0 ? { ...form.data, nama_cabang: item.nama_cabang } : cabangAwal[String(item.id)];

            return { id: item.id, nama: isi.nama_cabang, alamat: isi.alamat, kota: isi.kota, jamBuka: isi.jam_buka, jamTutup: isi.jam_tutup };
        }),
    };

    const contoh = (judul: string, langkah: KunciLangkah[], lokasiId: number | null = null) => (
        <PanelContoh url={contohUrl} judul={judul} langkah={langkah} lokasiId={lokasiId} isian={isianContoh} />
    );

    const simpan = (event: FormEvent) => {
        event.preventDefault();
        // The logo upload needs multipart, so send POST with Laravel's PUT override.
        form.transform((data) => {
            const { cabang: dataCabang, jam_buka, jam_tutup, alamat, kota, ...profilBaru } = data;

            return multiCabang ? { ...profilBaru, cabang: dataCabang, _method: 'put' } : { ...profilBaru, jam_buka, jam_tutup, alamat, kota, _method: 'put' };
        });
        form.post(simpanUrl, {
            forceFormData: true,
            preserveScroll: true,
            // Saved: the page now shows the logo from the server, so do not send it again next time.
            onSuccess: () => form.setData((data) => ({ ...data, logo: null, logo_siap_pakai: null })),
        });
    };

    return (
        <AdminLayout judul="Pengaturan" deskripsi="Profil bisnis, tampilan halaman booking, dan jam operasional.">
            <Head title="Pengaturan" />

            <form onSubmit={simpan} className="space-y-5 pb-24 md:pb-0">
                <BagianPengaturan
                    ikon={Store}
                    judul="Profil Bisnis"
                    aksi={contoh('Profil Bisnis', ['nama', 'whatsapp'])}
                    deskripsi="Nama dan kontak utama bisnis kamu. Nomor WhatsApp dipakai customer untuk menghubungi kamu."
                >
                    <Field id="nama-bisnis" label="Nama bisnis" error={errors.nama_bisnis} wajib className="col-span-full">
                        <Input id="nama-bisnis" value={form.data.nama_bisnis} onChange={(event) => form.setData('nama_bisnis', event.target.value)} required />
                    </Field>
                    <Field id="wa-admin" label="WhatsApp admin" error={errors.whatsapp_admin} wajib>
                        <InputIkon
                            id="wa-admin"
                            ikon={<WhatsAppIcon size={18} />}
                            type="tel"
                            inputMode="tel"
                            value={form.data.whatsapp_admin}
                            onChange={(event) => form.setData('whatsapp_admin', event.target.value)}
                            placeholder="6281234567890"
                            required
                        />
                    </Field>
                    <Field id="email-admin" label="Email admin" error={errors.email_admin}>
                        <InputIkon
                            id="email-admin"
                            ikon={<Mail />}
                            type="email"
                            inputMode="email"
                            value={form.data.email_admin}
                            onChange={(event) => form.setData('email_admin', event.target.value)}
                            placeholder="nama@email.com"
                        />
                    </Field>
                </BagianPengaturan>

                <BagianPengaturan
                    ikon={Palette}
                    judul="Tampilan"
                    aksi={contoh('Tampilan', ['warna', 'logo'])}
                    deskripsi="Tema warna dan logo bisnis kamu. Logo tampil di halaman booking dan di menu dashboard ini."
                >
                    <Field id="tema-warna" label="Tema warna" className="col-span-full" error={errors.tema_warna} hint="Kombinasi warna untuk seluruh halaman booking kamu.">
                        <PilihTema id="tema-warna" pilihan={pilihanTema} nilai={form.data.tema_warna} onUbah={(kunci) => form.setData('tema_warna', kunci)} />
                    </Field>
                    <Field id="warna-logo" label="Warna logo" className="col-span-full" error={errors.warna_logo} hint="Hanya untuk kotak logo.">
                        <div className="flex flex-wrap items-center gap-3">
                            <input
                                id="warna-logo"
                                type="color"
                                value={warnaLogoTampil}
                                onChange={(event) => form.setData('warna_logo', event.target.value)}
                                className="h-11 w-16 cursor-pointer rounded-[5px] border border-border bg-card p-1"
                            />
                            <span className="font-mono text-sm uppercase text-ink-mid">{warnaLogoTampil}</span>
                            {form.data.warna_logo ? (
                                <Button type="button" size="sm" variant="outline" onClick={() => form.setData('warna_logo', null)}>
                                    Samakan dengan tema
                                </Button>
                            ) : (
                                <span className="text-xs text-muted-foreground">Mengikuti tema</span>
                            )}
                        </div>
                    </Field>
                    <Field id="logo" label="Logo" error={errors.logo ?? errors.logo_siap_pakai} className="col-span-full">
                        <PilihLogo
                            id="logo"
                            nama={form.data.nama_bisnis}
                            gaya={gayaLogo(warnaTenant)}
                            latar={tema?.latar ?? '#121212'}
                            teks={tema?.teks ?? '#ffffff'}
                            logoUrl={profil.logoUrl}
                            logoSiapPakai={profil.logoSiapPakai}
                            pilihan={pilihanLogo}
                            file={form.data.logo}
                            siapPakai={form.data.logo_siap_pakai}
                            onUbah={(perubahan) => form.setData((data) => ({ ...data, ...perubahan }))}
                            maksMb={2}
                        />
                    </Field>
                </BagianPengaturan>

                <BagianPengaturan
                    ikon={Share2}
                    judul="Kontak dan Sosial Media"
                    aksi={contoh('Kontak dan Sosial Media', ['email', 'sosmed'])}
                    deskripsi="Tampil di halaman booking. Isi dengan link lengkap ke akun kamu. Yang dikosongkan tidak ditampilkan."
                >
                    <Field id="email-publik" label="Email untuk customer" error={errors.email_publik}>
                        <InputIkon
                            id="email-publik"
                            ikon={<Mail />}
                            type="email"
                            inputMode="email"
                            value={form.data.email_publik}
                            onChange={(event) => form.setData('email_publik', event.target.value)}
                            placeholder="halo@bisniskamu.com"
                        />
                    </Field>
                    {pilihanSosialMedia.map((item) => {
                        const { warna, contoh } = SOSMED[item.kunci as KunciSosialMedia] ?? {};

                        return (
                            <Field key={item.kunci} id={`sosmed-${item.kunci}`} label={item.label} error={errors[`sosial_media.${item.kunci}`]}>
                                <InputIkon
                                    id={`sosmed-${item.kunci}`}
                                    ikon={ikonSosmed(item.kunci as KunciSosialMedia)}
                                    warnaIkon={warna}
                                    type="url"
                                    inputMode="url"
                                    value={form.data.sosial_media[item.kunci] ?? ''}
                                    onChange={(event) => form.setData('sosial_media', { ...form.data.sosial_media, [item.kunci]: event.target.value })}
                                    placeholder={contoh ?? 'https://'}
                                />
                            </Field>
                        );
                    })}
                </BagianPengaturan>

                <BagianPengaturan
                    ikon={PanelsTopLeft}
                    judul="Isi Halaman Booking"
                    aksi={contoh('Isi Halaman Booking', ['deskripsi', 'fasilitas'])}
                    deskripsi="Perkenalan singkat dan fasilitas yang dilihat customer sebelum booking."
                >
                    <Field
                        id="deskripsi"
                        label="Deskripsi singkat"
                        error={errors.deskripsi}
                        className="col-span-full"
                        hint={`Tampil di bagian atas halaman dan di footer. ${form.data.deskripsi.length}/500 karakter.`}
                    >
                        <Textarea
                            id="deskripsi"
                            rows={3}
                            maxLength={500}
                            value={form.data.deskripsi}
                            onChange={(event) => form.setData('deskripsi', event.target.value)}
                            placeholder="Contoh: Lapangan futsal dan badminton indoor di tengah kota, buka setiap hari."
                        />
                    </Field>
                    <fieldset className="min-w-0 col-span-full">
                        <legend className="mb-2 text-xs font-semibold text-ink">Fasilitas</legend>
                        <div className="grid grid-cols-1 gap-2.5 min-[360px]:grid-cols-2 lg:grid-cols-3">
                            {pilihanFasilitas.map((item) => (
                                <label
                                    key={item.kunci}
                                    className="group flex min-h-12 cursor-pointer items-center gap-2.5 rounded-[5px] border border-border px-3 py-2 text-[13px] font-medium text-ink transition-colors hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary-pale has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-ring"
                                >
                                    <span className="shrink-0 text-ink-soft group-has-[:checked]:text-primary [&_svg]:size-[18px]">
                                        <IkonFasilitas kunci={item.kunci} />
                                    </span>
                                    <span className="min-w-0 flex-1 leading-tight">{item.label}</span>
                                    <input
                                        type="checkbox"
                                        className="size-4 shrink-0 rounded-[3px] border-input text-primary focus:ring-0 focus:ring-offset-0"
                                        checked={form.data.fasilitas.includes(item.kunci)}
                                        onChange={() => alihkanFasilitas(item.kunci)}
                                    />
                                </label>
                            ))}
                        </div>
                        {errors.fasilitas && <p className="mt-1.5 text-sm text-destructive">{errors.fasilitas}</p>}
                    </fieldset>
                </BagianPengaturan>

                <BagianPengaturan
                    ikon={ScrollText}
                    judul="Aturan Booking"
                    aksi={contoh('Aturan Booking', ['syarat', 'pembatalan'])}
                    deskripsi="Tulis satu aturan per baris. Tampil di menu Bantuan dan di popup booking."
                >
                    <Field id="syarat" label="Syarat dan ketentuan" error={errors.syarat_ketentuan}>
                        <Textarea
                            id="syarat"
                            rows={8}
                            maxLength={5000}
                            value={form.data.syarat_ketentuan}
                            onChange={(event) => form.setData('syarat_ketentuan', event.target.value)}
                            placeholder="Contoh: Datang 15 menit sebelum jam main."
                        />
                    </Field>
                    <Field id="pembatalan" label="Kebijakan pembatalan" error={errors.kebijakan_pembatalan}>
                        <Textarea
                            id="pembatalan"
                            rows={8}
                            maxLength={5000}
                            value={form.data.kebijakan_pembatalan}
                            onChange={(event) => form.setData('kebijakan_pembatalan', event.target.value)}
                            placeholder="Contoh: Batal lebih dari 24 jam sebelum main, uang kembali 100%."
                        />
                    </Field>
                </BagianPengaturan>

                {multiCabang ? (
                    cabang.map((item) => {
                        const id = String(item.id);
                        const data = form.data.cabang[id];
                        const galat = (kolom: string) => errors[`cabang.${id}.${kolom}`];

                        return (
                            <BagianPengaturan
                                key={item.id}
                                ikon={MapPin}
                                judul={item.nama_cabang}
                                aksi={contoh(item.nama_cabang, ['alamat', 'jam'], item.id)}
                                deskripsi="Alamat dan jam operasional cabang ini."
                            >
                                <Field id={`cabang-${id}-nama`} label="Nama cabang" error={galat('nama_cabang')} wajib>
                                    <Input id={`cabang-${id}-nama`} value={data.nama_cabang} onChange={(event) => ubahCabang(id, 'nama_cabang', event.target.value)} required />
                                </Field>
                                <Field id={`cabang-${id}-kota`} label="Kota" error={galat('kota')} wajib>
                                    <Input id={`cabang-${id}-kota`} value={data.kota} onChange={(event) => ubahCabang(id, 'kota', event.target.value)} required />
                                </Field>
                                <Field id={`cabang-${id}-alamat`} label="Alamat" error={galat('alamat')} wajib className="col-span-full">
                                    <Input id={`cabang-${id}-alamat`} value={data.alamat} onChange={(event) => ubahCabang(id, 'alamat', event.target.value)} required />
                                </Field>
                                <div className="min-w-0 col-span-full">
                                    <JamOperasional
                                        id={`cabang-${id}`}
                                        buka={data.jam_buka}
                                        tutup={data.jam_tutup}
                                        onUbah={(kolom, nilai) => ubahCabang(id, kolom, nilai)}
                                        errorBuka={galat('jam_buka')}
                                        errorTutup={galat('jam_tutup')}
                                    />
                                </div>
                            </BagianPengaturan>
                        );
                    })
                ) : (
                    <BagianPengaturan
                        ikon={MapPin}
                        judul="Lokasi dan Jam Operasional"
                        aksi={contoh('Lokasi dan Jam Operasional', ['alamat', 'jam'])}
                        deskripsi="Alamat tampil di halaman booking beserta peta. Jam buka dipakai untuk membuat slot jadwal."
                    >
                        <Field id="alamat" label="Alamat" error={errors.alamat}>
                            <Input id="alamat" value={form.data.alamat} onChange={(event) => form.setData('alamat', event.target.value)} autoComplete="street-address" />
                        </Field>
                        <Field id="kota" label="Kota" error={errors.kota}>
                            <Input id="kota" value={form.data.kota} onChange={(event) => form.setData('kota', event.target.value)} />
                        </Field>
                        <div className="min-w-0 col-span-full">
                            <JamOperasional
                                id="jam"
                                buka={form.data.jam_buka}
                                tutup={form.data.jam_tutup}
                                onUbah={(kolom, nilai) => form.setData(kolom, nilai)}
                                errorBuka={errors.jam_buka}
                                errorTutup={errors.jam_tutup}
                            />
                        </div>
                    </BagianPengaturan>
                )}

                {/* Always in reach: pinned to the screen edge on phones, sticky card from md up. */}
                <div className="fixed inset-x-0 bottom-0 z-20 border-t border-border bg-card/95 p-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] backdrop-blur md:sticky md:bottom-4 md:flex md:justify-end md:rounded-card md:border md:p-3 md:shadow-card">
                    <Button type="submit" className="w-full md:w-auto" disabled={form.processing}>
                        {form.processing ? 'Menyimpan...' : 'Simpan Pengaturan'}
                    </Button>
                </div>
            </form>
        </AdminLayout>
    );
}
