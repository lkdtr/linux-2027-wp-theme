<?php
/**
 * Üst kısım.
 *
 * @package linux-wp-theme
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="<?php echo lkd_is_amp() ? 'js' : 'no-js'; ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<?php if ( ! lkd_is_amp() ) : ?>
<script>document.documentElement.className=document.documentElement.className.replace("no-js","js");</script>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'İçeriğe geç', 'linux-wp-theme' ); ?></a>

<header class="site-header">
	<div class="topbar">
		<div class="container topbar__inner">
			<a class="topbar__org" href="http://www.lkd.org.tr">Linux Kullanıcıları Derneği</a>
			<?php
			if ( has_nav_menu( 'menu_en' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'menu_en',
					'container'      => 'nav',
					'container_class' => 'topbar__nav',
					'container_aria_label' => __( 'LKD bağlantıları', 'linux-wp-theme' ),
					'menu_class'     => 'menu menu--inline',
					'depth'          => 1,
				)
			);
			}
			?>
		</div>
	</div>

	<div class="container brand">
		<a class="brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_kses_post( get_custom_logo() ); ?>
			<?php else : ?>
				<img class="brand__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/linux-logo-400.png' ); ?>" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/linux-logo-400.png' ); ?> 1x, <?php echo esc_url( get_template_directory_uri() . '/assets/img/linux-logo.png' ); ?> 2x" width="127" height="64" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<span class="screen-reader-text"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<div class="brand__banner">
			<?php if ( is_active_sidebar( 'header-banner' ) ) : ?>
				<?php dynamic_sidebar( 'header-banner' ); ?>
			<?php elseif ( ! lkd_is_amp() ) : ?>
				<iframe title="<?php esc_attr_e( 'Reklam', 'linux-wp-theme' ); ?>" id="af501f86" name="af501f86" src="https://reklam.lkd.org.tr/www/delivery/afr.php?zoneid=1&amp;target=_blank&amp;cb=<?php echo esc_attr( (string) wp_rand() ); ?>" loading="lazy" scrolling="no" width="468" height="60" allow="autoplay"></iframe>
			<?php endif; ?>
		</div>

		<button id="nav-toggle-btn" class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
			<span class="nav-toggle__bars" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menü', 'linux-wp-theme' ); ?></span>
		</button>
	</div>

	<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Ana menü', 'linux-wp-theme' ); ?>">
		<div class="container primary-nav__inner">
			<?php
			$args = array(
				'theme_location' => 'menu',
				'container'      => false,
				'menu_class'     => 'menu menu--primary',
				'fallback_cb'    => 'lkd_menu_fallback',
			);
			wp_nav_menu( $args );
			if ( ! lkd_is_landing() ) {
				get_search_form();
			}
			?>
		</div>
	</nav>
</header>

<main id="content" class="site-main">
