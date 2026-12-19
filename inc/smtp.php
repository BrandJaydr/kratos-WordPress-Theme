<?php
/**
 * SMTP delivery and the theme's HTML notification emails.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

/**
 * Configure PHPMailer for SMTP when enabled in Theme Settings.
 *
 * The previous version silently fell back to a third party's mail server and
 * placeholder credentials when fields were left blank. Now SMTP is only used
 * when a host has been configured.
 *
 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer Mailer instance.
 */
function mail_smtp( $phpmailer ) {
	if ( 1 != kratos_option( 'mail_smtps' ) || ! kratos_option( 'mail_host' ) ) { // phpcs:ignore Universal.Operators.StrictComparisons
		return;
	}
	$phpmailer->isSMTP();
	$phpmailer->Host       = kratos_option( 'mail_host' );
	$phpmailer->Port       = (int) kratos_option( 'mail_port', 587 );
	$phpmailer->SMTPAuth   = 1 == kratos_option( 'mail_smtpauth' ); // phpcs:ignore Universal.Operators.StrictComparisons
	$phpmailer->Username   = kratos_option( 'mail_username' );
	$phpmailer->Password   = kratos_option( 'mail_passwd' );
	$secure                = strtolower( (string) kratos_option( 'mail_smtpsecure' ) );
	$phpmailer->SMTPSecure = in_array( $secure, array( 'ssl', 'tls' ), true ) ? $secure : ( 'starttls' === $secure ? 'tls' : '' );
	if ( kratos_option( 'mail_username' ) && is_email( kratos_option( 'mail_username' ) ) ) {
		$phpmailer->From = kratos_option( 'mail_username' );
	}
	$phpmailer->FromName = kratos_option( 'mail_name' ) ? kratos_option( 'mail_name' ) : wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );
}
add_action( 'phpmailer_init', 'mail_smtp' );

/**
 * Wrap content in the theme's email layout.
 *
 * @param string $greeting  Plain-text name to greet (escaped here).
 * @param string $intro     Plain-text intro paragraph (escaped here).
 * @param array  $columns   Map of column heading => cell HTML (cells must already be escaped).
 * @return string
 */
function kratos_mail_template( $greeting, $intro, $columns ) {
	$blogname = esc_html( wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ) );
	$th_style = 'padding:5px 0;text-indent:8px;border:1px solid #eee;border-width:0 1px 1px 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:normal;color:#a0a0a0;background:#eee;border-color:#dfdfdf';
	$td_style = 'padding:5px 0;text-indent:8px;border:1px solid #eee;border-width:0 1px 1px 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis';
	$head     = '';
	$cells    = '';
	foreach ( $columns as $heading => $cell ) {
		$head  .= '<th style="' . $th_style . '">' . esc_html( $heading ) . '</th>';
		$cells .= '<td style="' . $td_style . '">' . $cell . '</td>';
	}
	return '<style>img.wp-smiley{width:auto!important;height:auto!important;max-height:8em!important;margin-top:-4px;display:inline}</style>
<div style="background:#ececec;width:100%;padding:50px 0;text-align:center">
	<div style="background:#fff;max-width:750px;text-align:left;position:relative;margin:0 auto;font-size:14px;line-height:1.5">
		<div style="padding:25px 40px;background:#518bcb;border-bottom:1px solid #467ec3">
			<h1 style="color:#fff;font-size:25px;line-height:30px;margin:0"><a href="' . esc_url( home_url( '/' ) ) . '" style="text-decoration:none;color:#FFF">' . $blogname . '</a></h1>
		</div>
		<div style="padding:35px 40px 30px">
			<h2 style="font-size:18px;margin:5px 0">Hi ' . esc_html( trim( $greeting ) ) . ':</h2>
			<p style="color:#313131;line-height:20px;font-size:15px;margin:20px 0">' . esc_html( $intro ) . '</p>
			<table cellspacing="0" style="font-size:14px;text-align:center;border:1px solid #ccc;table-layout:fixed;width:100%">
				<thead><tr>' . $head . '</tr></thead>
				<tbody><tr>' . $cells . '</tr></tbody>
			</table>
			<br>
			<div style="font-size:13px;color:#a0a0a0;padding-top:10px">This email was sent automatically. If you did not expect it, please ignore it.</div>
			<div style="padding-top:20px;font-size:12px;color:#a0a0a0">
				<p style="color:#a0a0a0;line-height:18px;font-size:12px;margin:5px 0">' . $blogname . '</p>
				<p style="color:#a0a0a0;line-height:18px;font-size:12px;margin:5px 0">' . esc_html( wp_date( 'Y-m-d' ) ) . '</p>
			</div>
		</div>
	</div>
</div>';
}

/**
 * Send an HTML email.
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $message HTML body.
 * @return bool
 */
