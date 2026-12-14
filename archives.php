<?php
/**
 * Template Name: Arşivler
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout layout--narrow">
	<div class="layout__main entry">
		<?php get_search_form(); ?>
		<h2><?php esc_html_e( 'Aylara göre arşiv:', 'linux-wp-theme' ); ?></h2>
		<ul><?php wp_get_archives( 'type=monthly' ); ?></ul>
		<h2><?php esc_html_e( 'Kategorilere göre Arşiv:', 'linux-wp-theme' ); ?></h2>
		<ul><?php wp_list_categories( array( 'title_li' => '' ) ); ?></ul>
	</div>
</div>
<?php get_footer(); ?>
