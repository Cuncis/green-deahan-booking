import { ChevronDown } from 'lucide-react';
import { Fragment, useEffect, useState } from 'react';
import { api, dibatalkan, GalatApi } from '../../lib/api';
import { rupiah } from '../../lib/aksen';
import type { Lapangan, PilihanTanggal, Slot } from '../../lib/types';

interface Props {
    lapangan: Lapangan[];
    tanggalPilihan: PilihanTanggal[];
    namaCabang: Record<number, string>;
    onPilihSlot: (lapanganId: number, tanggal: string, slotId: number) => void;
}

const kapital = (teks: string) => teks.charAt(0).toUpperCase() + teks.slice(1);

function JadwalLapangan({ lapangan, tanggalPilihan, onPilihSlot }: { lapangan: Lapangan; tanggalPilihan: PilihanTanggal[]; onPilihSlot: Props['onPilihSlot'] }) {
    const [tanggal, setTanggal] = useState(tanggalPilihan[0]?.tanggal ?? '');
    const [slot, setSlot] = useState<Slot[] | null>(null);
    const [galat, setGalat] = useState<string | null>(null);
    const [ulang, setUlang] = useState(0);

    useEffect(() => {
        const pembatal = new AbortController();
        setSlot(null);
        setGalat(null);
        api<{ data: Slot[] }>(`/api/booking/lapangan/${lapangan.id}/slot?tanggal=${tanggal}`, { signal: pembatal.signal })
            .then((hasil) => setSlot(hasil.data))
            .catch((galatApi) => {
                if (!dibatalkan(galatApi)) {
                    setGalat(galatApi instanceof GalatApi ? galatApi.message : 'Jadwal gagal dimuat.');
                }
            });

        return () => pembatal.abort();
    }, [lapangan.id, tanggal, ulang]);

    return (
        <div className="jd-isi">
            <div className="jd-tanggal bk-dates" role="group" aria-label={`Tanggal untuk ${lapangan.nama}`}>
                {tanggalPilihan.map((item) => (
                    <button key={item.tanggal} type="button" className="bk-chip bk-date" aria-pressed={item.tanggal === tanggal} aria-label={item.label} onClick={() => setTanggal(item.tanggal)}>
                        <small>{item.hari}</small>
                        <b>{item.angka}</b>
                    </button>
                ))}
            </div>
            {galat ? (
                <p className="jd-pesan">
                    {galat}{' '}
                    <button type="button" className="aksi-link" onClick={() => setUlang((n) => n + 1)}>
                        Coba lagi
                    </button>
                </p>
            ) : !slot ? (
                <p className="jd-pesan">Memuat jadwal...</p>
            ) : slot.length === 0 ? (
                <p className="jd-pesan">Belum ada jadwal di tanggal ini.</p>
            ) : (
                <div className="jd-slots">
                    {slot.map((item) =>
                        item.tersedia ? (
                            <button
                                key={item.id}
                                type="button"
                                className="jd-slot tersedia"
                                aria-label={`Booking ${lapangan.nama} jam ${item.jam_mulai}`}
                                onClick={() => onPilihSlot(lapangan.id, tanggal, item.id)}
                            >
                                <b>{item.jam_mulai}</b>
                                <small>Tersedia</small>
                            </button>
                        ) : (
                            <div key={item.id} className={`jd-slot ${item.status}`}>
                                <b>{item.jam_mulai}</b>
                                <small>{item.status === 'terisi' ? 'Terpesan' : item.status === 'lewat' ? 'Lewat' : 'Tutup'}</small>
                            </div>
                        ),
                    )}
                </div>
            )}
            <div className="jd-legenda" aria-hidden="true">
                <span style={{ '--c': 'var(--aksen-tulis, var(--aksen))' } as React.CSSProperties}>Tersedia, klik untuk booking</span>
                <span style={{ '--c': 'var(--redup, #3a3a40)' } as React.CSSProperties}>Terpesan</span>
                <span style={{ '--c': 'transparent', boxShadow: 'none' } as React.CSSProperties}>Lewat atau tutup</span>
            </div>
        </div>
    );
}

/**
 * Court list with price per hour. "Lihat jadwal" opens the live schedule
 * of that court; tapping a free hour opens the booking drawer with that
 * hour already held.
 */
export default function TabelJadwal({ lapangan, tanggalPilihan, namaCabang, onPilihSlot }: Props) {
    const [terbuka, setTerbuka] = useState<number | null>(null);
    const [pernahDibuka, setPernahDibuka] = useState<Set<number>>(new Set());

    const alihkan = (id: number) => {
        setTerbuka((lama) => (lama === id ? null : id));
        setPernahDibuka((lama) => new Set(lama).add(id));
    };

    return (
        <div className="tabel-wrap">
            <table className="tabel">
                <thead>
                    <tr>
                        <th scope="col">Lapangan</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Harga per jam</th>
                        <th scope="col">Jadwal</th>
                    </tr>
                </thead>
                <tbody>
                    {lapangan.map((item) => {
                        const buka = terbuka === item.id;
                        const idPanel = `jadwal-${item.id}`;

                        return (
                            <Fragment key={item.id}>
                                <tr>
                                    <td>
                                        <b>{item.nama}</b>
                                        {item.cabangId && namaCabang[item.cabangId] && <div style={{ fontSize: 14, color: 'var(--text-3)' }}>{namaCabang[item.cabangId]}</div>}
                                    </td>
                                    <td>
                                        <span className="tag">{kapital(item.jenis)}</span>
                                    </td>
                                    <td>
                                        <b>{rupiah(item.hargaPerJam)}</b>
                                    </td>
                                    <td>
                                        <button type="button" className="aksi-link" aria-expanded={buka} aria-controls={idPanel} onClick={() => alihkan(item.id)}>
                                            {buka ? 'Tutup jadwal' : 'Lihat jadwal'}
                                            <ChevronDown size={16} className="aksi-chev" aria-hidden="true" />
                                        </button>
                                    </td>
                                </tr>
                                <tr className={`jd-row${buka ? ' buka' : ''}`}>
                                    <td colSpan={4}>
                                        <div className="jd-wrap" id={idPanel}>
                                            <div className="jd-inner" inert={!buka}>
                                                {pernahDibuka.has(item.id) && <JadwalLapangan lapangan={item} tanggalPilihan={tanggalPilihan} onPilihSlot={onPilihSlot} />}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </Fragment>
                        );
                    })}
                </tbody>
            </table>
        </div>
    );
}
