<?php
/**
 * Arşiv (kategori, etiket, tarih, yazar).
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'layout--sidebar' : 'layout--full'; ?>">
	<div class="layout__main">
		<header class="archive-header">
			<?php the_archive_title( '<h1 class="archive-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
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
			<p><?php esc_html_e( 'Bu arşivde yazı yok.', 'linux-wp-theme' ); ?></p>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
