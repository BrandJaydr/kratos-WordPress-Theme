<?php
/**
 * Shared helpers used across the theme.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the Bibo layout can be used at all: the Bilibili module is on,
 * Bibo is enabled and its page is set.
 *
 * @return bool
 */
function kratos_bibo_available() {
	return kratos_module_active( 'bilibili' ) && kratos_option( 'bibo_open' ) && kratos_option( 'bibo_pagelink' );
}

/**
 * Whether the visitor is browsing in the alternate "Bibo" (Bilibili-style) layout.
 *
 * Replaces the scattered, unchecked `$_COOKIE['goto_bibo']==1` comparisons, which
 * raised "undefined array key" warnings on every request under PHP 8.
 *
 * @return bool
 */
function kratos_is_bibo() {
	if ( ! kratos_bibo_available() ) {
		return false;
	}
	// The Bilibili dynamics page always uses the Bibo layout.
	if ( did_action( 'wp' ) && is_page_template( 'pages/page-bibo.php' ) ) {
		return true;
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

/**
 * Sidebar layout for the current view: left_side, right_side or center.
 *
 * A singular post or page can override the theme setting with its
 * "Page Layout" box.
 *
 * @param string $context home, page or post.
 * @return string
 */
function kratos_layout( $context = 'home' ) {
	$allowed = array( 'left_side', 'right_side', 'center' );
	$options = array(
		'home' => 'home_side_bar',
		'page' => 'page_side_bar',
		'post' => 'side_bar',
	);
	$layout  = is_singular() ? get_post_meta( get_queried_object_id(), '_kratos_page_layout', true ) : '';
	if ( ! in_array( $layout, $allowed, true ) ) {
		$layout = kratos_option( $options[ $context ] ?? 'home_side_bar' );
	}
	if ( ! in_array( $layout, $allowed, true ) ) {
		$layout = 'right_side';
	}
	return apply_filters( 'kratos_layout', $layout, $context );
}

/**
 * Header style for the current view: "pic" (cover image) or "color".
 *
 * @return string
 */
function kratos_head_mode() {
	if ( is_singular() ) {
		$show = get_post_meta( get_queried_object_id(), '_kratos_show_header', true );
		if ( '1' === $show ) {
			return 'pic';
		}
		if ( '0' === $show ) {
			return 'color';
		}
	}
	return 'pic' === kratos_option( 'head_mode' ) ? 'pic' : 'color';
}

/**
 * Open the content area: Bibo wrapper or the container/row/sidebar grid.
 *
 * @param string $context home, page or post.
 */
function kratos_layout_open( $context = 'home' ) {
	get_template_part( 'template-parts/layout/open', null, array( 'context' => $context ) );
}

/**
 * Close what kratos_layout_open() opened.
 *
 * @param string $context Same value given to kratos_layout_open().
 */
function kratos_layout_close( $context = 'home' ) {
	get_template_part( 'template-parts/layout/close', null, array( 'context' => $context ) );
}

/**
 * Body classes for the active layout.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function kratos_body_classes( $classes ) {
	$classes[] = kratos_is_bibo() ? 'kratos-bibo-body' : 'kratos-standard';
	$classes[] = 'kratos-head-' . kratos_head_mode();
	if ( 'image' === kratos_option( 'background_mode' ) ) {
		$classes[] = 'custom-background';
	}
	return $classes;
}
add_filter( 'body_class', 'kratos_body_classes' );

/**
 * Print a class attribute like post_class(), without the bare "post"
 * class in the standard layout: the bundled Bilibili stylesheet styles
 * ".post" as a Bibo card.
 *
 * @param string|string[] $extra Extra classes.
 */
function kratos_post_class( $extra = '' ) {
	$extra   = is_array( $extra ) ? $extra : preg_split( '/\s+/', (string) $extra, -1, PREG_SPLIT_NO_EMPTY );
	$classes = get_post_class( $extra );
	if ( ! in_array( 'post', $extra, true ) ) {
		$classes = array_diff( $classes, array( 'post' ) );
	}
	echo 'class="' . esc_attr( implode( ' ', $classes ) ) . '"';
}

/**
 * Top-menu fallback when no menu is assigned: the home page plus top-level
 * pages, in the markup the theme's menu styles expect.
 *
 * @param array $args wp_nav_menu() arguments.
 */
function kratos_menu_fallback( $args ) {
	$pages = wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
			'echo'     => false,
			'number'   => 8,
		)
	);
	printf(
		'<nav id="%1$s"><ul id="%2$s" class="%3$s"><li class="%5$s"><a href="%6$s">%7$s</a></li>%4$s</ul></nav>',
		esc_attr( $args['container_id'] ),
		esc_attr( $args['menu_id'] ),
		esc_attr( $args['menu_class'] ),
		wp_kses_post( $pages ), // Core wp_list_pages() markup.
		is_front_page() ? 'current-menu-item' : '',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'kratos' )
	);
}
