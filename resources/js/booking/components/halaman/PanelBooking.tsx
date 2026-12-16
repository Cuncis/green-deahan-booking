import { LoaderCircle } from 'lucide-react';
import { useCallback, useEffect, useRef, useState, type FormEvent } from 'react';
import HitungMundur from '../HitungMundur';
import { api, dibatalkan, GalatApi } from '../../lib/api';
import { hanyaAngka, rupiah } from '../../lib/aksen';
import type { Cabang, Fitur, HasilBooking, Hold, InfoMember, Lapangan, PilihanTanggal, Ringkasan, Slot, TipePembayaran } from '../../lib/types';

export interface PermintaanBuka {
    lapanganId?: number;
    tanggal?: string;
    slotId?: number;
    /** Changes on every request so the same court can be opened twice. */
    nomor: number;
}

interface Props {
    terbuka: boolean;
    permintaan: PermintaanBuka | null;
    onTutup: () => void;
    onSelesai: (hasil: { kode: string; total: number; galatPembayaran: string }) => void;
    onBukaInfo: ((jenis: 'syarat' | 'pembatalan') => void) | null;
    fitur: Fitur;
    cabang: Cabang[];
    lapangan: Lapangan[];
    lapanganAwal: number | null;
    tanggalPilihan: PilihanTanggal[];
    menitHold: number;
    persenDp: number;
    adaSyarat: boolean;
    adaPembatalan: boolean;
}

type GalatForm = Partial<Record<'nama' | 'whatsapp' | 'kode_promo' | 'umum', string>>;

const JEDA_KETIK_MS = 600;

const STATUS_SLOT: Record<Slot['status'], string> = {
    tersedia: '',
    terisi: 'Terpesan',
    tutup: 'Tutup',
    lewat: 'Lewat',
};

/**
 * Booking drawer (right side on desktop, bottom sheet on phones). Flow:
 * court, date, hour (held for a few minutes with a secret token), name and
 * WhatsApp, then the DOKU payment page. Every price comes from
 * POST /api/booking/harga, the same calculation the server uses.
 */
