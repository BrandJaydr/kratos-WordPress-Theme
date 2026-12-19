<?php
/**
 * Template Name: Friend Links Template
 *
 * Friend links in random order, with an application form.
 */
get_header();
kratos_layout_open( 'page' );

while ( have_posts() ) :
	the_post();
	$bookmarks = get_bookmarks( array( 'orderby' => 'rand' ) );
	?>
	<article id="post-<?php the_ID(); ?>" <?php kratos_post_class(); ?>>
		<div class="kratos-hentry kratos-post-inner clearfix">
			<div class="kratos-post-content-l">
				<h2 class="title-h2 text-center"><?php the_title(); ?></h2>
				<p class="text-center text-muted"><?php esc_html_e( 'Friend links, in a new random order on every visit.', 'kratos' ); ?></p>
				<div class="linkpage">
					<hr>
					<ul>
					<?php
					foreach ( $bookmarks as $bookmark ) {
						$img = $bookmark->link_image ? $bookmark->link_image : get_template_directory_uri() . '/static/images/avatar.png';
						printf(
							'<li><a href="%s" target="_blank" rel="noopener"><img src="%s" alt="" loading="lazy"><h4>%s</h4><p>%s</p></a></li>',
							esc_url( $bookmark->link_url ),
							esc_url( $img ),
							esc_html( $bookmark->link_name ),
							esc_html( $bookmark->link_description )
						);
					}
					?>
					</ul>
					<hr>
					<?php get_template_part( 'template-parts/content/link-apply-form' ); ?>
				</div>
				<?php the_content(); ?>
			</div>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

kratos_layout_close( 'page' );
get_footer();
