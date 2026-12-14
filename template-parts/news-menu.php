<?php
/**
 * Haberler üst çubuğu (eski news_menu.php).
 *
 * @package linux-wp-theme
 */
?>
<div class="news-bar">
	<h2 class="news-bar__title"><?php esc_html_e( 'Haberler', 'linux-wp-theme' ); ?></h2>
	<p class="news-bar__links">
		<a href="/yeni-haber-girisi"><?php esc_html_e( 'Yeni Haber Gir', 'linux-wp-theme' ); ?></a>
		<a href="/haberler"><?php esc_html_e( 'Tüm Haberleri Gör', 'linux-wp-theme' ); ?></a>
	</p>
	<label class="screen-reader-text" for="archive-dropdown"><?php esc_html_e( 'Haber Arşivi', 'linux-wp-theme' ); ?></label>
	<select id="archive-dropdown" class="news-bar__archive" data-nav-select>
		<option value=""><?php esc_html_e( 'Haber Arşivi', 'linux-wp-theme' ); ?></option>
		<?php wp_get_archives( 'type=monthly&format=option&show_post_count=1' ); ?>
	</select>
</div>
