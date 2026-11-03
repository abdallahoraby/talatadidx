/**
 * NOTE: color hex values were transcribed from the shared design-system
 * screenshot. Please double-check every value in this file against the
 * Figma source before this goes to production — small-swatch OCR is
 * error-prone and these need to be pixel-perfect.
 */
module.exports = {
	content: [
		'./*.php',
		'./template-parts/**/*.php',
		'./inc/**/*.php',
		'./src/js/**/*.js',
	],
	theme: {
		// The desktop layout (lg) starts at 768px, as on the new home page, so
		// widths between 768 and 1439 keep the desktop arrangement instead of
		// collapsing to tablet. Exact 1440 values (80px margins, Figma px
		// widths and type) sit behind xl.
		screens: {
			md: '768px', // Tablet type and spacing
			lg: '768px', // Desktop layout
			xl: '1440px', // Full desktop (Figma frame)
		},
		container: {
			center: true,
			padding: {
				DEFAULT: '16px', // Mobile margin
				md: '32px', // Tablet margin
				xl: '80px', // Desktop margin
			},
		},
		extend: {
			colors: {
				neutral: {
					50: '#F9FAFB',
					100: '#F2F2F2',
					200: '#E9EAEA',
					300: '#CCCCCC',
					400: '#999999',
					500: '#737373',
					600: '#525252',
					700: '#3B3B3B',
					800: '#282828',
					900: '#1A1A1A',
					950: '#000000',
				},
				primary: {
					50: '#F0F9FF',
					100: '#DDF3FE',
					200: '#BCE7FE', // Figma cyan/200
					300: '#8BD7FD',
					400: '#35C3FC',
					500: '#00A1D5',
					600: '#188DBA',
					700: '#116F94',
					800: '#0B5978',
					900: '#084A65',
					950: '#032B3C',
				},
				secondary: {
					50: '#FFF4EF',
					100: '#FEE7DC',
					200: '#FDD2BD',
					300: '#FCB48F',
					400: '#FB8948',
					500: '#F2701D',
					600: '#CE5B17',
					700: '#A74610',
					800: '#89360D',
					900: '#732C07',
					950: '#451803',
				},
				error: {
					50: '#FDE8E8',
					100: '#FBD0D0',
					200: '#F7A1A1',
					300: '#F37272',
					400: '#EF4343',
					500: '#EF4444',
					600: '#BC1010',
					700: '#8D0C0C',
					800: '#5E0808',
					900: '#2F0404',
					950: '#170202',
				},
				success: {
					50: '#E9FBF0',
					100: '#D3F8E1',
					200: '#A8F0C2',
					300: '#7CE9A4',
					400: '#51E186',
					500: '#22C55E',
					600: '#1EAE53',
					700: '#16833E',
					800: '#0F5729',
					900: '#072C15',
					950: '#04160A',
				},
				warning: {
					50: '#FEFAE6',
					100: '#FEF4CD',
					200: '#FDE99B',
					300: '#FCDE69',
					400: '#FBD437',
					500: '#FACC15',
					600: '#C8A104',
					700: '#967803',
					800: '#645002',
					900: '#322801',
					950: '#191401',
				},
			},
			// Figma card gradient: light cyan on the left, darker blue on the right.
			backgroundImage: {
				'brand-gradient': 'linear-gradient(90deg, #00B4D8 0%, #0077B6 100%)',
			},
			fontFamily: {
				display: [ '"Bebas Neue"', 'sans-serif' ],
				sans: [ '"Inter"', 'sans-serif' ],
				poppins: [ '"Poppins"', '"Inter"', 'sans-serif' ],
				grotesk: [ '"Space Grotesk"', '"Inter"', 'sans-serif' ],
			},
			fontSize: {
				// Bumped so text-lg renders at a consistent, larger 1.5rem.
				lg: [ '1.5rem', '1.75rem' ],
				xl: [ '1.25rem', '1.75rem' ],
				'6xl': [ '4rem', '1' ],

				// Display / Bebas Neue — [font-size, line-height]
				'display-80': [ '80px', '48px' ],
				// Per Figma inspector on the hero H1: 64px/70px line-height, 1px letter-spacing
				// (corrects the 57px line-height originally transcribed from the type-scale screenshot).
				'display-64': [ '64px', { lineHeight: '70px', letterSpacing: '1px' } ],
				'display-52': [ '52px', '54px' ],
				'display-40': [ '40px', '40px' ],
				'display-30': [ '30px', '30px' ],
				'display-24': [ '24px', '24px' ],
				'display-20': [ '20px', '20px' ],

				// Headings / Inter — PLACEHOLDER sizes, replace once exact figures are provided
				h1: [ '48px', '56px' ],
				h2: [ '36px', '44px' ],
				h3: [ '28px', '36px' ],
				h4: [ '22px', '30px' ],
				h5: [ '18px', '26px' ],

				'2xl-140': [ '2rem', '140%' ],
				'1rem': [ '1rem', '140%' ],

				// Body & Small / Inter
				paragraph: [ '16px', '24px' ],
				caption: [ '14px', '20px' ],
				custom: [ '12px', '18px' ],
				span: [ '10px', '14px' ],
			},
			fontWeight: {
				light: '300',
				medium: '500',
				bold: '700',
			},
			maxWidth: {
				'7xl': '109rem',
			},
			// "Gaps" scale from the design system — kept separate from the
			// default spacing scale (which already matches "Item spacing").
			gap: {
				xs: '6px',
				sm: '12px',
				md: '16px',
				base: '22px',
				lg: '24px',
				xl: '30px',
				'2xl': '32px',
				'3xl': '40px',
			},
			keyframes: {
				marquee: {
					'0%': { transform: 'translateX(0)' },
					'100%': { transform: 'translateX(-50%)' },
				},
			},
			animation: {
				marquee: 'marquee 30s linear infinite',
			},
		},
	},
	plugins: [],
};
