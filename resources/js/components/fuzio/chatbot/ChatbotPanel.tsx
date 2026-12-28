import type { FormEvent, KeyboardEvent, RefObject } from 'react';
import { useCallback, useEffect, useLayoutEffect, useRef, useState } from 'react';
import { waLink } from '../../../data/greendeahan';
import WhatsAppIcon from '../elements/WhatsAppIcon';
import type { BatasChat } from './useChatbot';
import { useChatbot } from './useChatbot';

interface Props {
    batas: BatasChat;
    ambilFokus: boolean;
    onTutup: () => void;
    tombol: RefObject<HTMLButtonElement | null>;
}

const SAPAAN = 'Halo! Ada yang bisa saya bantu soal lapangan olahraga?';

const CONTOH = ['Berapa lama membangun lapangan futsal?', 'Bagaimana cara minta penawaran?', 'Apakah ada garansi?', 'Apakah bisa membangun di luar Jawa?'];

/** Same breakpoint as gd-chatbot.css: below it the popup fills the screen. */
const LAYAR_PENUH = '(max-width: 767.98px)';

/** Popups that sit above the chat and handle Escape themselves. */
const LAPISAN_ATAS = '.gd-popup-latar, .galeri-modal';

const ikon = { viewBox: '0 0 24 24', width: 22, height: 22, fill: 'none', stroke: 'currentColor', strokeWidth: 1.8, strokeLinecap: 'round', strokeLinejoin: 'round', 'aria-hidden': true } as const;

