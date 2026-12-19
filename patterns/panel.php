<?php
/**
 * Title: Titled panel
 * Slug: kratos/panel
 * Categories: kratos, text
 * Keywords: panel, box, infobox
 * Description: A bordered panel with a title bar. Change the colour under Styles.
 *
 * @package Kratos
 */

?>
<!-- wp:group {"className":"is-style-kratos-panel-info","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-kratos-panel-info"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Panel title', 'kratos' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Panel content. Add any blocks here.', 'kratos' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
