<?php
/**
 * Post lists: home, archives and search results.
 */
get_header();
kratos_layout_open( 'home' );

get_template_part( 'template-parts/layout/archive-header' );

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content/content', get_post_format() );
	}
	kratos_pages( 3 );
} else {
	?>
	<div class="kratos-hentry clearfix">
		<h1 class="kratos-post-header-title"><?php esc_html_e( 'Sorry, no content found.', 'kratos' ); ?></h1>
		<?php get_search_form(); ?>
	</div>
	<?php
}

kratos_layout_close( 'home' );
get_footer();
