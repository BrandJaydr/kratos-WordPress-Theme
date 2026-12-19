<?php
/**
 * A page.
 */
get_header();
kratos_layout_open( 'page' );

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/content/page' );
}

kratos_layout_close( 'page' );
get_footer();
