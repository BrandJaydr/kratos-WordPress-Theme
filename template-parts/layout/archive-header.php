<?php
/**
 * Heading above post lists: banner on the home page, title elsewhere.
 */
if ( is_home() && ! is_paged() ) {
	kratos_banner();
	return;
}
$title       = '';
$description = '';
if ( is_category() && kratos_option( 'show_head_cat' ) ) {
	/* translators: %s: category name. */
	$title       = sprintf( __( 'Category: %s', 'kratos' ), single_cat_title( '', false ) );
	$description = category_description();
} elseif ( is_tag() && kratos_option( 'show_head_tag' ) ) {
	/* translators: %s: tag name. */
	$title       = sprintf( __( 'Tag: %s', 'kratos' ), single_tag_title( '', false ) );
	$description = tag_description();
} elseif ( is_search() ) {
	/* translators: %s: search terms. */
	$title = sprintf( __( 'Search Results: %s', 'kratos' ), get_search_query( false ) );
} elseif ( is_author() || is_date() ) {
	$title = get_the_archive_title();
}
if ( '' === $title ) {
	return;
}
?>
<div class="kratos-hentry clearfix">
	<h1 class="kratos-post-header-title"><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></h1>
	<?php if ( $description ) : ?>
		<div class="kratos-post-header-title"><?php echo wp_kses_post( $description ); ?></div>
	<?php endif; ?>
</div>