export default function PanelBooking({
    terbuka,
    permintaan,
    onTutup,
    onSelesai,
    onBukaInfo,
    fitur,
    cabang,
    lapangan,
    lapanganAwal,
    tanggalPilihan,
    menitHold,
    persenDp,
    adaSyarat,
    adaPembatalan,
}: Props) {
    const [lapanganId, setLapanganId] = useState<number | null>(lapanganAwal);
    const lapanganAktif = lapangan.find((item) => item.id === lapanganId) ?? null;
    const [cabangId, setCabangId] = useState<number | null>(lapanganAktif?.cabangId ?? null);
    const [tanggal, setTanggal] = useState(tanggalPilihan[0]?.tanggal ?? '');

    const [slot, setSlot] = useState<Slot[] | null>(null);
    const [galatMuat, setGalatMuat] = useState<string | null>(null);
    const [muatUlang, setMuatUlang] = useState(0);
    const [hold, setHold] = useState<Hold | null>(null);
    const [slotDiproses, setSlotDiproses] = useState<number | null>(null);
    const [pesanSlot, setPesanSlot] = useState<string | null>(null);

    const [nama, setNama] = useState('');
    const [whatsapp, setWhatsapp] = useState('');
    const [teleponStabil, setTeleponStabil] = useState('');
    const [kodePromo, setKodePromo] = useState('');
    const [kodeDipakai, setKodeDipakai] = useState('');
    const [tipe, setTipe] = useState<TipePembayaran>(fitur.tipePembayaran.includes('dp') ? 'dp' : 'lunas');
    const [reminder, setReminder] = useState(true);
    const [ringkasan, setRingkasan] = useState<Ringkasan | null>(null);
    const [member, setMember] = useState<InfoMember | null>(null);

    const [mengirim, setMengirim] = useState(false);
    const [galat, setGalat] = useState<GalatForm>({});

    const holdRef = useRef<Hold | null>(null);
    holdRef.current = hold;
    const slotIncaran = useRef<number | null>(null);
    const tombolTutup = useRef<HTMLButtonElement>(null);
    const badan = useRef<HTMLDivElement>(null);
    const deretTanggal = useRef<HTMLDivElement>(null);

    const lapanganDiCabang = fitur.multiCabang && cabangId ? lapangan.filter((item) => item.cabangId === cabangId) : lapangan;

    const lepasHold = useCallback((target: Hold | null) => {
        if (target) {
            api(`/api/booking/slot/${target.slot_id}/hold`, { method: 'DELETE', body: { hold_token: target.hold_token } }).catch(() => {});
        }
    }, []);

    const resetPilihan = () => {
        lepasHold(holdRef.current);
        setHold(null);
        setPesanSlot(null);
    };

    const gantiLapangan = (id: number) => {
        if (id === lapanganId) {
            return;
        }
        resetPilihan();
        setLapanganId(id);
        setCabangId(lapangan.find((item) => item.id === id)?.cabangId ?? cabangId);
        setKodeDipakai('');
        setKodePromo('');
    };

    // Opened from a button on the page (hero, schedule table, court list).
    useEffect(() => {
        if (!permintaan) {
            return;
        }
        if (permintaan.lapanganId) {
            gantiLapangan(permintaan.lapanganId);
        }
        if (permintaan.tanggal && permintaan.tanggal !== tanggal) {
            resetPilihan();
            setTanggal(permintaan.tanggal);
        }
        slotIncaran.current = permintaan.slotId ?? null;
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [permintaan?.nomor]);

    useEffect(() => {
        if (terbuka) {
            tombolTutup.current?.focus({ preventScroll: true });
        }
    }, [terbuka]);

    // Keep the chosen date chip in view.
    useEffect(() => {
        deretTanggal.current?.querySelector<HTMLElement>('[aria-pressed="true"]')?.scrollIntoView({ block: 'nearest', inline: 'center' });
    }, [tanggal, terbuka]);

    // Hours for the chosen court and date.
    useEffect(() => {
        if (!lapanganId || !tanggal || !terbuka) {
            return;
        }
        const pembatal = new AbortController();
        setSlot(null);
        setGalatMuat(null);

        api<{ data: Slot[] }>(`/api/booking/lapangan/${lapanganId}/slot?tanggal=${tanggal}`, { signal: pembatal.signal })
            .then((hasil) => setSlot(hasil.data))
            .catch((galatApi) => {
                if (!dibatalkan(galatApi)) {
                    setGalatMuat(galatApi instanceof GalatApi ? galatApi.message : 'Jadwal gagal dimuat.');
                }
            });

        return () => pembatal.abort();
    }, [lapanganId, tanggal, muatUlang, terbuka]);

    // An hour picked in the schedule table is held as soon as the list arrives.
    useEffect(() => {
        const incaran = slotIncaran.current;
        if (!slot || !incaran) {
            return;
        }
        slotIncaran.current = null;
        const target = slot.find((item) => item.id === incaran);
        if (target?.tersedia && hold?.slot_id !== target.id) {
            pilihSlot(target);
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [slot]);

    // Phone number settles before it is used for member pricing.
    useEffect(() => {
        const jeda = window.setTimeout(() => setTeleponStabil(hanyaAngka(whatsapp).length >= 9 ? hanyaAngka(whatsapp) : ''), JEDA_KETIK_MS);

        return () => window.clearTimeout(jeda);
    }, [whatsapp]);

    useEffect(() => {
        if (!fitur.membership || !teleponStabil || !lapanganId) {
            setMember(null);
            return;
        }
        const pembatal = new AbortController();
        api<{ data: InfoMember | null }>('/api/booking/cek-membership', {
            method: 'POST',
            body: { no_telepon: teleponStabil, lapangan_id: lapanganId },
            signal: pembatal.signal,
        })
            .then((hasil) => setMember(hasil.data))
            .catch(() => {});

        return () => pembatal.abort();
    }, [fitur.membership, teleponStabil, lapanganId]);

    useEffect(() => {
        if (!hold) {
            setRingkasan(null);
            return;
        }
        const pembatal = new AbortController();
        api<{ data: Ringkasan }>('/api/booking/harga', {
            method: 'POST',
            body: { slot_id: hold.slot_id, kode_promo: kodeDipakai || null, tipe_pembayaran: tipe, no_telepon: teleponStabil || null },
            signal: pembatal.signal,
        })
            .then((hasil) => {
                setRingkasan(hasil.data);
                const status = hasil.data.status_promo;
                setGalat((lama) => ({
                    ...lama,
                    kode_promo: status === 'tidak_valid' ? 'Kode promo tidak berlaku atau sudah habis masa berlakunya.' : status === 'habis' ? 'Kuota kode promo ini sudah habis.' : undefined,
                }));
            })
            .catch(() => {});

        return () => pembatal.abort();
    }, [hold, kodeDipakai, tipe, teleponStabil]);

    const pilihCabang = (id: number) => {
        setCabangId(id);
        const pertama = lapangan.find((item) => item.cabangId === id);
        if (pertama) {
            gantiLapangan(pertama.id);
        }
    };

    const pilihTanggal = (baru: string) => {
        if (baru === tanggal) {
            return;
        }
        resetPilihan();
        setTanggal(baru);
    };

    async function pilihSlot(target: Slot) {
        setSlotDiproses(target.id);
        setPesanSlot(null);
        const sebelumnya = holdRef.current;

        try {
            const hasil = await api<{ data: Hold }>(`/api/booking/slot/${target.id}/hold`, {
                method: 'POST',
                body: { slot_sebelumnya: sebelumnya?.slot_id ?? null, token_sebelumnya: sebelumnya?.hold_token ?? null },
            });
            setHold(hasil.data);
            setGalat((lama) => ({ ...lama, umum: undefined }));
        } catch (galatApi) {
            setPesanSlot(galatApi instanceof GalatApi ? galatApi.message : 'Jam ini gagal dipilih, coba lagi.');
            if (galatApi instanceof GalatApi && galatApi.status === 409) {
                setMuatUlang((n) => n + 1);
            }
        } finally {
            setSlotDiproses(null);
        }
    }

    const holdHabis = () => {
        setHold(null);
        setPesanSlot(`Waktu tahan ${menitHold} menit sudah habis. Silakan pilih jam lagi.`);
        setMuatUlang((n) => n + 1);
    };

    const pakaiPromo = () => {
        const kode = kodePromo.trim().toUpperCase();
        setKodePromo(kode);
        setKodeDipakai(kode);
        if (!kode) {
            setGalat((lama) => ({ ...lama, kode_promo: undefined }));
        }
    };

    const nomorValid = hanyaAngka(whatsapp).length >= 9 && hanyaAngka(whatsapp).length <= 15;
    const siap = Boolean(hold) && nama.trim().length >= 2 && nomorValid;

    const kirim = async (event?: FormEvent) => {
        event?.preventDefault();
        if (!siap || !hold) {
            return;
        }

        setMengirim(true);
        setGalat({});
        let pindahHalaman = false;

        try {
            const hasil = await api<HasilBooking>('/api/booking', {
                method: 'POST',
                body: {
                    slot_id: hold.slot_id,
                    hold_token: hold.hold_token,
                    nama: nama.trim(),
                    whatsapp,
                    kode_promo: ringkasan?.status_promo === 'valid' ? kodeDipakai : null,
                    tipe_pembayaran: tipe,
                    reminder_aktif: fitur.reminder && reminder,
                },
            });

            const tujuan = hasil.pembayaran?.redirect_url;
            if (tujuan) {
                pindahHalaman = true;
                window.location.href = tujuan;
                return;
            }

            setHold(null);
            setMuatUlang((n) => n + 1);
            onSelesai({
                kode: hasil.data.kode_booking,
                total: hasil.data.total_bayar,
                galatPembayaran: hasil.pembayaran_error ?? 'Booking berhasil dibuat, tapi halaman pembayaran gagal dibuka. Hubungi admin untuk bantuan.',
            });
        } catch (galatApi) {
            if (galatApi instanceof GalatApi && galatApi.status === 422) {
                const kolom = galatApi.galatKolom;
                setGalat({
                    nama: kolom.nama?.[0],
                    whatsapp: kolom.whatsapp?.[0],
                    umum: kolom.tipe_pembayaran?.[0] ?? (kolom.slot_id || kolom.hold_token ? galatApi.message : undefined),
                });
            } else if (galatApi instanceof GalatApi && galatApi.status === 409) {
                setHold(null);
                setPesanSlot(galatApi.message);
                setMuatUlang((n) => n + 1);
                badan.current?.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                setGalat({ umum: galatApi instanceof GalatApi ? galatApi.message : 'Booking gagal dibuat, coba lagi.' });
            }
        } finally {
            if (!pindahHalaman) {
                setMengirim(false);
            }
        }
    };

    const total = ringkasan?.total_bayar ?? hold?.harga ?? 0;
    const tanggalLabel = tanggalPilihan.find((item) => item.tanggal === (hold?.tanggal ?? tanggal))?.label ?? '';
    const tampilkanSetuju = onBukaInfo && (adaSyarat || adaPembatalan);

    return (
        <div className={`bk-overlay${terbuka ? ' open' : ''}`} aria-hidden={!terbuka} onClick={(event) => event.target === event.currentTarget && onTutup()} inert={!terbuka}>
            <div className="bk-modal" role="dialog" aria-modal="true" aria-labelledby="bkJudul">
                <button ref={tombolTutup} className="bk-close" type="button" aria-label="Tutup" onClick={onTutup}>
                    &times;
                </button>

                <form onSubmit={kirim} noValidate style={{ display: 'flex', flexDirection: 'column', flex: 1, minHeight: 0 }}>
                    <div className="bk-head">
                        <h2 id="bkJudul">Booking lapangan</h2>
                        <p className="bk-sub">Pilih lapangan, tanggal, dan jam. Bayar online, jadwal langsung terkunci.</p>
                    </div>

                    <div className="bk-body" ref={badan}>
                        {fitur.multiCabang && cabang.length > 1 && (
                            <div className="bk-step">
                                <h3>Cabang</h3>
                                <div className="bk-chips" role="group" aria-label="Pilih cabang">
                                    {cabang.map((item) => (
                                        <button key={item.id} type="button" className="bk-chip" aria-pressed={item.id === cabangId} onClick={() => pilihCabang(item.id)}>
                                            {item.nama}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}

                        <div className="bk-step">
                            <h3>Lapangan</h3>
                            <div className="bk-chips" role="group" aria-label="Pilih lapangan">
                                {lapanganDiCabang.map((item) => (
                                    <button key={item.id} type="button" className="bk-chip" aria-pressed={item.id === lapanganId} onClick={() => gantiLapangan(item.id)}>
                                        {item.nama}
                                    </button>
                                ))}
                            </div>
                        </div>

                        <div className="bk-step">
                            <h3>Tanggal</h3>
                            <div className="bk-dates" ref={deretTanggal} role="group" aria-label="Pilih tanggal">
                                {tanggalPilihan.map((item) => (
                                    <button
                                        key={item.tanggal}
                                        type="button"
                                        className="bk-chip bk-date"
                                        aria-pressed={item.tanggal === tanggal}
                                        aria-label={item.label}
                                        onClick={() => pilihTanggal(item.tanggal)}
                                    >
                                        <small>{item.hari}</small>
                                        <b>{item.angka}</b>
                                    </button>
                                ))}
                            </div>
                        </div>

                        <div className="bk-step">
                            <h3>Jam main</h3>
                            {galatMuat ? (
                                <p className="bk-pesan">
                                    {galatMuat}{' '}
                                    <button type="button" className="aksi-link" onClick={() => setMuatUlang((n) => n + 1)}>
                                        Coba lagi
                                    </button>
                                </p>
                            ) : !slot ? (
                                <p className="bk-hint">Memuat jam...</p>
                            ) : slot.length === 0 ? (
                                <p className="bk-hint">Belum ada jadwal di tanggal ini. Coba tanggal lain.</p>
                            ) : (
                                <div className="bk-slots" role="group" aria-label="Pilih jam main">
                                    {slot.map((item) => {
                                        const dipilih = hold?.slot_id === item.id;
                                        const bisa = item.tersedia || dipilih;

                                        return (
                                            <button
                                                key={item.id}
                                                type="button"
                                                className={`bk-slot ${item.status}`}
                                                aria-pressed={dipilih}
                                                disabled={!bisa || slotDiproses !== null}
                                                onClick={() => !dipilih && pilihSlot(item)}
                                            >
                                                {slotDiproses === item.id ? <LoaderCircle size={16} className="animate-spin" style={{ margin: '0 auto' }} /> : item.jam_mulai}
                                                <small>{dipilih ? 'Dipilih' : bisa ? rupiah(item.harga) : STATUS_SLOT[item.status]}</small>
                                            </button>
                                        );
                                    })}
                                </div>
                            )}
                            {pesanSlot && (
                                <p className="bk-pesan" role="alert">
                                    {pesanSlot}
                                </p>
                            )}
                            {hold && <HitungMundur sampai={hold.hold_sampai} onHabis={holdHabis} className="bk-hold" />}
                            {!hold && slot && slot.length > 0 && <p className="bk-hint">Satu booking untuk satu jam. Mau main lebih lama? Booking lagi untuk jam berikutnya.</p>}
                        </div>

                        <div className="bk-step">
                            <h3>Data pemesan</h3>
                            <div className="bk-fields">
                                <div>
                                    <label htmlFor="bkNama">Nama</label>
                                    <input
                                        id="bkNama"
                                        className="bk-input"
                                        value={nama}
                                        onChange={(event) => setNama(event.target.value)}
                                        autoComplete="name"
                                        placeholder="Nama kamu"
                                        aria-invalid={Boolean(galat.nama)}
                                    />
                                    {galat.nama && <p className="bk-err">{galat.nama}</p>}
                                </div>
                                <div>
                                    <label htmlFor="bkHp">Nomor WhatsApp</label>
                                    <input
                                        id="bkHp"
                                        className="bk-input"
                                        type="tel"
                                        inputMode="tel"
                                        autoComplete="tel"
                                        value={whatsapp}
                                        onChange={(event) => setWhatsapp(event.target.value)}
                                        placeholder="08xxxxxxxxxx"
                                        aria-invalid={Boolean(galat.whatsapp)}
                                        aria-describedby="bkHpHint"
                                    />
                                    {galat.whatsapp ? (
                                        <p className="bk-err">{galat.whatsapp}</p>
                                    ) : (
                                        <p className="bk-hint" id="bkHpHint" style={{ marginTop: 6 }}>
                                            Kode booking dikirim ke nomor ini.
                                        </p>
                                    )}
                                </div>
                            </div>
                            {member && (
                                <p className="bk-member">
                                    Member {member.tier}: hemat {member.persen_diskon}%, jadi {rupiah(member.harga_member)} per jam.
                                </p>
                            )}
                        </div>

                        {fitur.kodePromo && (
                            <div className="bk-step">
                                <h3>Kode promo</h3>
                                <div className="bk-promo">
                                    <label htmlFor="bkPromo" className="sr-only">
                                        Kode promo
                                    </label>
                                    <input
                                        id="bkPromo"
                                        className="bk-input"
                                        value={kodePromo}
                                        onChange={(event) => setKodePromo(event.target.value)}
                                        onKeyDown={(event) => {
                                            if (event.key === 'Enter') {
                                                event.preventDefault();
                                                pakaiPromo();
                                            }
                                        }}
                                        placeholder="Punya kode promo? Tulis di sini"
                                        autoCapitalize="characters"
                                        autoCorrect="off"
                                        spellCheck={false}
                                    />
                                    <button type="button" className="btn btn-gelap" style={{ minHeight: 50, padding: '0 20px', width: 'auto' }} onClick={pakaiPromo}>
                                        Pakai
                                    </button>
                                </div>
                                {galat.kode_promo ? (
                                    <p className="bk-err" role="alert">
                                        {galat.kode_promo}
                                    </p>
                                ) : ringkasan?.status_promo === 'valid' ? (
                                    <p className="bk-ok">Kode {ringkasan.kode_promo} dipakai.</p>
                                ) : kodeDipakai && !hold ? (
                                    <p className="bk-hint">Potongan harga dihitung setelah kamu memilih jam.</p>
                                ) : null}
                            </div>
                        )}

                        {fitur.tipePembayaran.length > 1 && (
                            <div className="bk-step">
                                <h3>Cara bayar</h3>
                                <div className="bk-tipe" role="group" aria-label="Pilih cara bayar">
                                    {fitur.tipePembayaran.map((pilihan) => {
                                        const nilai = ringkasan
                                            ? pilihan === 'dp'
                                                ? Math.round((ringkasan.total_setelah_diskon * persenDp) / 100)
                                                : ringkasan.total_setelah_diskon
                                            : null;

                                        return (
                                            <button key={pilihan} type="button" className="bk-chip" aria-pressed={tipe === pilihan} onClick={() => setTipe(pilihan)}>
                                                {pilihan === 'dp' ? `Bayar DP ${persenDp}%` : 'Bayar lunas'}
                                                {nilai !== null && <small>{rupiah(nilai)}</small>}
                                            </button>
                                        );
                                    })}
                                </div>
                                {tipe === 'dp' && <p className="bk-hint">Sisa pembayaran dilunasi di tempat sebelum main.</p>}
                            </div>
                        )}

                        {fitur.reminder && (
                            <div className="bk-step">
                                <label className="bk-switch">
                                    Kirim pengingat WhatsApp 2 jam sebelum main
                                    <input type="checkbox" role="switch" checked={reminder} onChange={(event) => setReminder(event.target.checked)} />
                                    <i aria-hidden="true" />
                                </label>
                            </div>
                        )}
                    </div>

                    <div className="bk-foot">
                        {galat.umum && (
                            <p className="bk-galat" role="alert">
                                {galat.umum}
                            </p>
                        )}
                        {hold && ringkasan && (ringkasan.diskon_member > 0 || ringkasan.diskon_promo > 0 || tipe === 'dp') && (
                            <div className="bk-rincian">
                                <div>
                                    <span>Harga</span>
                                    <span>{rupiah(ringkasan.harga_normal)}</span>
                                </div>
                                {ringkasan.diskon_member > 0 && (
                                    <div className="hemat">
                                        <span>Diskon member</span>
                                        <span>-{rupiah(ringkasan.diskon_member)}</span>
                                    </div>
                                )}
                                {ringkasan.diskon_promo > 0 && (
                                    <div className="hemat">
                                        <span>Promo {ringkasan.kode_promo}</span>
                                        <span>-{rupiah(ringkasan.diskon_promo)}</span>
                                    </div>
                                )}
                                {tipe === 'dp' && (
                                    <div>
                                        <span>Total harga</span>
                                        <span>{rupiah(ringkasan.total_setelah_diskon)}</span>
                                    </div>
                                )}
                            </div>
                        )}
                        <div className="bk-ringkas">
                            <p>
                                {hold ? (
                                    <>
                                        {lapanganAktif?.nama}, {tanggalLabel}, {hold.jam_mulai} sampai {hold.jam_selesai}
                                        <strong>
                                            {rupiah(total)}
                                            {tipe === 'dp' && <span style={{ fontSize: 14, fontWeight: 500, color: 'var(--text-3)' }}> DP</span>}
                                        </strong>
                                    </>
                                ) : (
                                    <>
                                        Belum ada jam dipilih
                                        <strong>-</strong>
                                    </>
                                )}
                            </p>
                            <button className="btn btn-aksen" type="submit" disabled={!siap || mengirim}>
                                {mengirim && <LoaderCircle size={18} className="animate-spin" />}
                                {mengirim ? 'Memproses...' : 'Lanjut bayar'}
                            </button>
                        </div>
                        {tampilkanSetuju && (
                            <p className="bk-setuju">
                                Dengan menekan Lanjut bayar, berarti setuju dengan{' '}
                                {adaSyarat && (
                                    <button type="button" onClick={() => onBukaInfo('syarat')}>
                                        Syarat dan Ketentuan
                                    </button>
                                )}
                                {adaSyarat && adaPembatalan && ' serta '}
                                {adaPembatalan && (
                                    <button type="button" onClick={() => onBukaInfo('pembatalan')}>
                                        Kebijakan Pembatalan
                                    </button>
                                )}
                                .
                            </p>
                        )}
                    </div>
                </form>
            </div>
        </div>
    );
}
