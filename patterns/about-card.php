<?php
/**
 * Title: About me card
 * Slug: kratos/about-card
 * Categories: kratos, about
 * Keywords: about, profile, bio, author
 * Description: Avatar, short bio and social links in a card.
 *
 * @package Kratos
 */

?>
<!-- wp:group {"className":"is-style-kratos-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-kratos-card"><!-- wp:media-text {"mediaType":"image","mediaWidth":30,"verticalAlignment":"center","imageFill":false} -->
<div class="wp-block-media-text is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:30% auto"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_template_directory_uri() . '/static/images/avatar.png' ); ?>" alt="<?php esc_attr_e( 'Avatar', 'kratos' ); ?>"/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Hi, I am …', 'kratos' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A sentence or two about who you are and what you write about.', 'kratos' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-logos-only"} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"url":"#","service":"github"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"mail"} /--></ul>
<!-- /wp:social-links --></div></div>
<!-- /wp:media-text --></div>
<!-- /wp:group -->