export default function ChatbotPanel({ batas, ambilFokus, onTutup, tombol }: Props) {
    const { pesan, status, penuh, pengumuman, kirim, berhenti, mulaiBaru } = useChatbot(batas);
    const [teks, setTeks] = useState('');
    const [layarPenuh, setLayarPenuh] = useState(() => window.matchMedia(LAYAR_PENUH).matches);
    const panel = useRef<HTMLDivElement>(null);
    const daftar = useRef<HTMLDivElement>(null);
    const kolom = useRef<HTMLTextAreaElement>(null);
    const ikutiBawah = useRef(true);
    const sibuk = status !== 'siap';
    const pertanyaanTerakhir = pesan.filter((satu) => satu.peran === 'user').pop()?.isi;

    const tutup = useCallback(() => {
        onTutup();
        // The button is hidden behind the full-screen popup until this render is done.
        window.setTimeout(() => tombol.current?.focus({ preventScroll: true }), 0);
    }, [onTutup, tombol]);

    useEffect(() => {
        const media = window.matchMedia(LAYAR_PENUH);
        const ubah = () => setLayarPenuh(media.matches);
        media.addEventListener('change', ubah);

        // On a phone, focusing the text box would open the keyboard over the welcome text.
        if (ambilFokus) (media.matches ? panel.current : kolom.current)?.focus({ preventScroll: true });

        return () => media.removeEventListener('change', ubah);
    }, [ambilFokus]);

    useEffect(() => {
        const tekan = (event: globalThis.KeyboardEvent) => {
            if (event.key === 'Escape' && !document.querySelector(LAPISAN_ATAS)) tutup();
        };
        // Capture: runs before the banner closes itself on the same key press.
        document.addEventListener('keydown', tekan, true);

        return () => document.removeEventListener('keydown', tekan, true);
    }, [tutup]);

    // The visual viewport shrinks when the phone keyboard opens; the popup follows it.
    useEffect(() => {
        const layar = window.visualViewport;
        const elemen = panel.current;
        if (!layarPenuh || !layar || !elemen) return;

        const sesuaikan = () => {
            elemen.style.setProperty('--gd-chat-tinggi', `${layar.height}px`);
            elemen.style.setProperty('--gd-chat-atas', `${layar.offsetTop}px`);
            if (kolom.current === document.activeElement && ikutiBawah.current && daftar.current) daftar.current.scrollTop = daftar.current.scrollHeight;
        };
        sesuaikan();
        layar.addEventListener('resize', sesuaikan);
        layar.addEventListener('scroll', sesuaikan);

        return () => {
            layar.removeEventListener('resize', sesuaikan);
            layar.removeEventListener('scroll', sesuaikan);
        };
    }, [layarPenuh]);

    useLayoutEffect(() => {
        if (pesan.length > 0 && ikutiBawah.current && daftar.current) daftar.current.scrollTop = daftar.current.scrollHeight;
    }, [pesan, status]);

    const kirimTeks = (isi: string) => {
        if (sibuk || penuh || isi.trim() === '') return;
        ikutiBawah.current = true;
        setTeks('');
        void kirim(isi);
        // The clicked example disappears, so keep focus inside the popup.
        (layarPenuh ? panel.current : kolom.current)?.focus({ preventScroll: true });
    };

    const ajukan = (event: FormEvent) => {
        event.preventDefault();
        kirimTeks(teks);
    };

    const tekanKolom = (event: KeyboardEvent<HTMLTextAreaElement>) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.nativeEvent.isComposing) {
            event.preventDefault();
            kirimTeks(teks);
        }
    };

    /** Full screen covers the page, so Tab must stay inside. */
    const jagaFokus = (event: KeyboardEvent<HTMLDivElement>) => {
        if (event.key !== 'Tab' || !layarPenuh || !panel.current) return;

        const bisaFokus = [...panel.current.querySelectorAll<HTMLElement>('button:not(:disabled), a[href], textarea:not(:disabled), [tabindex="0"]')];
        const awal = bisaFokus[0];
        const akhir = bisaFokus[bisaFokus.length - 1];

        if (event.shiftKey && (document.activeElement === awal || document.activeElement === panel.current)) {
            event.preventDefault();
            akhir?.focus();
        } else if (!event.shiftKey && document.activeElement === akhir) {
            event.preventDefault();
            awal?.focus();
        }
    };

    const chatBaru = () => {
        mulaiBaru();
        setTeks('');
        ikutiBawah.current = true;
        (layarPenuh ? panel.current : kolom.current)?.focus({ preventScroll: true });
    };

    return (
        <div ref={panel} id="gd-chat-panel" className="gd-chat-panel" role="dialog" aria-modal={layarPenuh} aria-labelledby="gd-chat-judul" tabIndex={-1} onKeyDown={jagaFokus}>
            <div className="gd-chat-kepala">
                <div className="gd-chat-nama">
                    <strong id="gd-chat-judul">Asisten Green Deahan</strong>
                    <span>Asisten AI, bukan staf</span>
                </div>
                <button type="button" className="gd-chat-ikon" aria-label="Mulai chat baru" title="Mulai chat baru" onClick={chatBaru} disabled={pesan.length === 0}>
                    <svg {...ikon}>
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                </button>
                <button type="button" className="gd-chat-ikon" aria-label="Tutup chat" title="Tutup chat" onClick={tutup}>
                    <svg {...ikon}>
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div
                ref={daftar}
                className="gd-chat-daftar"
                tabIndex={0}
                role="region"
                aria-label="Isi percakapan"
                onScroll={(event) => {
                    const { scrollHeight, scrollTop, clientHeight } = event.currentTarget;
                    ikutiBawah.current = scrollHeight - scrollTop - clientHeight < 48;
                }}
            >
                <p className="gd-chat-pesan gd-chat-asisten">{SAPAAN}</p>
                {pesan.length === 0 && (
                    <div className="gd-chat-contoh">
                        {CONTOH.map((contoh) => (
                            <button key={contoh} type="button" onClick={() => kirimTeks(contoh)}>
                                {contoh}
                            </button>
                        ))}
                    </div>
                )}
                {pesan.map((satu) =>
                    satu.peran === 'user' ? (
                        <p key={satu.id} className="gd-chat-pesan gd-chat-pengunjung">
                            <span className="gd-chat-sr">Anda: </span>
                            {satu.isi}
                        </p>
                    ) : (
                        <div key={satu.id} className="gd-chat-jawaban">
                            {satu.isi !== '' && (
                                <p className="gd-chat-pesan gd-chat-asisten">
                                    <span className="gd-chat-sr">Asisten: </span>
                                    {satu.isi}
                                </p>
                            )}
                            {satu.galat && <p className="gd-chat-galat">{satu.galat}</p>}
                        </div>
                    ),
                )}
                {status === 'menunggu' && (
                    <p className="gd-chat-pesan gd-chat-asisten gd-chat-mengetik">
                        <span className="gd-chat-sr">Asisten sedang mengetik</span>
                        <i aria-hidden="true" />
                        <i aria-hidden="true" />
                        <i aria-hidden="true" />
                    </p>
                )}
            </div>
            <div className="gd-chat-sr" role="status">
                {pengumuman}
            </div>

            <div className="gd-chat-kaki">
                <a
                    className="gd-chat-wa"
                    href={waLink(pertanyaanTerakhir ? `Halo Green Deahan, saya ingin bertanya: ${pertanyaanTerakhir}` : 'Halo Green Deahan, saya ingin bertanya soal lapangan olahraga.')}
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <WhatsAppIcon size={18} />
                    Chat WhatsApp
                </a>
                {penuh && !sibuk ? (
                    <div className="gd-chat-penuh">
                        <p>Percakapan ini sudah mencapai {batas.maksPertanyaan} pertanyaan.</p>
                        <button type="button" onClick={chatBaru}>
                            Mulai chat baru
                        </button>
                    </div>
                ) : (
                    <form className="gd-chat-form" onSubmit={ajukan}>
                        <textarea
                            ref={kolom}
                            rows={1}
                            value={teks}
                            maxLength={batas.maksKarakter}
                            placeholder="Tulis pertanyaan Anda"
                            aria-label="Pertanyaan Anda"
                            enterKeyHint="send"
                            onChange={(event) => setTeks(event.target.value)}
                            onKeyDown={tekanKolom}
                        />
                        {sibuk ? (
                            <button type="button" className="gd-chat-kirim gd-chat-stop" aria-label="Hentikan jawaban" title="Hentikan jawaban" onClick={berhenti}>
                                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                                    <rect x="6" y="6" width="12" height="12" rx="2" fill="currentColor" />
                                </svg>
                            </button>
                        ) : (
                            <button type="submit" className="gd-chat-kirim" aria-label="Kirim pertanyaan" title="Kirim pertanyaan" disabled={teks.trim() === ''}>
                                <svg {...ikon}>
                                    <path d="M12 19V5" />
                                    <path d="M5 12l7-7 7 7" />
                                </svg>
                            </button>
                        )}
                    </form>
                )}
                <p className="gd-chat-catatan">
                    Jawaban AI bisa keliru. Jangan kirim data pribadi.{' '}
                    <a href="/kebijakan-privasi" target="_blank" rel="noopener">
                        Kebijakan Privasi
                    </a>
                </p>
            </div>
        </div>
    );
}
