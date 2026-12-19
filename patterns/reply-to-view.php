<?php
/**
 * Title: Reply to view
 * Slug: kratos/reply-to-view
 * Categories: kratos, text
 * Keywords: hide, hidden, comment, members
 * Description: Content that appears only after the reader comments.
 *
 * @package Kratos
 */

?>
<!-- wp:kratos/reply-gate -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Thanks for commenting! Here is the hidden content.', 'kratos' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:kratos/reply-gate -->
