<?php
/**
 * Floating "edit" button for editors on singular views.
 */
if ( ! is_singular() || ! current_user_can( 'edit_post', get_queried_object_id() ) ) {
	return;
}
?>
<div class="cd-tool text-center">
	<div class="<?php echo kratos_option( 'cd_weixin' ) ? 'edit-box2 ' : ''; ?>edit-box"><?php edit_post_link( '<span class="fa fa-pencil" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Edit', 'kratos' ) . '</span>' ); ?></div>
</div>
