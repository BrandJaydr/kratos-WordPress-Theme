<?php
/**
 * Title: Collapsible sections
 * Slug: kratos/collapse
 * Categories: kratos, text
 * Keywords: accordion, collapse, faq, details
 * Description: Click-to-expand sections, useful for FAQs or long notes.
 *
 * @package Kratos
 */

?>
<!-- wp:details {"className":"is-style-kratos-collapse"} -->
<details class="wp-block-details is-style-kratos-collapse"><summary><?php esc_html_e( 'First question', 'kratos' ); ?></summary><!-- wp:paragraph {"placeholder":"Type / to add a hidden block"} -->
<p><?php esc_html_e( 'The answer shows when the reader opens this section.', 'kratos' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-kratos-collapse"} -->
<details class="wp-block-details is-style-kratos-collapse"><summary><?php esc_html_e( 'Second question', 'kratos' ); ?></summary><!-- wp:paragraph {"placeholder":"Type / to add a hidden block"} -->
<p><?php esc_html_e( 'Another answer.', 'kratos' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
