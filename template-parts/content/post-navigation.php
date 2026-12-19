<?php
/**
 * Previous / next post links.
 */
$prev_post = get_previous_post();
$next_post = get_next_post();
if ( ! $prev_post && ! $next_post ) {
	return;
}
?>
<nav class="navigation post-navigation clearfix" aria-label="<?php esc_attr_e( 'Posts', 'kratos' ); ?>">
	<?php if ( $prev_post ) : ?>
		<div class="nav-previous clearfix">
			<a title="<?php echo esc_attr( get_the_title( $prev_post ) ); ?>" href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" rel="prev">&lt; <?php esc_html_e( 'Previous', 'kratos' ); ?></a>
		</div>
	<?php endif; ?>
	<?php if ( $next_post ) : ?>
		<div class="nav-next">
			<a title="<?php echo esc_attr( get_the_title( $next_post ) ); ?>" href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" rel="next"><?php esc_html_e( 'Next', 'kratos' ); ?> &gt;</a>
		</div>
	<?php endif; ?>
</nav>
