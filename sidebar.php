<?php
/**
 * Kenar çubuğu.
 *
 * @package linux-wp-theme
 */
if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Kenar çubuğu', 'linux-wp-theme' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
