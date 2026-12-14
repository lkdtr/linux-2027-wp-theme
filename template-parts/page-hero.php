<?php
/**
 * Öne çıkarılan görseli olmayan yazı/sayfalarda üst hero (başlık görselin üstünde).
 *
 * @package linux-wp-theme
 */
$crumbs = is_page() ? array_reverse( get_post_ancestors( get_the_ID() ) ) : array();
?>
<header class="page-hero">
	<img class="page-hero__art" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/tux-cap.png' ); ?>" alt="" width="274" height="353" loading="lazy" aria-hidden="true">
	<nav class="page-hero__crumbs" aria-label="<?php esc_attr_e( 'Sayfa yolu', 'linux-wp-theme' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana sayfa', 'linux-wp-theme' ); ?></a>
		<?php foreach ( $crumbs as $pid ) : ?>
			<span aria-hidden="true">/</span> <a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><?php echo esc_html( get_the_title( $pid ) ); ?></a>
		<?php endforeach; ?>
		<?php if ( is_single() ) : ?>
			<span aria-hidden="true">/</span> <a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/haberler' ) ); ?>"><?php esc_html_e( 'Haberler', 'linux-wp-theme' ); ?></a>
		<?php endif; ?>
	</nav>
	<h1 class="page-hero__title"><?php the_title(); ?></h1>
	<?php if ( is_single() ) : ?>
		<p class="page-hero__meta">
			<?php lkd_posted_on(); ?>
			<?php foreach ( (array) get_the_category() as $cat ) : ?>
				<?php if ( 'uncategorized' !== $cat->slug ) : ?>
					<a class="chip" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</p>
	<?php endif; ?>
</header>
