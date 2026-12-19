<?php
/**
 * Template Name: Article Archive Template
 *
 * Tag cloud plus a month-by-month timeline of every published post.
 */

/**
 * Print the archive tag cloud and timeline.
 */
function kratos_archives_body() {
	$colors = array( 'dark', 'success', 'warning', 'primary', 'danger', 'info' );
	$posts  = get_posts(
		array(
			'numberposts'      => -1,
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'suppress_filters' => false,
		)
	);
	$counts = wp_count_posts();
	$pages  = wp_count_posts( 'page' );
	?>
	<div id="archives">
		<h2 class="title-h2 text-center"><?php esc_html_e( 'Article Archives', 'kratos' ); ?></h2>
		<p class="text-center text-muted">
			<?php
			printf(
				/* translators: 1: number of posts, 2: number of pages. */
				esc_html__( 'Currently there are %1$s public posts and %2$s public pages.', 'kratos' ),
				esc_html( number_format_i18n( $counts->publish ) ),
				esc_html( number_format_i18n( $pages->publish ) )
			);
			?>
		</p>
		<hr>
		<h4><?php esc_html_e( 'Tags', 'kratos' ); ?></h4>
		<div class="arc-tag">
			<?php
			wp_tag_cloud(
				array(
					'unit'     => 'px',
					'smallest' => 14,
					'largest'  => 14,
					'number'   => 25,
					'format'   => 'flat',
					'orderby'  => 'count',
					'order'    => 'RAND',
				)
			);
			?>
		</div>
		<hr>
		<h4><?php esc_html_e( 'Archives', 'kratos' ); ?></h4>
		<ul class="kratos-timeline">
		<?php
		$month = '';
		$color = $colors[0];
		foreach ( $posts as $i => $archive_post ) {
			$this_month = get_the_time( 'Y-m', $archive_post );
			if ( $this_month !== $month ) {
				$month = $this_month;
				$color = $colors[ crc32( $month ) % count( $colors ) ];
				printf(
					'<li class="tl-header"><h2 class="btn btn-sm btn-%1$s btn-rounded m-t-none" id="archive-%2$s">%3$s</h2></li>',
					esc_attr( $color ),
					esc_attr( $month ),
					esc_html( $month )
				);
			}
			printf(
				'<li class="tl-item"><div class="tl-wrap b-%1$s"><span class="tl-date">%2$s</span><h3 class="tl-content panel padder h5 l-h bg-%1$s"><span class="arrow arrow-%1$s left pull-up" aria-hidden="true"></span><a href="%3$s" class="text-lt">%4$s</a></h3></div></li>',
				esc_attr( $color ),
				esc_html( get_the_time( 'd', $archive_post ) ),
				esc_url( get_permalink( $archive_post ) ),
				esc_html( get_the_title( $archive_post ) )
			);
		}
		?>
			<li class="tl-header"><div class="btn btn-sm btn-default btn-rounded"><?php esc_html_e( 'Start', 'kratos' ); ?></div></li>
		</ul>
	</div>
	<hr>
	<?php
}

get_header();
kratos_layout_open( 'page' );

while ( have_posts() ) {
	the_post();
	get_template_part(
		'template-parts/content/page',
		null,
		array(
			'show_title'     => false,
			'before_content' => 'kratos_archives_body',
		)
	);
}

kratos_layout_close( 'page' );
get_footer();
