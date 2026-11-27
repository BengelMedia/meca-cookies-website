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
                'footer': '1.6fr 1fr 1.25fr',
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
            },
            colors: {
                primary: {
                    150: '#EBF8EE',
                    200: '#E4F3E7',
                    900: '#013E1F',
                    DEFAULT: '#006B2E',
                },
                secondary: {
                    900: '#A80F17',
                    DEFAULT: '#D2141D',
                },
                dark: '#191F26',
                muted: '#5B6168',
                light: '#F5F7F6',
                line: '#DEE3DE',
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
                    maxWidth: '80rem',
                    marginLeft: 'auto',
                    marginRight: 'auto',
                    paddingLeft: '1.125rem',
                    paddingRight: '1.125rem',
                    [`@media (min-width: ${theme('screens.sm')})`]: {
                        paddingLeft: '1.5rem',
                        paddingRight: '1.5rem',
                    },
                    [`@media (min-width: ${theme('screens.lg')})`]: {
                        paddingLeft: '2.5rem',
                        paddingRight: '2.5rem',
                    },
                },
            });
        },
    ],
}
