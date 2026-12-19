<?php
/**
 * Server render for kratos/reply-gate.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

$kratos_this_post = 'site' !== ( $attributes['scope'] ?? 'post' );
$kratos_post_id   = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
$kratos_wrapper   = get_block_wrapper_attributes( array( 'class' => 'kratos-reply-gate' ) );

if ( kratos_reader_has_commented( $kratos_this_post, $kratos_post_id ) ) {
	printf(
		'<div %1$s><div class="kratos-reply-gate__label">%2$s</div>%3$s</div>',
		$kratos_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes().
		esc_html__( 'Hidden content, shown because you have commented:', 'kratos' ),
		$content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks.
	);
	return;
}

$kratos_where = $kratos_this_post ? __( 'this post', 'kratos' ) : __( 'any post on this site', 'kratos' );
if ( is_user_logged_in() ) {
	/* translators: %s: "this post" or "any post on this site". */
	$kratos_message = esc_html( sprintf( __( 'Leave an approved comment on %s to read the hidden content.', 'kratos' ), $kratos_where ) );
} else {
	$kratos_message = sprintf(
		/* translators: 1: login URL, 2: "this post" or "any post on this site". */
		__( '<a href="%1$s" rel="nofollow">Log in</a> and comment on %2$s to read the hidden content.', 'kratos' ),
		esc_url( wp_login_url( get_permalink( $kratos_post_id ) ) ),
		esc_html( $kratos_where )
	);
}
printf(
	'<div %1$s><p class="kratos-reply-gate__notice">%2$s</p></div>',
	$kratos_wrapper, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes().
	wp_kses(
		$kratos_message,
		array(
			'a' => array(
				'href' => true,
				'rel'  => true,
			),
		)
	)
);
