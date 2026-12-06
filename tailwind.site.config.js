/**
 * Tailwind for the public site (src/site.css, `@config`).
 *
 * The admin config (no global preflight, no `.container`: see
 * src/scoped-reset.css), scanning **only the sources the site uses**, so the
 * public CSS does not carry the admin screens' classes (the site bundle
 * budget, M04 T4).
 *
 * @type {import('tailwindcss').Config}
 */
const base = require( './tailwind.config.js' );

module.exports = {
	...base,
	content: [
		'./src/site/**/*.{js,jsx}',
		'./src/components/**/*.{js,jsx}',
		'./src/lib/**/*.{js,jsx}',
		// The embeds' plain-HTML fallbacks (shown before the app mounts, or without JS).
		'./templates/embeds/**/*.php',
		// The room type page (rendered in PHP, inside the theme).
		'./templates/booking/room-type.php',
	],
};
