/** @type {import('tailwindcss').Config} */
module.exports = {
	darkMode: [ 'class' ],
	// Scopes every utility under the plugin's root elements so the plugin's CSS
	// can never leak into wp-admin or the theme.
	important: '.rtbp-root',
	corePlugins: {
		// Preflight styles every element on the page (`body`, `h1`, `ul`, `button`…):
		// in wp-admin that reaches WordPress' own menu and admin bar, on a guest page
		// the theme. src/scoped-reset.css does the same job inside `.rtbp-root` only.
		preflight: false,
		// `.container` is not scoped by `important`, and nothing here uses it.
		container: false,
	},
	// Templates too: the room type page and the embeds are server-rendered.
	content: [ './src/**/*.{js,jsx,ts,tsx}', './templates/**/*.php' ],
	// Classes add-on screens (Pro, client) rely on although the free app may
	// stop using them: add-on bundles are not scanned, so only what free
	// compiles exists (ADR-015). Keep this list small.
	safelist: [
		'md:flex-row',
		'md:items-center',
		'md:gap-4',
		'xl:grid-cols-5',
		// Pro's Rooms and Room availability report tabs (moved out of free).
		'-top-2.5',
		'divide-dashed',
		'gap-x-8',
		'gap-y-4',
		'h-[4.25rem]',
		'h-[5.5rem]',
		'w-[7.5rem]',
		'md:gap-6',
		'md:w-48',
		'pb-5',
		'tracking-[0.06em]',
		// Pro's availability calendar and blocked dates (moved out of free).
		'min-w-[3rem]',
		// Pro: Move to another room / Extend stay dialogs.
		'hover:border-border',
		'max-h-[50vh]',
		'min-h-[4.5rem]',
	],
	theme: {
		extend: {
			colors: {
				border: 'var(--border)',
				input: 'var(--input)',
				ring: 'var(--ring)',
				background: 'var(--background)',
				foreground: 'var(--foreground)',
				primary: {
					DEFAULT: 'var(--primary)',
					foreground: 'var(--primary-foreground)',
					hover: 'var(--primary-hover)',
					soft: 'var(--primary-soft)',
					softer: 'var(--primary-softer)',
				},
				app: 'var(--app-bg)',
				heading: 'var(--heading)',
				success: {
					DEFAULT: 'var(--success)',
					soft: 'var(--success-soft)',
				},
				warning: {
					DEFAULT: 'var(--warning)',
					soft: 'var(--warning-soft)',
				},
				info: {
					DEFAULT: 'var(--info)',
					soft: 'var(--info-soft)',
				},
				caution: {
					DEFAULT: 'var(--caution)',
					soft: 'var(--caution-soft)',
				},
				secondary: {
					DEFAULT: 'var(--secondary)',
					foreground: 'var(--secondary-foreground)',
				},
				destructive: {
					DEFAULT: 'var(--destructive)',
					foreground: 'var(--destructive-foreground)',
					soft: 'var(--destructive-soft)',
				},
				muted: {
					DEFAULT: 'var(--muted)',
					foreground: 'var(--muted-foreground)',
				},
				accent: {
					DEFAULT: 'var(--accent)',
					foreground: 'var(--accent-foreground)',
				},
				popover: {
					DEFAULT: 'var(--popover)',
					foreground: 'var(--popover-foreground)',
				},
				card: {
					DEFAULT: 'var(--card)',
					foreground: 'var(--card-foreground)',
				},
				sidebar: {
					DEFAULT: 'var(--sidebar-background)',
					foreground: 'var(--sidebar-foreground)',
					primary: 'var(--sidebar-primary)',
					'primary-foreground': 'var(--sidebar-primary-foreground)',
					accent: 'var(--sidebar-accent)',
					'accent-foreground': 'var(--sidebar-accent-foreground)',
					border: 'var(--sidebar-border)',
					ring: 'var(--sidebar-ring)',
				},
			},
			borderRadius: {
				lg: 'var(--radius)',
				md: 'calc(var(--radius) - 2px)',
				sm: 'calc(var(--radius) - 4px)',
			},
			keyframes: {
				'accordion-down': {
					from: { height: '0' },
					to: { height: 'var(--radix-accordion-content-height)' },
				},
				'accordion-up': {
					from: { height: 'var(--radix-accordion-content-height)' },
					to: { height: '0' },
				},
			},
			animation: {
				'accordion-down': 'accordion-down 0.2s ease-out',
				'accordion-up': 'accordion-up 0.2s ease-out',
			},
			screens: { xs: '500px' },
		},
		container: {
			center: true,
			padding: '2rem',
			screens: { '2xl': '1400px' },
		},
	},
	plugins: [
		require( 'tailwindcss-animate' ),
		// Themes often size bare headings with !important (e.g. Customizer CSS
		// `h2 { font-size: 32px !important }` in a media query), which beats a
		// plain `text-lg`. On an h1–h6 the size utilities re-apply their size
		// with !important; `.rtbp-root .text-lg:is(h2)` also out-specifies `h2`.
		// Registered on the same class, so `sm:text-xl` etc. get it too.
		( { addUtilities, theme } ) => {
			const headings = ':is(h1, h2, h3, h4, h5, h6)';
			addUtilities(
				Object.fromEntries(
					Object.entries( theme( 'fontSize' ) ).map(
						( [ key, value ] ) => [
							`.text-${ key }${ headings }`,
							{
								fontSize: `${
									Array.isArray( value ) ? value[ 0 ] : value
								} !important`,
							},
						]
					)
				)
			);
		},
	],
};
