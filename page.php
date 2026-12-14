<?php
/**
 * Sayfa.
 *
 * @package linux-wp-theme
 */
get_header();
?>
<div class="container layout layout--narrow">
	<div class="layout__main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php if ( ! has_post_thumbnail() ) : ?>
				<?php get_template_part( 'template-parts/page-hero' ); ?>
			<?php endif; ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--page' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
				<?php
				$crumbs = array_reverse( get_post_ancestors( get_the_ID() ) );
				if ( $crumbs ) :
					?>
					<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Sayfa yolu', 'linux-wp-theme' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana sayfa', 'linux-wp-theme' ); ?></a>
						<?php foreach ( $crumbs as $pid ) : ?>
							<span aria-hidden="true">/</span> <a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><?php echo esc_html( get_the_title( $pid ) ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>

				<header class="entry__header">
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
			</article>
			<?php
			if ( comments_open() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</div>
<?php get_footer(); ?>
