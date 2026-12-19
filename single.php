<?php
/**
 * A single post.
 */
get_header();
kratos_layout_open( 'post' );

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/content/single', get_post_format() );
}

kratos_layout_close( 'post' );
get_footer();
