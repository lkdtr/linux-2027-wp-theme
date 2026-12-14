<?php
/**
 * Ek (attachment) sayfası.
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
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<h1 class="entry__title">
					<?php if ( $post->post_parent ) : ?>
						<a href="<?php echo esc_url( get_permalink( $post->post_parent ) ); ?>"><?php echo esc_html( get_the_title( $post->post_parent ) ); ?></a> &raquo;
					<?php endif; ?>
					<?php the_title(); ?>
				</h1>
				<p class="attachment"><a href="<?php echo esc_url( wp_get_attachment_url( $post->ID ) ); ?>"><?php echo wp_get_attachment_image( $post->ID, 'large' ); ?></a></p>
				<?php if ( has_excerpt() ) : ?><div class="caption"><?php the_excerpt(); ?></div><?php endif; ?>
				<div class="entry__content"><?php the_content(); ?></div>
				<nav class="post-nav">
					<div class="post-nav__prev"><?php previous_image_link(); ?></div>
					<div class="post-nav__next"><?php next_image_link(); ?></div>
				</nav>
			</article>
			<?php comments_template(); ?>
		<?php endwhile; ?>
	</div>
</div>
<?php get_footer(); ?>
