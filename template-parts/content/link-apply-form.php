<?php
/**
 * Friend-link application form. Handled by inc/friend-links.php.
 */
?>
<details class="link-apply" id="link-apply"<?php echo kratos_request_text( 'link_apply', 'get' ) ? ' open' : ''; ?>>
	<summary class="btn btn-success"><?php esc_html_e( 'Apply', 'kratos' ); ?></summary>
	<?php echo kratos_link_application_notice(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
	<h4><?php esc_html_e( 'Friend Link Application', 'kratos' ); ?></h4>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="kratos-link-form">
		<input type="hidden" name="action" value="kratos_link_apply">
		<?php wp_nonce_field( 'kratos_link_apply', 'kratos_link_nonce' ); ?>
		<p class="kratos-hp" aria-hidden="true"><label><?php esc_html_e( 'Leave this empty', 'kratos' ); ?> <input type="text" name="kratos_website_hp" tabindex="-1" autocomplete="off"></label></p>
		<?php
		$fields = array(
			array( 'webname', 'text', 'fa-user', __( 'Name', 'kratos' ), 'maxlength="60" required' ),
			array( 'web', 'url', 'fa-link', __( 'Website URL', 'kratos' ), 'required' ),
			array( 'introduce', 'text', 'fa-id-card-o', __( 'Personal Intro', 'kratos' ), 'maxlength="200"' ),
			array( 'avater', 'url', 'fa-file-image-o', __( 'Avatar Link', 'kratos' ), '' ),
			array( 'mail', 'email', 'fa-envelope-o', __( 'Your Email (you will be notified once added)', 'kratos' ), 'required' ),
		);
		foreach ( $fields as $field ) {
			printf(
				'<div class="input-group"><span class="input-group-addon"><i class="fa %3$s" aria-hidden="true"></i></span><input type="%2$s" name="%1$s" class="form-control" placeholder="%4$s" aria-label="%4$s" %5$s></div>',
				esc_attr( $field[0] ),
				esc_attr( $field[1] ),
				esc_attr( $field[2] ),
				esc_attr( $field[3] ),
				$field[4] // Static attribute string.
			);
		}
		?>
		<button type="submit" class="btn btn-info"><?php esc_html_e( 'Submit Application', 'kratos' ); ?></button>
	</form>
</details>
