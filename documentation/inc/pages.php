<?php
/**
 * The documentation's page list: the single source of the sidebar, each
 * page's group label and <title>, and the previous / next order.
 *
 * Each page: file => [ title, tier, keywords ]. tier: '' (Free) or 'pro'.
 * To add a page, add it here, then create the .php file (see _build/WRITING.md).
 */

if ( count( get_included_files() ) === 1 ) {
	http_response_code( 404 );
	exit;
}

return array(
	'Getting started' => array(
		'index.php'        => array( 'Overview', '', 'home free pro compare' ),
		'features.php'     => array( 'Features', '', 'features list free pro everything' ),
		'installation.php' => array( 'Installation', '', 'install requirements activate license upgrade' ),
		'quick-start.php'  => array( 'Quick start', '', 'setup first booking checklist' ),
		'concepts.php'     => array( 'Key concepts', '', 'room type rate plan window hold booking line terms' ),
	),
	'Hotel setup'     => array(
		'rooms.php'         => array( 'Rooms & floors', '', 'room types rooms amenities floors photos' ),
		'rate-plans.php'    => array( 'Rate plans', '', 'half day overnight 24 hours flexible price window' ),
		'pricing-rules.php' => array( 'Pricing rules', 'pro', 'seasonal occupancy early bird last minute discount' ),
		'availability.php'  => array( 'Availability & blocked dates', '', 'calendar close block rules minimum stay buffer' ),
		'calendar-sync.php' => array( 'Calendar sync (iCal)', 'pro', 'booking.com airbnb ical channel' ),
	),
	'Front desk'      => array(
		'dashboard.php'     => array( 'Dashboard', '', 'today arrivals departures occupancy' ),
		'new-booking.php'   => array( 'Taking a booking', '', 'new booking hold walk-in phone' ),
		'bookings.php'      => array( 'Managing bookings', '', 'check in check out cancel no show move extend add room status' ),
		'guests.php'        => array( 'Guests', '', 'guest record history merge privacy' ),
		'payments.php'      => array( 'Payments & invoices', '', 'payment deadline invoice receipt pdf qr refund method' ),
		'food-orders.php'   => array( 'Food orders', 'pro', 'restaurant food menu kitchen dish room service order link booking woocommerce' ),
		'cash-register.php' => array( 'Cash register', 'pro', 'shift count cash close' ),
		'expenses.php'      => array( 'Expenses', 'pro', 'expense receipt photo bill supplier budget approve spending profit' ),
	),
	'Your website'    => array(
		'website-booking.php' => array( 'Online booking', '', 'shortcode block elementor guest booking form checkout' ),
		'guest-accounts.php'  => array( 'Guest accounts', '', 'sign in account my bookings' ),
		'emails.php'          => array( 'E-mails', '', 'notification template confirmation reminder' ),
		'shortcodes.php'      => array( 'Shortcodes, blocks & widgets', '', 'shortcode block elementor attributes' ),
	),
	'Reports & data'  => array(
		'reports.php' => array( 'Reports', '', 'sales occupancy revenue rooms report excel' ),
		'exports.php' => array( 'Exports & archiving', '', 'csv excel archive backup' ),
	),
	'Staff & access'  => array(
		'permissions.php'       => array( 'Permissions', '', 'access roles capabilities open locked passcode pin' ),
		'access-roles.php'      => array( 'Access roles & PINs', 'pro', 'passcode pin role override' ),
		'activity-log.php'      => array( 'Activity log', 'pro', 'audit who did what tamper archive' ),
		'staff.php'             => array( 'Staff records', 'pro', 'employee contract documents notes self-service' ),
		'payroll.php'           => array( 'Payroll', 'pro', 'pay run payslip schedule shift tax deduction bonus time off' ),
		'attendance.php'        => array( 'Attendance', 'pro', 'hours overtime check in clock' ),
		'final-settlements.php' => array( 'Final settlements', 'pro', 'leaving worker settlement' ),
	),
	'System'          => array(
		'settings.php'     => array( 'Settings', '', 'general booking display payments invoices email website phone accounts' ),
		'languages.php'    => array( 'Languages & translation', '', 'translate french loco gtranslate content translations' ),
		'pro-features.php' => array( 'Pro features switches', 'pro', 'enable disable pro features' ),
		'developers.php'   => array( 'Developers', '', 'hooks filters rest api wp-cli template override' ),
		'faq.php'          => array( 'FAQ & troubleshooting', '', 'help problem error' ),
	),
);
