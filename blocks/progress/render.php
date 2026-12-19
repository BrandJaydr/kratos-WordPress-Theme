<?php
/**
 * Server render for kratos/progress.
 *
 * @var array $attributes Block attributes.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

$kratos_value   = max( 0, min( 100, (float) ( $attributes['value'] ?? 0 ) ) );
$kratos_label   = wp_kses(
	(string) ( $attributes['label'] ?? '' ),
	array(
		'strong' => array(),
		'em'     => array(),
	)
);
$kratos_classes = 'kratos-progress' . ( ! empty( $attributes['animated'] ) ? ' is-animated' : '' );
$kratos_shown   = ! isset( $attributes['showValue'] ) || $attributes['showValue'];
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $kratos_classes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $kratos_label || $kratos_shown ) : ?>
		<div class="kratos-progress__head">
			<span class="kratos-progress__label"><?php echo $kratos_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized with wp_kses above. ?></span>
			<?php if ( $kratos_shown ) : ?>
				<span class="kratos-progress__value"><?php echo esc_html( round( $kratos_value ) . '%' ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="kratos-progress__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $kratos_value ); ?>"<?php echo '' !== $kratos_label ? ' aria-label="' . esc_attr( wp_strip_all_tags( $kratos_label ) ) . '"' : ''; ?>>
		<div class="kratos-progress__bar" style="width:<?php echo esc_attr( $kratos_value ); ?>%"></div>
	</div>
</div>
