<?php
/**
 * 404.
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout layout--narrow">
	<div class="layout__main notfound">
		<p class="notfound__code" aria-hidden="true">404</p>
		<h1 class="entry__title"><?php esc_html_e( 'Sayfa bulunamadı', 'linux-wp-theme' ); ?></h1>
		<p><?php esc_html_e( 'Aradığınız sayfa taşınmış ya da hiç var olmamış olabilir. Aramayı deneyin ya da ana sayfaya dönün.', 'linux-wp-theme' ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="btn btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana sayfaya dön', 'linux-wp-theme' ); ?></a></p>
	</div>
</div>
<?php get_footer(); ?>