function kratos_send_html_mail( $to, $subject, $message ) {
	return wp_mail( $to, $subject, $message, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * Link markup used inside notification tables.
 *
 * @param string $url   URL.
 * @param string $label Label.
 * @return string
 */
function kratos_mail_link( $url, $label ) {
	return '<a href="' . esc_url( $url ) . '" style="color:#1E5494;text-decoration:none;vertical-align:middle" target="_blank">' . esc_html( $label ) . '</a>';
}

/**
 * Comment content for emails: escaped text with smilies.
 *
 * @param WP_Comment $comment Comment.
 * @return string
 */
function kratos_mail_comment_text( $comment ) {
	return convert_smilies( esc_html( wp_strip_all_tags( trim( $comment->comment_content ) ) ) );
}

/**
 * Tell a commenter their comment was approved.
 *
 * @param WP_Comment $comment Comment.
 */
function kratos_comment_approved( $comment ) {
	if ( ! is_email( $comment->comment_author_email ) ) {
		return;
	}
	$message = kratos_mail_template(
		$comment->comment_author,
		'Your comment has been approved by the administrator and is now displayed on the article page.',
		array(
			'Article' => '《' . esc_html( get_the_title( $comment->comment_post_ID ) ) . '》',
			'Content' => kratos_mail_comment_text( $comment ),
			'Action'  => kratos_mail_link( get_comment_link( $comment ), 'View Comment' ),
		)
	);
	kratos_send_html_mail( trim( $comment->comment_author_email ), '[Notification] Your comment has been approved', $message );
	// A reply that sat in moderation should still notify the person it replies to.
	kratos_comment_reply_notify( $comment );
}
add_action( 'comment_unapproved_to_approved', 'kratos_comment_approved' );

/**
 * Notify the parent commenter about a reply.
 *
 * Only approved replies are sent: previously pending (and spam-queued) replies were
 * emailed too, which let spammers use the site as a mail relay.
 *
 * @param WP_Comment $comment Reply.
 */
function kratos_comment_reply_notify( $comment ) {
	if ( ! $comment || ! $comment->comment_parent || '1' !== (string) $comment->comment_approved ) {
		return;
	}
	$parent = get_comment( $comment->comment_parent );
	if ( ! $parent || ! is_email( $parent->comment_author_email ) || $parent->comment_author_email === $comment->comment_author_email ) {
		return;
	}
	$message = kratos_mail_template(
		$parent->comment_author,
		'One of your comments has a new reply.',
		array(
			'Original' => kratos_mail_comment_text( $parent ),
			'Reply'    => kratos_mail_comment_text( $comment ),
			'Author'   => esc_html( $comment->comment_author ),
			'Action'   => kratos_mail_link( get_comment_link( $comment ), 'View Reply' ),
		)
	);
	kratos_send_html_mail( trim( $parent->comment_author_email ), '[Notification] Your comment has a new reply', $message );
}

/**
 * Hook for new comments.
 *
 * @param int $comment_id Comment ID.
 */
function comment_mail_notify( $comment_id ) {
	kratos_comment_reply_notify( get_comment( $comment_id ) );
}
add_action( 'comment_post', 'comment_mail_notify' );

/**
 * Styled password-reset email (headers set via the notification filter so the
 * HTML content type does not leak into every other email sent in the request).
 *
 * @param array   $defaults   Email args.
 * @param string  $key        Reset key.
 * @param string  $user_login Login.
 * @param WP_User $user_data  User.
 * @return array
 */
function kratos_reset_password_email( $defaults, $key, $user_login, $user_data ) {
	$reset_url              = network_site_url( 'wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode( $user_login ), 'login' );
	$defaults['message']    = kratos_mail_template(
		$user_data->display_name,
		'You requested a password reset. Use the link below to choose a new password.',
		array(
			'Account' => esc_html( $user_login ),
			'Email'   => esc_html( $user_data->user_email ),
			'Action'  => kratos_mail_link( $reset_url, 'Reset Now' ),
		)
	);
	$defaults['headers']    = array( 'Content-Type: text/html; charset=UTF-8' );
	return $defaults;
}
add_filter( 'retrieve_password_notification_email', 'kratos_reset_password_email', 10, 4 );

/**
 * Welcome email for visitors who registered through the theme's form with their
 * own password ("mail_reg"). Other registrations use WordPress' standard
 * notification, which sends a secure set-password link instead of a plaintext
 * password. The old code reset the password of *every* new user (including users
 * created by administrators) and emailed it in plain text.
 *
 * @param int $user_id User ID.
 */
function kratos_pwd_register_mail( $user_id ) {
	if ( ! kratos_option( 'mail_reg' ) || ! isset( $_POST['kratos_human_sig'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$user = get_user_by( 'id', $user_id );
	if ( ! $user ) {
		return;
	}
	$message = kratos_mail_template(
		$user->nickname ? $user->nickname : $user->user_login,
		'Congratulations on your successful registration. You can now log in with the password you chose.',
		array(
			'Account' => esc_html( $user->user_login ),
			'Email'   => esc_html( $user->user_email ),
			'Action'  => kratos_mail_link( wp_login_url(), 'Login Now' ),
		)
	);
	kratos_send_html_mail( $user->user_email, '[' . wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ) . '] Welcome', $message );
}
add_action( 'user_register', 'kratos_pwd_register_mail', 101 );

/**
 * Users who chose their own password don't need WordPress' set-password email.
 *
 * @param bool $send Whether to send.
 * @return bool
 */
function kratos_skip_core_new_user_mail( $send ) {
	if ( kratos_option( 'mail_reg' ) && isset( $_POST['kratos_human_sig'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	return $send;
}
add_filter( 'wp_send_new_user_notification_to_user', 'kratos_skip_core_new_user_mail' );
