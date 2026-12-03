<?php
/**
 * Shared page top: <head>, top bar, sidebar (current page marked) and the
 * page's group label. A page sets $doc = [ 'file' => basename( __FILE__ ),
 * 'description' => '…' ] and then requires this file.
 */

if ( count( get_included_files() ) === 1 ) {
	http_response_code( 404 );
	exit;
}

/**
 * Escape for HTML text and attributes.
 *
 * @param string $text Plain text.
 * @return string
 */
function doc_e( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}

$doc_nav = require __DIR__ . '/pages.php';

// Flat list in reading order: file => [ title, tier, keywords, group ].
$doc_pages = array();
foreach ( $doc_nav as $doc_group => $doc_items ) {
	foreach ( $doc_items as $doc_file => $doc_item ) {
		$doc_pages[ $doc_file ] = array_merge( $doc_item, array( $doc_group ) );
	}
}

$doc_current = isset( $doc['file'] ) ? (string) $doc['file'] : '';
if ( ! isset( $doc_pages[ $doc_current ] ) ) {
	http_response_code( 500 );
	exit( 'This page is missing from inc/pages.php.' );
}
list( $doc_title, , , $doc_group ) = $doc_pages[ $doc_current ];
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo doc_e( $doc_title ); ?> · Radius Hotel Booking documentation</title>
	<meta name="description" content="<?php echo doc_e( $doc['description'] ?? '' ); ?>">
	<link rel="stylesheet" href="assets/docs.css">
</head>
<body>
<header class="topbar">
	<button class="menu-toggle" type="button" aria-label="Menu">Menu</button>
	<a class="brand" href="index.php"><span class="brand-mark">R</span>Radius Hotel Booking <small>Docs</small></a>
	<span class="topbar-spacer"></span>
	<input class="search" type="search" placeholder="Filter topics…" aria-label="Filter topics">
</header>
<div class="layout">
<nav class="sidebar" aria-label="Documentation">
<?php foreach ( $doc_nav as $doc_group_name => $doc_items ) : ?>
	<div class="nav-group">
		<h4><?php echo doc_e( $doc_group_name ); ?></h4>
		<ul>
<?php foreach ( $doc_items as $doc_file => list( $doc_item_title, $doc_tier, $doc_keywords ) ) : ?>
			<li data-keywords="<?php echo doc_e( $doc_keywords ); ?>"><a href="<?php echo doc_e( $doc_file ); ?>"<?php echo $doc_file === $doc_current ? ' class="active" aria-current="page"' : ''; ?>><span><?php echo doc_e( $doc_item_title ); ?></span><?php echo 'pro' === $doc_tier ? ' <span class="badge pro">Pro</span>' : ''; ?></a></li>
<?php endforeach; ?>
		</ul>
	</div>
<?php endforeach; ?>
</nav>
	<main class="content">
		<article>
			<p class="eyebrow"><?php echo doc_e( $doc_group ); ?></p>
