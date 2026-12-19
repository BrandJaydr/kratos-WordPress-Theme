<?php
/**
 * Title: Notices (success, info, warning)
 * Slug: kratos/notices
 * Categories: kratos, text
 * Keywords: alert, notice, success, info, danger
 * Description: Coloured notice bars. Use one and delete the others.
 *
 * @package Kratos
 */

?>
<!-- wp:group {"className":"is-style-kratos-notice-success","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-kratos-notice-success"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Done! This is a success notice.', 'kratos' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-kratos-notice-info","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-kratos-notice-info"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Good to know: this is an info notice.', 'kratos' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-kratos-notice-danger","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-kratos-notice-danger"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Careful: this is a warning notice.', 'kratos' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
