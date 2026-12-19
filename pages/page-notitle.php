<?php
/**
 * Template Name: No Title Page Template
 *
 * A page without its title heading.
 */
get_header();
kratos_layout_open( 'page' );

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/content/page', null, array( 'show_title' => false ) );
}

kratos_layout_close( 'page' );
get_footer();
