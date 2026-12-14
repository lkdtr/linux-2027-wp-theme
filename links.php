<?php
/**
 * Template Name: Bağlantılar
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout layout--narrow">
	<div class="layout__main entry">
		<h1 class="entry__title"><?php esc_html_e( 'Bağlantılar:', 'linux-wp-theme' ); ?></h1>
		<ul><?php wp_list_bookmarks(); ?></ul>
	</div>
</div>
<?php get_footer(); ?>
