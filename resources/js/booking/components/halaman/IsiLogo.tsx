interface IsiLogoProps {
    url: string | null;
    /** The file is a one-color symbol (ready-made logo): draw it in the current text color. */
    simbol: boolean;
    nama: string;
}

/** Content of the square logo tile: ready-made symbol, uploaded logo, or the first letter of the name. */
export default function IsiLogo({ url, simbol, nama }: IsiLogoProps) {
    if (!url) {
        return <>{nama.trim().charAt(0).toUpperCase()}</>;
    }

    if (simbol) {
        const mask = `url("${url}") center / contain no-repeat`;

        return <span style={{ display: 'block', width: '100%', height: '100%', background: 'currentColor', mask, WebkitMask: mask }} />;
    }

    return <img src={url} alt="" />;
}
