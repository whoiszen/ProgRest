import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    bg:              '#0D0D1A',
                    surface:         '#13132B',
                    'surface-2':     '#1A1A3A',
                    border:          '#2A2A5A',
                    purple:          '#7C3AED',
                    'purple-light':  '#A78BFA',
                    'purple-dim':    '#4C1D95',
                    silver:          '#A1A1AA',
                    gold:            '#FBBF24',
                    danger:          '#EF4444',
                    success:         '#22C55E',
                    info:            '#38BDF8',
                },
            },
            fontFamily: {
                game: ['"Rajdhani"', '"Exo 2"', ...defaultTheme.fontFamily.sans],
                sans: ['"Exo 2"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                glow:    '0 0 20px rgba(124, 58, 237, 0.5)',
                'glow-sm': '0 0 10px rgba(124, 58, 237, 0.35)',
                'glow-gold': '0 0 16px rgba(251, 191, 36, 0.4)',
            },
            backgroundImage: {
                'rank-sss': 'linear-gradient(135deg, #FBBF24, #7C3AED)',
                'hero-pattern': 'radial-gradient(ellipse at top, #1A1A3A 0%, #0D0D1A 70%)',
            },
            animation: {
                'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
                'slide-up': 'slideUp 0.3s ease-out',
            },
            keyframes: {
                pulseGlow: {
                    '0%, 100%': { boxShadow: '0 0 10px rgba(124,58,237,0.3)' },
                    '50%':      { boxShadow: '0 0 25px rgba(124,58,237,0.7)' },
                },
                slideUp: {
                    from: { opacity: '0', transform: 'translateY(12px)' },
                    to:   { opacity: '1', transform: 'translateY(0)' },
                },
            },
        },
    },
    plugins: [],
};
