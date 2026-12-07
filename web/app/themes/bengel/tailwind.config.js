module.exports = {
    content: [
        './*.php',
        './Components/**/*.{php,scss,twig}',
        './inc/**/*.{php,scss,twig}',
        './ts/**/*.{ts,scss}',
        './scss/**/*.scss',
        './safelist.txt',
    ],
    theme: {
        extend: {
            gridTemplateColumns: {
                'footer': '1.6fr 1fr 1fr 1.25fr',
            },
            maxWidth: {
                'artikel': '52.5rem',
            },
            minHeight: {
                'hero': '32.5rem',
            },
            objectPosition: {
                'hero': '50% 56%',
            },
            fontSize: {
                'xs': ['0.8125rem', {lineHeight: '1.25rem'}],
                'sm': ['0.9375rem', {lineHeight: '1.5rem'}],
                'base': ['1.0625rem', {lineHeight: '1.75rem'}],
                'lg': ['1.1875rem', {lineHeight: '1.75rem'}],
            },
            fontFamily: {
                'primary': ['var(--font-primary)', 'sans-serif'],
                'header': ['var(--font-header)', 'sans-serif'],
                'hand': ['var(--font-hand)', 'cursive'],
            },
            borderWidth: {
                '2.5': '2.5px',
                '3': '3px',
            },
            colors: {
                primary: {
                    200: '#FFD3DD',
                    300: '#FF8FA7',
                    400: '#FF6B8B',
                    900: '#B0284F',
                    950: '#8E1F43',
                    DEFAULT: 'var(--color-primary)',
                },
                secondary: {
                    200: '#FFE3A3',
                    DEFAULT: '#FFC857',
                },
                mint: {
                    400: '#A7E0C2',
                    DEFAULT: '#CDEFDC',
                },
                sky: {
                    400: '#5BC0F8',
                    900: '#1F5E85',
                    DEFAULT: '#D7F1FF',
                },
                dark: '#3C1F14',
                muted: '#6B4A3C',
                light: '#FFF7ED',
                line: '#3C1F14',
            },
        },
        screens: {
            'sm': '576px',
            'md': '768px',
            'lg': '992px',
            'xl': '1200px',
            '2xl': '1400px',
        }
    },
    corePlugins: {
        container: false,
    },
    plugins: [
        function ({addComponents, theme}) {
            addComponents({
                '.container': {
                    width: '100%',
                    maxWidth: '80.5rem',
                    marginLeft: 'auto',
                    marginRight: 'auto',
                    paddingLeft: '1rem',
                    paddingRight: '1rem',
                    [`@media (min-width: ${theme('screens.sm')})`]: {
                        paddingLeft: '1.5rem',
                        paddingRight: '1.5rem',
                    },
                },
            });
        },
    ],
}
