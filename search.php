<?php
/**
 * Arama sonuçları.
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout layout--full">
	<div class="layout__main">
		<header class="archive-header">
			<h1 class="archive-title">
				<?php
				/* translators: %s: arama ifadesi */
				printf( esc_html__( 'Arama sonuçları: %s', 'linux-wp-theme' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
			<?php lkd_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Aramanızla eşleşen bir sonuç bulunamadı. Başka bir ifade deneyin.', 'linux-wp-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</div>
<?php get_footer(); ?>
