<?php
/**
 * Tekil yazı.
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'layout--sidebar' : 'layout--narrow'; ?>">
	<div class="layout__main">
		<?php get_template_part( 'template-parts/news-menu' ); ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php if ( ! has_post_thumbnail() ) : ?>
				<?php get_template_part( 'template-parts/page-hero' ); ?>
			<?php endif; ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
				<header class="entry__header">
					<p class="card__meta">
						<?php lkd_posted_on(); ?>
						<?php foreach ( (array) get_the_category() as $cat ) : ?>
							<?php if ( 'uncategorized' !== $cat->slug ) : ?>
								<a class="chip" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
							<?php endif; ?>
						<?php endforeach; ?>
					</p>
					<h1 class="entry__title"><?php the_title(); ?></h1>
				</header>
				<?php endif; ?>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry__thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>

				<div class="entry__content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<footer class="entry__footer"><?php the_tags( '<p class="tags">', ' ', '</p>' ); ?></footer>
				<?php endif; ?>
			</article>

			<nav class="post-nav" aria-label="<?php esc_attr_e( 'Yazılar arası', 'linux-wp-theme' ); ?>">
				<div class="post-nav__prev"><?php previous_post_link( '%link', '← %title' ); ?></div>
				<div class="post-nav__next"><?php next_post_link( '%link', '%title →' ); ?></div>
			</nav>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
