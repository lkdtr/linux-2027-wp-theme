<?php
/**
 * Yazı kartı (liste görünümü).
 *
 * @package linux-wp-theme
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'lkd-card', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php else : ?>
		<a class="card__thumb card__thumb--ph" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<img class="card__ph" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/tux-cap.png' ); ?>" alt="" width="120" height="143" loading="lazy">
		</a>
	<?php endif; ?>
	<div class="card__body">
		<p class="card__meta">
			<?php lkd_posted_on(); ?>
			<?php
			$cats = get_the_category();
			if ( $cats && 'uncategorized' !== $cats[0]->slug ) :
				?>
				<a class="chip" href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
			<?php endif; ?>
		</p>
		<h2 class="card__title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
		<div class="card__excerpt"><?php the_excerpt(); ?></div>
		<a class="card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Devamını oku', 'linux-wp-theme' ); ?> <span aria-hidden="true">→</span><span class="screen-reader-text"> : <?php the_title(); ?></span></a>
	</div>
</article>
