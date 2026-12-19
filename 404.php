<?php
/**
 * Not found.
 */
get_header();
kratos_layout_open( 'page' );
?>
<article class="kratos-hentry kratos-post-inner kratos-404">
	<p class="kratos-404-code" aria-hidden="true">404</p>
	<h1><?php esc_html_e( 'Page not found', 'kratos' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for doesn\'t exist or has moved. Try a search:', 'kratos' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'kratos' ); ?></a></p>
</article>
<?php
kratos_layout_close( 'page' );
get_footer();
