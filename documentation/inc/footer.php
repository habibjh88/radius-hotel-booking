<?php
/**
 * Shared page bottom: previous / next links, the on-page contents box and the
 * closing markup. Needs the variables inc/header.php sets.
 */

if ( count( get_included_files() ) === 1 ) {
	http_response_code( 404 );
	exit;
}

$doc_files = array_keys( $doc_pages );
$doc_index = array_search( $doc_current, $doc_files, true );
$doc_prev  = $doc_index > 0 ? $doc_files[ $doc_index - 1 ] : null;
$doc_next  = $doc_index < count( $doc_files ) - 1 ? $doc_files[ $doc_index + 1 ] : null;
?>
<nav class="pager" aria-label="Pages">
<?php if ( $doc_prev ) : ?>
	<a class="prev" href="<?php echo doc_e( $doc_prev ); ?>"><small>Previous</small><?php echo doc_e( $doc_pages[ $doc_prev ][0] ); ?></a>
<?php endif; ?>
<?php if ( $doc_next ) : ?>
	<a class="next" href="<?php echo doc_e( $doc_next ); ?>"><small>Next</small><?php echo doc_e( $doc_pages[ $doc_next ][0] ); ?></a>
<?php endif; ?>
</nav>
		</article>
		<aside class="toc"><h4>On this page</h4><ul></ul></aside>
	</main>
</div>
<script src="assets/docs.js"></script>
</body>
</html>
