<?php
/**
 * Ana sayfa / yazı listesi.
 *
 * @package linux-wp-theme
 */
get_header();

$is_front = is_home() && ! is_paged();
?>

<?php if ( $is_front ) : ?>
<section class="hero">
	<div class="container hero__inner">
		<div class="hero__copy">
			<h1 class="hero__title"><?php echo esc_html( lkd_opt( 'hero_title' ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( lkd_opt( 'hero_text' ) ); ?></p>
			<?php if ( lkd_opt( 'hero_btn' ) && lkd_opt( 'hero_url' ) ) : ?>
				<a class="btn btn--accent" href="<?php echo esc_url( lkd_url( lkd_opt( 'hero_url' ) ) ); ?>"><?php echo esc_html( lkd_opt( 'hero_btn' ) ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
		<div class="hero__art" aria-hidden="true">
			<div class="term">
				<div class="term__bar"><i></i><i></i><i></i></div>
				<pre class="term__body"><span class="c1">$</span> sudo apt install özgürlük
<span class="c2">Okunuyor... Bitti</span>
<span class="c2">Linux 25 yaşında 🐧</span>
<span class="c1">$</span> <span class="cur"></span></pre>
			</div>
			<img class="hero__tux" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/tux-cap.png' ); ?>" alt="" width="120" height="143" loading="lazy">
		</div>
		<ul class="quick" role="list">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<?php if ( lkd_opt( "card{$i}_title" ) ) : ?>
				<li>
					<a class="quick__item" href="<?php echo esc_url( lkd_url( lkd_opt( "card{$i}_url" ) ) ); ?>">
						<span class="quick__num" aria-hidden="true"><?php echo (int) $i; ?></span>
						<span class="quick__body">
							<strong><?php echo esc_html( lkd_opt( "card{$i}_title" ) ); ?></strong>
							<span><?php echo esc_html( lkd_opt( "card{$i}_text" ) ); ?></span>
						</span>
					</a>
				</li>
				<?php endif; ?>
			<?php endfor; ?>
		</ul>
	</div>
</section>
<section class="container info" aria-label="<?php esc_attr_e( 'Bilgi', 'linux-wp-theme' ); ?>">
	<?php foreach ( array( 2, 3 ) as $n ) : ?>
		<div class="info__box">
			<h2><?php echo esc_html( lkd_opt( "info{$n}_title" ) ); ?></h2>
			<p><?php echo esc_html( lkd_opt( "info{$n}_text" ) ); ?></p>
		</div>
	<?php endforeach; ?>
</section>
<?php get_template_part( 'template-parts/distro-finder' ); ?>
<?php endif; ?>

<?php if ( ! $is_front ) : ?>
<div class="container layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'layout--sidebar' : 'layout--full'; ?>">
	<div class="layout__main">
		<h2 class="section-title"><?php echo $is_front ? esc_html__( 'Son Yazılar', 'linux-wp-theme' ) : esc_html__( 'Yazılar', 'linux-wp-theme' ); ?></h2>

		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
			<?php lkd_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Henüz yazı yok.', 'linux-wp-theme' ); ?></p>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>

<?php endif; ?>

<?php get_footer(); ?>
