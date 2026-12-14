<?php
/**
 * Arama formu.
 *
 * @package linux-wp-theme
 */
$uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Ara:', 'linux-wp-theme' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Sitede ara…', 'linux-wp-theme' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-submit"><span class="screen-reader-text"><?php esc_html_e( 'Ara', 'linux-wp-theme' ); ?></span>
		<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round" d="M10.500 18a7.500 7.500 0 1 1 0-15 7.500 7.500 0 0 1 0 15zm5.500-2 5 5"/></svg>
	</button>
</form>
