<?php
/**
 * Dağıtım seçme kılavuzu (ana sayfa).
 *
 * @package linux-wp-theme
 */
$qs = array(
	'use' => array(
		'Kullanım amacınız nedir?',
		'kullanim-amaci',
		array(
			'desktop'  => 'İlk kurulum ve günlük masaüstü',
			'oldhw'    => 'Eski donanım',
			'server'   => 'Sunucu ve bulut',
			'advanced' => 'İleri düzey özelleştirme',
		),
	),
	'rel' => array(
		'Sürüm modeli?',
		'surum-modeli',
		array(
			'numbered' => 'Numaralı, düzenli sürümler',
			'lts'      => 'Uzun süreli destek',
			'rolling'  => 'Sürekli güncelleme',
			'any'      => 'Fark etmez',
		),
	),
	'pkg' => array(
		'Paket yönetimi?',
		'paket-yonetimi',
		array(
			'deb'    => 'DEB / APT',
			'rpm'    => 'RPM / DNF, Zypper',
			'pacman' => 'pacman',
			'other'  => 'apk, XBPS, Nix, Portage, PiSi',
			'any'    => 'Fark etmez',
		),
	),
	'sys' => array(
		'Sistem yönetimi?',
		'sistem-yonetimi',
		array(
			'prebuilt'    => 'Hazır paketler',
			'source'      => 'Kaynak koddan derleme',
			'declarative' => 'Bildirimsel yapılandırma',
			'image'       => 'İmaj tabanlı güncelleme',
		),
	),
);
?>
<section class="finder" id="dagitim-sec" aria-labelledby="finder-title">
	<div class="container">
		<div class="finder__head">
			<h2 id="finder-title"><?php esc_html_e( 'Hangi Linux bana uygun?', 'linux-wp-theme' ); ?></h2>
			<p><?php esc_html_e( 'Kılavuzdaki ölçütlere göre ihtiyacınızı seçin; en uygun dağıtımı önerelim ve profil sayfasını açalım.', 'linux-wp-theme' ); ?></p>
		</div>
		<?php if ( lkd_is_amp() ) : ?>
			<p><a class="btn btn--accent" href="<?php echo esc_url( home_url( '/dagitimlar-kilavuzu/' ) ); ?>"><?php esc_html_e( 'Dağıtımlar Kılavuzu’nu aç →', 'linux-wp-theme' ); ?></a></p>
		<?php else : ?>
		<form class="finder__form" data-finder novalidate>
			<?php
			$first = true;
			foreach ( $qs as $name => $q ) :
				?>
				<fieldset class="finder__q">
					<legend><?php echo esc_html( $q[0] ); ?> <a class="finder__help" href="<?php echo esc_url( home_url( '/dagitimlar-kilavuzu/' . $q[1] . '/' ) ); ?>"><?php esc_html_e( '(kılavuz)', 'linux-wp-theme' ); ?></a></legend>
					<div class="finder__opts">
						<?php foreach ( $q[2] as $val => $label ) : ?>
							<label class="finder__opt">
								<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $val ); ?>" required>
								<span><?php echo esc_html( $label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<?php
				$first = false;
			endforeach;
			?>
			<div class="finder__actions">
				<button class="btn btn--accent" type="submit"><?php esc_html_e( 'Dağıtım öner', 'linux-wp-theme' ); ?></button>
				<a href="<?php echo esc_url( home_url( '/dagitimlar-kilavuzu/' ) ); ?>"><?php esc_html_e( 'ya da tüm Dağıtımlar Kılavuzu’na göz atın →', 'linux-wp-theme' ); ?></a>
			</div>
		</form>
		<div class="finder__result" data-finder-result aria-live="polite" tabindex="-1"></div>
		<?php endif; ?>
	</div>
</section>
