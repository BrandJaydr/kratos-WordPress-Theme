<?php
/**
 * Like / donate / share buttons.
 *
 * @param array $args { like: bool, donate: bool, share: bool }
 */
$args = wp_parse_args( $args ?? array(), array( 'like' => false, 'donate' => false, 'share' => false ) );
// Donations need at least one payment QR code.
$args['donate'] = $args['donate'] && kratos_module_active( 'donate' ) && ( kratos_option( 'alipayqr_url' ) || kratos_option( 'wechatpayqr_url' ) );
$args['share']  = $args['share'] && kratos_module_active( 'share' );
if ( ! $args['like'] && ! $args['donate'] && ! $args['share'] ) {
	return;
}
?>
<div class="post-like-donate text-center clearfix" id="post-like-donate">
	<?php if ( $args['donate'] ) : ?>
		<a href="#" role="button" class="Donate"><i class="fa fa-bitcoin" aria-hidden="true"></i> <?php esc_html_e( 'Donate', 'kratos' ); ?></a>
	<?php endif; ?>
	<?php if ( $args['like'] ) : ?>
		<a href="#" role="button" id="btn" data-action="love" data-id="<?php the_ID(); ?>" class="Love<?php echo kratos_has_loved( get_the_ID() ) ? ' done' : ''; ?>"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> <?php esc_html_e( 'Like', 'kratos' ); ?></a>
	<?php endif; ?>
	<?php if ( $args['share'] ) : ?>
		<a href="#" role="button" class="Share"><i class="fa fa-share-alt" aria-hidden="true"></i> <?php esc_html_e( 'Share', 'kratos' ); ?></a>
		<?php require_once get_template_directory() . '/inc/share.php'; ?>
	<?php endif; ?>
</div>
