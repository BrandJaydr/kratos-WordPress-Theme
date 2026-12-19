<?php
/**
 * Shared helpers used across the theme.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the visitor is browsing in the alternate "Bibo" (Bilibili-style) layout.
 *
 * Replaces the scattered, unchecked `$_COOKIE['goto_bibo']==1` comparisons, which
 * raised "undefined array key" warnings on every request under PHP 8.
 *
 * @return bool
 */
function kratos_is_bibo() {
	if ( ! kratos_option( 'bibo_open' ) || ! kratos_option( 'bibo_pagelink' ) ) {
		return false;
	}
	return isset( $_COOKIE['goto_bibo'] ) && '1' === $_COOKIE['goto_bibo']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
}

/**
 * Read a scalar request value safely.
 *
 * @param string $key     Key to read.
 * @param string $source  'get', 'post' or 'request'.
 * @param string $default Default when missing.
 * @return string Unslashed, sanitized text.
 */
function kratos_request_text( $key, $source = 'request', $default = '' ) {
	switch ( $source ) {
		case 'get':
			$bag = $_GET; // phpcs:ignore WordPress.Security.NonceVerification
			break;
		case 'post':
			$bag = $_POST; // phpcs:ignore WordPress.Security.NonceVerification
			break;
		default:
			$bag = $_REQUEST; // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( ! isset( $bag[ $key ] ) || is_array( $bag[ $key ] ) ) {
		return $default;
	}
	return sanitize_text_field( wp_unslash( $bag[ $key ] ) );
}

/**
 * The visitor's IP address.
 *
 * Only REMOTE_ADDR is trusted. Client-supplied headers such as X-Forwarded-For can be
 * forged, which previously let anyone bypass the login lockout by rotating a header.
 * Sites behind a trusted reverse proxy can override the result with the
 * `kratos_client_ip` filter.
 *
 * @return string
 */
function kratos_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
		$ip = 'unknown';
	}
	return (string) apply_filters( 'kratos_client_ip', $ip );
}

/**
 * Like count for a post.
 *
 * @param int|null $post_id Post ID, defaults to the current post.
 * @return int
 */
function kratos_get_love_count( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	return (int) get_post_meta( $post_id, 'love', true );
}

/**
 * Whether the current visitor already liked a post (cookie based).
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function kratos_has_loved( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	return isset( $_COOKIE[ 'love_' . $post_id ] );
}

/**
 * Popular posts by comment count within a time window.
 *
 * Replaces two hand-built SQL queries with WP_Query (cached, no string-built SQL).
 *
 * @param int $days Look-back window in days.
 * @param int $nums Number of posts.
 * @return WP_Post[]
 */
function kratos_popular_posts( $days = 30, $nums = 5 ) {
	return get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => max( 1, (int) $nums ),
			'orderby'             => 'comment_count',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'date_query'          => array(
				array(
					'after'     => absint( $days ) . ' days ago',
					'inclusive' => true,
				),
			),
		)
	);
}
