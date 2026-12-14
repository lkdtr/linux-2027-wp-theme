<?php
/**
 * Yorumlar.
 *
 * @package linux-wp-theme
 */
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php
			/* translators: %s: yorum sayısı */
			printf( esc_html( _n( '%s yorum', '%s yorum', get_comments_number(), 'linux-wp-theme' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="comments__closed"><?php esc_html_e( 'Yorumlar kapalı.', 'linux-wp-theme' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
