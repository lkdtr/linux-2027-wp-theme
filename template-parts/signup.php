<?php
/**
 * Duyuru listesi kaydı + Google özel arama (eski bottom_area.php karşılığı).
 *
 * @package linux-wp-theme
 */
$res = lkd_handle_signup();
?>
<section id="bottom_area" class="bottom-area">
	<div class="signup" id="duyuru-kayit">
		<?php if ( $res && $res['ok'] ) : ?>
			<p class="signup__msg" role="status"><?php echo esc_html( $res['msg'] ); ?>
				<a href="https://liste.linux.org.tr/kurallar.php"><?php esc_html_e( '[KURALLAR]', 'linux-wp-theme' ); ?></a></p>
		<?php elseif ( lkd_is_amp() ) : ?>
			<p class="signup__text"><?php esc_html_e( 'Duyurulardan haberdar olmak için, duyuru listemize kaydolun!', 'linux-wp-theme' ); ?>
				<a class="btn btn--accent" href="<?php echo esc_url( ( function_exists( 'amp_get_slug' ) ? remove_query_arg( amp_get_slug() ) : home_url( '/' ) ) . '#duyuru-kayit' ); ?>"><?php esc_html_e( 'Kaydol', 'linux-wp-theme' ); ?></a></p>
		<?php else : ?>
			<form action="#bottom_area" method="post" class="signup__form">
				<label for="duyuru-email" class="signup__text"><?php esc_html_e( 'Duyurulardan haberdar olmak için, duyuru listemize kaydolun!', 'linux-wp-theme' ); ?></label>
				<div class="signup__row">
					<input type="email" id="duyuru-email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'E-posta adresiniz', 'linux-wp-theme' ); ?>">
					<button type="submit" class="btn btn--accent"><?php esc_html_e( 'Kaydol', 'linux-wp-theme' ); ?></button>
				</div>
				<?php wp_nonce_field( 'linux_duyuru_kayit', 'duyuru_nonce' ); ?>
				<a class="signup__rules" href="https://liste.linux.org.tr/kurallar.php"><?php esc_html_e( '[KURALLAR]', 'linux-wp-theme' ); ?></a>
				<?php if ( $res && ! $res['ok'] ) : ?>
					<p class="signup__msg signup__msg--err" role="alert"><?php echo esc_html( $res['msg'] ); ?></p>
				<?php endif; ?>
			</form>
		<?php endif; ?>
	</div>

	<div class="gsearch" id="google_search">
		<form target="google_window" action="https://www.google.com.tr/custom" method="get">
			<input type="hidden" value="www.linux.org.tr;liste.linux.org.tr;listweb.bilkent.edu.tr" name="domains">
			<label class="signup__text" for="gq"><?php esc_html_e( "Google'da ara", 'linux-wp-theme' ); ?></label>
			<div class="signup__row">
				<input id="gq" type="search" maxlength="255" name="q">
				<button type="submit" class="btn" name="sa"><?php esc_html_e( 'Ara', 'linux-wp-theme' ); ?></button>
			</div>
			<ul class="gsearch__opts">
				<li><label><input type="radio" value="www.linux.org.tr" checked name="sitesearch"> <?php esc_html_e( 'Bu sitede', 'linux-wp-theme' ); ?></label></li>
				<li><label><input type="radio" value="liste.linux.org.tr" name="sitesearch"> <?php esc_html_e( 'E-posta listelerinde', 'linux-wp-theme' ); ?></label></li>
				<li><label><input type="radio" value="listweb.bilkent.edu.tr" name="sitesearch"> <?php esc_html_e( 'Eski listelerde', 'linux-wp-theme' ); ?></label></li>
			</ul>
			<input type="hidden" value="pub-8542387655540803" name="client">
			<input type="hidden" value="1" name="forid">
			<input type="hidden" value="utf-8" name="ie">
			<input type="hidden" value="utf-8" name="oe">
			<input type="hidden" value="tr" name="hl">
		</form>
	</div>
</section>
