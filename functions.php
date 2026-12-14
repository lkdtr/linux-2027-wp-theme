<?php
/**
 * LKD Modern - tema kurulumu.
 *
 * @package linux-wp-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LKD_VERSION', '1.0.18' );

// links.php şablonu wp_list_bookmarks() kullanıyor; Bağlantı Yöneticisi'ni yeniden etkinleştir.
add_filter( 'pre_option_link_manager_enabled', '__return_true' );

/**
 * Tema desteği ve menü konumları.
 */
function lkd_setup() {
	load_theme_textdomain( 'linux-wp-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'lkd-card', 640, 360, true );
	add_editor_style( 'assets/css/main.css' );

	register_nav_menus(
		array(
			'menu'    => __( 'Header Menü', 'linux-wp-theme' ),
			'menu_en' => __( 'Header Menü English', 'linux-wp-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'lkd_setup' );

function lkd_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'lkd_content_width', 0 );

/**
 * CSS / JS.
 */
function lkd_assets() {
	wp_enqueue_style( 'lkd-style', get_stylesheet_uri(), array(), LKD_VERSION );
	wp_enqueue_style( 'lkd-main', get_template_directory_uri() . '/assets/css/main.css', array( 'lkd-style' ), LKD_VERSION );

	// AMP'de özel JS çalışmaz; menü düğmesini AMP eklentisi sağlar (bkz. add_theme_support 'amp').
	if ( lkd_is_amp() ) {
		return;
	}
	wp_enqueue_script( 'lkd-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), LKD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'lkd_assets' );

/**
 * Widget alanları.
 */
function lkd_widgets() {
	$defaults = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$defaults,
			array(
				'name'        => __( 'Sidebar Area 1', 'linux-wp-theme' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Ana sayfa, arşiv ve yazı sayfalarında sağ sütun.', 'linux-wp-theme' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$defaults,
			array(
				'name'        => __( 'Üst Banner', 'linux-wp-theme' ),
				'id'          => 'header-banner',
				'description' => __( 'Başlığın sağındaki reklam/duyuru alanı (örn. Revive banner için Özel HTML).', 'linux-wp-theme' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$defaults,
			array(
				'name'        => __( 'Footer Area', 'linux-wp-theme' ),
				'id'          => 'sidebar-2',
				'description' => __( 'Sayfa altı. Birden fazla widget yan yana dizilir.', 'linux-wp-theme' ),
			)
		)
	);
}
add_action( 'widgets_init', 'lkd_widgets' );

/**
 * Özet ayarları.
 */
add_filter( 'excerpt_length', function () {
	return 32;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/**
 * Menü öğesi alt menü içeriyorsa linke aria bilgisi ekle.
 */
add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
	if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) && isset( $args->theme_location ) && 'menu' === $args->theme_location ) {
		$atts['aria-haspopup'] = 'true';
	}
	return $atts;
}, 10, 3 );

/**
 * Takvim gününü Türkçe tarihle göster (ör. 08 Aralık 2026).
 */
function lkd_posted_on() {
	printf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date( 'd F Y' ) )
	);
}

/**
 * Sayfalama.
 */
function lkd_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( '← Yeni', 'linux-wp-theme' ),
			'next_text' => __( 'Eski →', 'linux-wp-theme' ),
		)
	);
}

/**
 * Customizer: karşılama alanı ve alt bilgi.
 */
function lkd_default( $key ) {
	$d = array(
		'hero_title'   => 'Linux Nedir?',
		'hero_text'    => 'Linux, Internet üzerinden haberleşen çok sayıda gönüllü programcının desteğiyle Linus Torvalds tarafından baştan başlanarak geliştirilmiş GNU/Linux işletim sisteminin çekirdeğidir.',
		'info2_title'  => 'Özgür Yazılım Nedir?',
		'info2_text'   => 'Yazılım ürünlerinin kişi, kurum ve kuruluşlardan bağımsız olarak geliştirilmesi, kullanılması, dağıtılması ve paylaşılması anlayışı özgür yazılım olarak bilinmektedir.',
		'info3_title'  => 'Nereden Linux Bulabilirim?',
		'info3_text'   => 'Linux, diğer birçok özgür yazılım ürünü gibi ücretsiz olarak edinilebilmektedir. Çeşitli Linux dağıtımlarının yansılarını Dosya Alanı bölümünü oluşturan FTP sunucumuzda bulabilirsiniz. LKD’nin katıldığı fuarlarda standımızda Linux CD’leri de bulabilirsiniz.',
		'hero_btn'     => 'Daha fazla bilgi',
		'hero_url'     => '/linux-nedir',
		'card1_title'  => 'Linux Nedir?',
		'card1_text'   => 'Özgür yazılım, GPL ve GNU felsefesi.',
		'card1_url'    => '/linux-nedir',
		'card2_title'  => 'Dağıtımlar Kılavuzu',
		'card2_text'   => 'Linux dağıtımlarını karşılaştırın, size uygununu seçin.',
		'card2_url'    => '/dagitimlar-kilavuzu',
		'card3_title'  => 'Yardım',
		'card3_text'   => 'Takıldığınız yerde yardım alabileceğiniz noktalar.',
		'card3_url'    => '/yardim',
		'footer_note'  => 'Bu sitedeki içerik aksi belirtilmedikçe özgürce kullanılabilir.',
	);
	return isset( $d[ $key ] ) ? $d[ $key ] : '';
}

function lkd_opt( $key ) {
	return get_theme_mod( 'lkd_' . $key, lkd_default( $key ) );
}

function lkd_customize( $wp_customize ) {
	$wp_customize->add_panel(
		'lkd_panel',
		array(
			'title'    => __( 'LKD Modern', 'linux-wp-theme' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'lkd_hero'   => array(
			'title'  => __( 'Ana Sayfa Karşılama', 'linux-wp-theme' ),
			'fields' => array(
				'hero_title' => array( 'Başlık', 'text' ),
				'hero_text'  => array( 'Giriş metni', 'textarea' ),
				'hero_btn'   => array( 'Buton metni', 'text' ),
				'hero_url'   => array( 'Buton bağlantısı', 'text' ),
			),
		),
		'lkd_info'   => array(
			'title'  => __( 'Ana Sayfa Bilgi Kutuları', 'linux-wp-theme' ),
			'fields' => array(
				'info2_title' => array( '1. Başlık', 'text' ),
				'info2_text'  => array( '1. Metin', 'textarea' ),
				'info3_title' => array( '2. Başlık', 'text' ),
				'info3_text'  => array( '2. Metin', 'textarea' ),
			),
		),
		'lkd_cards'  => array(
			'title'  => __( 'Ana Sayfa Hızlı Bağlantılar', 'linux-wp-theme' ),
			'fields' => array(
				'card1_title' => array( '1. Başlık', 'text' ),
				'card1_text'  => array( '1. Açıklama', 'text' ),
				'card1_url'   => array( '1. Bağlantı', 'text' ),
				'card2_title' => array( '2. Başlık', 'text' ),
				'card2_text'  => array( '2. Açıklama', 'text' ),
				'card2_url'   => array( '2. Bağlantı', 'text' ),
				'card3_title' => array( '3. Başlık', 'text' ),
				'card3_text'  => array( '3. Açıklama', 'text' ),
				'card3_url'   => array( '3. Bağlantı', 'text' ),
			),
		),
		'lkd_footer' => array(
			'title'  => __( 'Alt Bilgi', 'linux-wp-theme' ),
			'fields' => array(
				'footer_note' => array( 'Alt not', 'text' ),
			),
		),
	);

	foreach ( $sections as $sid => $section ) {
		$wp_customize->add_section( $sid, array( 'title' => $section['title'], 'panel' => 'lkd_panel' ) );
		foreach ( $section['fields'] as $key => $def ) {
			$is_url = ( '_url' === substr( $key, -4 ) );
			$wp_customize->add_setting(
				'lkd_' . $key,
				array(
					'default'           => lkd_default( $key ),
					'sanitize_callback' => $is_url ? 'esc_url_raw' : 'sanitize_textarea_field',
				)
			);
			$wp_customize->add_control(
				'lkd_' . $key,
				array(
					'label'   => $def[0],
					'section' => $sid,
					'type'    => $def[1],
				)
			);
		}
	}
}
add_action( 'customize_register', 'lkd_customize' );

/**
 * Göreli bağlantıları site köküne bağla.
 */
function lkd_url( $url ) {
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Duyuru listesi kaydı (eski temadaki bottom_area.php davranışı).
 * Başarı/hata mesajını döndürür; form gönderilmediyse null.
 */
function lkd_handle_signup() {
	static $result = false;
	if ( false !== $result ) {
		return $result;
	}
	$result = null;
	if ( isset( $_POST['email'], $_POST['duyuru_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['duyuru_nonce'] ) ), 'linux_duyuru_kayit' ) ) {
		$email = sanitize_email( wp_unslash( $_POST['email'] ) );
		if ( is_email( $email ) ) {
			wp_mail( 'lkd-duyuru-request@liste.linux.org.tr', 'subscribe', $email, array( 'From: ' . $email ) );
			$result = array( 'ok' => true, 'msg' => __( 'Lütfen e-posta kutunuzu kontrol ediniz.', 'linux-wp-theme' ) );
		} else {
			$result = array( 'ok' => false, 'msg' => __( 'Lütfen düzgün bir e-posta adresi giriniz.', 'linux-wp-theme' ) );
		}
	}
	return $result;
}

/**
 * Dağıtım seçme kılavuzu verisi (Dağıtımlar Kılavuzu sınıflandırmasına göre).
 * use: desktop|oldhw|server|advanced, rel: numbered|lts|rolling, pkg: deb|rpm|pacman|other, sys: prebuilt|source|declarative|image.
 */
function lkd_distros() {
	return array(
		array( 'n' => 'Pardus', 's' => 'pardus', 'use' => array( 'desktop', 'oldhw' ), 'rel' => array( 'numbered' ), 'pkg' => 'deb', 'sys' => array( 'prebuilt' ), 'd' => 'Türkiye’de geliştirilen, Debian tabanlı yerli dağıtım.' ),
		array( 'n' => 'Ubuntu', 's' => 'ubuntu-2', 'use' => array( 'desktop', 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'deb', 'sys' => array( 'prebuilt' ), 'd' => 'En yaygın masaüstü ve sunucu dağıtımı; LTS sürümleri uzun süre desteklenir.' ),
		array( 'n' => 'Linux Mint', 's' => 'linux-mint', 'use' => array( 'desktop', 'oldhw' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'deb', 'sys' => array( 'prebuilt' ), 'd' => 'Hazır kodek ve araçlarla gelen, yeni başlayanlara tanıdık gelen masaüstü.' ),
		array( 'n' => 'Debian', 's' => 'debian', 'use' => array( 'oldhw', 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'deb', 'sys' => array( 'prebuilt' ), 'd' => 'Kararlılığıyla bilinen, birçok dağıtımın temeli.' ),
		array( 'n' => 'MX Linux', 's' => 'mx-linux', 'use' => array( 'desktop', 'oldhw' ), 'rel' => array( 'numbered' ), 'pkg' => 'deb', 'sys' => array( 'prebuilt' ), 'd' => 'Hafif ve hızlı; eski bilgisayarlar için çok uygun.' ),
		array( 'n' => 'Fedora', 's' => 'fedora-2', 'use' => array( 'desktop', 'server' ), 'rel' => array( 'numbered' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt', 'image' ), 'd' => 'Yeni teknolojileri erken getirir; Atomic masaüstleriyle imaj tabanlı güncelleme sunar.' ),
		array( 'n' => 'openSUSE', 's' => 'opensuse', 'use' => array( 'desktop' ), 'rel' => array( 'numbered', 'rolling' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt' ), 'd' => 'Leap ile düzenli sürümler, Tumbleweed ile sürekli güncelleme; RPM ve Zypper.' ),
		array( 'n' => 'Pisi Linux', 's' => 'pisi-linux', 'use' => array( 'desktop' ), 'rel' => array( 'numbered' ), 'pkg' => 'other', 'sys' => array( 'prebuilt' ), 'd' => 'Son PiSi tabanlı Pardus sürümüne dayanan, kendi paket yöneticisi PiSi olan dağıtım.' ),
		array( 'n' => 'Rocky Linux', 's' => 'rocky-linux', 'use' => array( 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt' ), 'd' => 'RHEL uyumlu, uzun destek süreli sunucu dağıtımı.' ),
		array( 'n' => 'AlmaLinux', 's' => 'almalinux', 'use' => array( 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt' ), 'd' => 'RHEL uyumlu, topluluk destekli sunucu dağıtımı.' ),
		array( 'n' => 'Oracle Linux', 's' => 'oracle-linux', 'use' => array( 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt' ), 'd' => 'RHEL uyumlu kurumsal sunucu dağıtımı.' ),
		array( 'n' => 'Amazon Linux', 's' => 'amazon-linux', 'use' => array( 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt' ), 'd' => 'AWS tarafından sürdürülen, bulut için optimize edilmiş dağıtım.' ),
		array( 'n' => 'Azure Linux', 's' => 'azure-linux', 'use' => array( 'server' ), 'rel' => array( 'numbered', 'lts' ), 'pkg' => 'rpm', 'sys' => array( 'prebuilt' ), 'd' => 'Microsoft Azure ve konteyner iş yükleri için Fedora kökenli dağıtım.' ),
		array( 'n' => 'Alpine Linux', 's' => 'alpine-linux', 'use' => array( 'server', 'advanced' ), 'rel' => array( 'numbered' ), 'pkg' => 'other', 'sys' => array( 'prebuilt' ), 'd' => 'Minik ve güvenlik odaklı; konteynerlerin gözdesi (apk).' ),
		array( 'n' => 'Void Linux', 's' => 'void-linux', 'use' => array( 'oldhw', 'server', 'advanced' ), 'rel' => array( 'rolling' ), 'pkg' => 'other', 'sys' => array( 'prebuilt', 'source' ), 'd' => 'Bağımsız, hızlı, sürekli güncel; paket yöneticisi XBPS.' ),
		array( 'n' => 'Arch Linux', 's' => 'arch-linux', 'use' => array( 'advanced' ), 'rel' => array( 'rolling' ), 'pkg' => 'pacman', 'sys' => array( 'prebuilt', 'source' ), 'd' => 'Sade ve sürekli güncel; her şeyi kendiniz kurarak öğrenin.' ),
		array( 'n' => 'EndeavourOS', 's' => 'endeavouros', 'use' => array( 'advanced' ), 'rel' => array( 'rolling' ), 'pkg' => 'pacman', 'sys' => array( 'prebuilt' ), 'd' => 'Arch’ın gücünü kolay kurulumla sunar.' ),
		array( 'n' => 'Gentoo', 's' => 'gentoo-2', 'use' => array( 'advanced' ), 'rel' => array( 'rolling' ), 'pkg' => 'other', 'sys' => array( 'source', 'prebuilt' ), 'd' => 'Portage ile kaynak koddan derleme; tam kontrol.' ),
		array( 'n' => 'NixOS', 's' => 'nixos', 'use' => array( 'advanced' ), 'rel' => array( 'numbered' ), 'pkg' => 'other', 'sys' => array( 'declarative', 'prebuilt' ), 'd' => 'Tüm sistem tek bir yapılandırma dosyasından tanımlanır.' ),
	);
}

function lkd_finder_assets() {
	if ( ! is_home() || is_paged() || lkd_is_amp() ) {
		return;
	}
	wp_enqueue_script( 'lkd-finder', get_template_directory_uri() . '/assets/js/finder.js', array(), LKD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script(
		'lkd-finder',
		'lkdFinder',
		array(
			'distros' => lkd_distros(),
			'base'    => home_url( '/dagitimlar-kilavuzu/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lkd_finder_assets' );

/**
 * Açılış (ana) sayfası mı? Bu sayfada arama ve yazı listesi gösterilmez; iç sayfalarda gösterilir.
 */
function lkd_is_landing() {
	return is_home() && ! is_paged();
}



/**
 * Ana menü konuma atanmamışsa sayfaları listeleyen yedek menü.
 */
function lkd_menu_fallback() {
	echo '<ul class="menu menu--primary">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 2,
		)
	);
	echo '</ul>';
}


/**
 * Şu an AMP sayfası mı sunuluyor? (AMP eklentisi yoksa her zaman false.)
 */
function lkd_is_amp() {
	return function_exists( 'amp_is_request' ) && amp_is_request();
}

/**
 * AMP desteği (resmî AMP eklentisi, "eşleştirilmiş/paired" mod).
 * Normal sayfalar aynen kalır; her sayfanın ?amp karşılığı bu tema ile sunulur.
 * Mobil menü düğmesi ve alt menü okları AMP eklentisi tarafından amp-bind ile üretilir.
 */
function lkd_amp_support() {
	add_theme_support(
		'amp',
		array(
			'paired'            => true,
			'nav_menu_toggle'   => array(
				'nav_container_id'           => 'primary-nav',
				'nav_container_toggle_class' => 'is-open',
				'menu_button_id'             => 'nav-toggle-btn',
				'menu_button_toggle_class'   => 'is-open',
			),
			'nav_menu_dropdown' => array(
				'sub_menu_button_class'        => 'submenu-toggle',
				'sub_menu_button_toggle_class' => 'is-open',
				'expand_text'                  => __( 'Alt menüyü aç', 'linux-wp-theme' ),
				'collapse_text'                => __( 'Alt menüyü kapat', 'linux-wp-theme' ),
			),
		)
	);
}
add_action( 'after_setup_theme', 'lkd_amp_support' );
