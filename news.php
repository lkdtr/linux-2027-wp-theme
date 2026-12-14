<?php
/**
 * Template Name: News
 *
 * @package linux-wp-theme
 */
get_header();

$cur_page   = max( 1, absint( get_query_var( 'page' ) ? get_query_var( 'page' ) : get_query_var( 'paged' ) ) );
$news_query = new WP_Query(
	array(
		'posts_per_page' => 12,
		'paged'          => $cur_page,
	)
);
?>
<div class="container layout layout--full">
	<div class="layout__main">
		<?php get_template_part( 'template-parts/news-menu' ); ?>
		<div class="cards">
			<?php
			while ( $news_query->have_posts() ) :
				$news_query->the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php
		echo wp_kses_post(
			paginate_links(
				array(
					'total'     => $news_query->max_num_pages,
					'current'   => $cur_page,
					'prev_text' => __( '← Yeni', 'linux-wp-theme' ),
					'next_text' => __( 'Eski →', 'linux-wp-theme' ),
					'type'      => 'list',
				)
			)
		);
		?>
	</div>
</div>
<?php get_footer(); ?>
