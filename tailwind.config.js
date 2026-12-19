import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import animate from 'tailwindcss-animate';

/** Admin palette color backed by a CSS variable holding "R G B" channels. */
const v = (nama) => `rgb(var(--c-${nama}) / <alpha-value>)`;

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        // React admin app (tenant admin + superadmin, Inertia) uses Tailwind.
        './resources/js/admin/**/*.{ts,tsx}',
        // React customer booking page (tenant domain).
        './resources/js/booking/**/*.{ts,tsx}',
        // The rest of resources/js/**/*.tsx is deliberately NOT scanned: the
        // public React pages are styled by the Fuzio template CSS in
        // resources/fuzio/, not Tailwind.
    ],

    theme: {
        extend: {
            colors: {
                // Every admin color is a CSS variable (RGB channels) so the
                // superadmin area can swap palettes without touching tenant
                // admin. Default values live in resources/css/app.css (:root),
                // the superadmin palette under html[data-area="superadmin"].
                cream: { DEFAULT: v('cream'), dark: v('cream-dark'), deep: v('cream-deep') },
                sand: v('sand'),
                brown: { DEFAULT: '#7C5C3A', light: '#A07850' },
                green: { DEFAULT: v('green'), mid: v('green-mid'), light: v('green-light'), pale: v('green-pale') },
                gold: { DEFAULT: v('gold'), pale: v('gold-pale') },
                plum: { DEFAULT: v('plum'), pale: v('plum-pale') },
                ink: { DEFAULT: v('ink'), mid: v('ink-mid'), soft: v('ink-soft') },
                danger: { DEFAULT: v('danger'), pale: v('danger-pale') },
                amber: { DEFAULT: v('amber'), pale: v('amber-pale') },
                // shadcn/ui semantic colors for the React admin app
                // (resources/js/admin/components/ui).
                background: v('background'),
                foreground: v('foreground'),
                card: { DEFAULT: v('card'), foreground: v('card-foreground') },
                popover: { DEFAULT: v('card'), foreground: v('card-foreground') },
                primary: { DEFAULT: v('primary'), foreground: v('primary-foreground'), hover: v('primary-hover'), pale: v('primary-pale') },
                secondary: { DEFAULT: v('secondary'), foreground: v('foreground') },
                muted: { DEFAULT: v('muted'), foreground: v('muted-foreground') },
                accent: { DEFAULT: v('accent'), foreground: v('foreground') },
                destructive: { DEFAULT: v('danger'), foreground: v('primary-foreground') },
                border: v('border'),
                input: v('input'),
                ring: v('ring'),
                // Brand hijau resmi greendeahan.com (situs korporat lama),
                // dipakai homepage platform di resources/views/pages/home.blade.php.
                brand: {
                    50: '#f3faf3',
                    100: '#e8f5e9',
                    200: '#c8e6c9',
                    300: '#94c99a',
                    400: '#4caf50',
                    DEFAULT: '#006400',
                    dark: '#004d00',
                    light: '#e8f5e9',
                },
            },
            fontFamily: {
                display: ['var(--font-display)', ...defaultTheme.fontFamily.serif],
                sans: ['var(--font-sans)', ...defaultTheme.fontFamily.sans],
                // Font asli homepage greendeahan.com (Inter untuk body, DM
                // Mono untuk heading), lihat pages/home.blade.php.
                marketing: ['Inter', ...defaultTheme.fontFamily.sans],
                'marketing-display': ['Manrope', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                card: 'var(--radius-card)',
            },
            boxShadow: {
                card: 'var(--shadow-card)',
            },
        },
    },

    // TIDAK ADA require('daisyui') DI SINI
    plugins: [forms, animate],
};
