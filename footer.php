</main>

<footer class="site-footer">
	<div class="container">
		<?php get_template_part( 'template-parts/signup' ); ?>

		<?php if ( is_active_sidebar( 'sidebar-2' ) ) : ?>
		<div class="footer-widgets"><?php dynamic_sidebar( 'sidebar-2' ); ?></div>
		<?php endif; ?>

		<div class="footer-bottom">
			<p>
				&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				&middot; <?php echo esc_html( lkd_opt( 'footer_note' ) ); ?>
			</p>
			<p>
				<?php
				if ( function_exists( 'quotescollection_get_randomquote' ) ) {
					$q = quotescollection_get_randomquote();
					if ( ! empty( $q['quote'] ) ) {
						echo '<i>' . esc_html( stripslashes( $q['quote'] ) ) . '</i> &middot; ';
					}
				}
				?>
				<a href="<?php echo esc_url( home_url( '/gpl' ) ); ?>">GPL</a>
				&middot; <a href="<?php echo esc_url( get_feed_link() ); ?>">RSS</a>
				&middot; <a href="https://www.wordpress.org/" rel="noopener">WordPress</a>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
