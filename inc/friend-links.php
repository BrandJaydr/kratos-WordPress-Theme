<?php
/**
 * Friend-link ("blogroll") applications submitted from the Friend Links page template.
 *
 * Replaces the old handler in pages/page-link.php, which accepted any GET or POST
 * request without a nonce, stored raw input and emailed it to the admin as HTML.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

const KRATOS_LINK_APPLICATIONS = 'kratos_link_applications';

/**
 * Pending applications, migrating the legacy "!!]"/"]!!" delimited string once.
 *
 * @return array[] List of applications keyed by ID.
 */
function kratos_get_link_applications() {
	$apps = get_option( KRATOS_LINK_APPLICATIONS, null );
	if ( is_array( $apps ) ) {
		return $apps;
	}
	$apps   = array();
	$legacy = (string) get_option( 'application_list', '' );
	foreach ( array_filter( explode( ']!!', html_entity_decode( $legacy, ENT_QUOTES ) ) ) as $row ) {
		$fields = explode( '!!]', $row ) + array( '', '', '', '', '' );
		$app    = kratos_sanitize_link_application(
			array(
				'name'      => $fields[0],
				'url'       => $fields[1],
				'intro'     => 'None' === $fields[2] ? '' : $fields[2],
				'avatar'    => 'None' === $fields[3] ? '' : $fields[3],
				'email'     => $fields[4],
				'submitted' => 0,
			)
		);
		if ( $app['name'] && $app['url'] ) {
			$apps[ wp_generate_uuid4() ] = $app;
		}
	}
	update_option( KRATOS_LINK_APPLICATIONS, $apps, false );
	delete_option( 'application_list' );
	return $apps;
}

/**
 * Sanitize one application.
 *
 * @param array $raw Raw values.
 * @return array
 */
function kratos_sanitize_link_application( $raw ) {
	return array(
		'name'      => mb_substr( sanitize_text_field( $raw['name'] ?? '' ), 0, 60 ),
		'url'       => esc_url_raw( $raw['url'] ?? '', array( 'http', 'https' ) ),
		'intro'     => mb_substr( sanitize_text_field( $raw['intro'] ?? '' ), 0, 200 ),
		'avatar'    => esc_url_raw( $raw['avatar'] ?? '', array( 'http', 'https' ) ),
		'email'     => sanitize_email( $raw['email'] ?? '' ),
		'submitted' => (int) ( $raw['submitted'] ?? time() ),
	);
}

/**
 * Handle a visitor's application (admin-post.php?action=kratos_link_apply).
 */
function kratos_handle_link_application() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'link_apply', $back );
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'link_apply', $code, $back ) . '#link-apply' );
		exit;
	};

	if ( ! isset( $_POST['kratos_link_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['kratos_link_nonce'] ) ), 'kratos_link_apply' ) ) {
		$fail( 'expired' );
	}
	// Honeypot: real visitors never see or fill this field.
	if ( '' !== kratos_request_text( 'kratos_website_hp', 'post' ) ) {
		$fail( 'ok' );
	}
	// At most 3 applications per IP per hour.
	$rate_key = 'kratos_link_rate_' . md5( kratos_client_ip() );
	$count    = (int) get_transient( $rate_key );
	if ( $count >= 3 ) {
		$fail( 'limit' );
	}

	$app = kratos_sanitize_link_application(
		array(
			'name'   => kratos_request_text( 'webname', 'post' ),
			'url'    => kratos_request_text( 'web', 'post' ),
			'intro'  => kratos_request_text( 'introduce', 'post' ),
			'avatar' => kratos_request_text( 'avater', 'post' ),
			'email'  => kratos_request_text( 'mail', 'post' ),
		)
	);
	if ( ! $app['name'] || ! $app['url'] || ! is_email( $app['email'] ) ) {
		$fail( 'invalid' );
	}

	$apps = kratos_get_link_applications();
	if ( count( $apps ) >= 100 ) {
		$fail( 'limit' );
	}
	$apps[ wp_generate_uuid4() ] = $app;
	update_option( KRATOS_LINK_APPLICATIONS, $apps, false );
	set_transient( $rate_key, $count + 1, HOUR_IN_SECONDS );

	wp_mail(
		get_option( 'admin_email' ),
		'New Friend Link Application',
		sprintf(
			"Name: %s\nWebsite: %s\nIntro: %s\nAvatar: %s\nEmail: %s\n\nReview it under Settings > Theme Tools:\n%s",
			$app['name'],
			$app['url'],
			$app['intro'],
			$app['avatar'],
			$app['email'],
			admin_url( 'options-general.php?page=live2d-plugin' )
		)
	);
	$fail( 'ok' );
}
add_action( 'admin_post_kratos_link_apply', 'kratos_handle_link_application' );
add_action( 'admin_post_nopriv_kratos_link_apply', 'kratos_handle_link_application' );

/**
 * Approve an application: create the link and notify the applicant.
 *
 * @param string $id Application ID.
 * @return bool
 */
function kratos_approve_link_application( $id ) {
	$apps = kratos_get_link_applications();
	if ( ! isset( $apps[ $id ] ) ) {
		return false;
	}
	$app = $apps[ $id ];
	require_once ABSPATH . 'wp-admin/includes/bookmark.php';
	$link_id = wp_insert_link(
		array(
			'link_name'        => $app['name'],
			'link_url'         => $app['url'],
			'link_description' => $app['intro'],
			'link_image'       => $app['avatar'],
			'link_target'      => '_blank',
		),
		true
	);
	if ( is_wp_error( $link_id ) ) {
		return false;
	}
	unset( $apps[ $id ] );
	update_option( KRATOS_LINK_APPLICATIONS, $apps, false );
	if ( is_email( $app['email'] ) ) {
		wp_mail( $app['email'], 'Friend Link Application Approved!', "Hello, your friend link application has been approved!\n\n" . home_url( '/' ) );
	}
	return true;
}

/**
 * Discard an application.
 *
 * @param string $id Application ID.
 */
function kratos_delete_link_application( $id ) {
	$apps = kratos_get_link_applications();
	unset( $apps[ $id ] );
	update_option( KRATOS_LINK_APPLICATIONS, $apps, false );
}

/**
 * Status message for the application form, from the redirect's query arg.
 *
 * @return string Escaped HTML or ''.
 */
function kratos_link_application_notice() {
	$messages = array(
		'ok'      => array( 'success', 'Application submitted, please wait for the webmaster to review it! You will receive an email once it is approved.' ),
		'invalid' => array( 'danger', 'Please fill in your name, a valid website URL and a valid email address.' ),
		'limit'   => array( 'warning', 'Too many applications right now, please try again later.' ),
		'expired' => array( 'warning', 'The form expired, please try again.' ),
	);
	$code = kratos_request_text( 'link_apply', 'get' );
	if ( ! isset( $messages[ $code ] ) ) {
		return '';
	}
	return '<div class="alert alert-' . esc_attr( $messages[ $code ][0] ) . '" role="status">' . esc_html( $messages[ $code ][1] ) . '</div>';
}
