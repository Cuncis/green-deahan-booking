import type { InputHTMLAttributes, ReactNode } from 'react';
import { cn } from '../../lib/utils';
import { Input } from '../ui/input';

interface InputIkonProps extends InputHTMLAttributes<HTMLInputElement> {
    /** Icon in the tile on the left (about 18px). */
    ikon: ReactNode;
    /** Icon color, e.g. a brand color. Follows the text color when empty. */
    warnaIkon?: string;
}

/** Text input with an icon tile attached on the left. The tile is decorative, the label still names the field. */
export default function InputIkon({ ikon, warnaIkon, className, ...props }: InputIkonProps) {
    return (
        <div className="relative">
            <span
                className="pointer-events-none absolute inset-y-px left-px flex w-11 items-center justify-center rounded-l-[4px] border-r border-border bg-muted text-ink-mid [&_svg]:size-[18px]"
                style={warnaIkon ? { color: warnaIkon } : undefined}
                aria-hidden="true"
            >
                {ikon}
            </span>
            <Input className={cn('pl-14', className)} {...props} />
        </div>
    );
}
