/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                // Semantic tokens — resolved from CSS variables so a single
                // class works across the dark (default) and light themes.
                bg: 'var(--c-bg)',
                'bg-elev': 'var(--c-bg-elev)',
                surface: 'var(--c-surface)',
                'surface-solid': 'var(--c-surface-solid)',
                line: 'var(--c-border)',
                content: 'var(--c-text)',
                muted: 'var(--c-text-muted)',
                faint: 'var(--c-text-faint)',
                primary: {
                    DEFAULT: 'var(--c-primary)',
                    hover: 'var(--c-primary-hover)',
                    soft: 'var(--c-primary-soft)',
                    contrast: 'var(--c-primary-contrast)',
                },
                accent: 'var(--c-accent)',
                positive: 'var(--c-positive)',
                negative: 'var(--c-negative)',
                warning: 'var(--c-warning)',
                info: 'var(--c-info)',
            },
            fontFamily: {
                sans: ['InterVariable', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['"Plus Jakarta Sans Variable"', '"Plus Jakarta Sans"', 'InterVariable', 'sans-serif'],
                mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
            },
            borderRadius: {
                xl: '0.875rem',
                '2xl': '1.125rem',
                '3xl': '1.5rem',
            },
            boxShadow: {
                soft: '0 1px 2px rgba(0,0,0,0.04), 0 8px 24px -12px rgba(16,18,27,0.18)',
                card: '0 1px 3px rgba(0,0,0,0.06), 0 12px 40px -16px rgba(16,18,27,0.24)',
                glow: '0 0 0 1px var(--c-primary-ring), 0 12px 40px -12px var(--c-primary-glow)',
                'glow-lg': '0 20px 60px -18px var(--c-primary-glow)',
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(135deg, var(--c-primary) 0%, var(--c-accent) 100%)',
                'brand-radial': 'radial-gradient(1200px 600px at 15% -10%, var(--c-primary-glow), transparent 60%)',
            },
            backdropBlur: {
                xs: '2px',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                shimmer: {
                    '100%': { transform: 'translateX(100%)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.5s cubic-bezier(0.22, 1, 0.36, 1) both',
                shimmer: 'shimmer 1.6s infinite',
            },
        },
    },
    plugins: [],
};
