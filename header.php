<?php
/**
 * Document head and site header, shared by the standard and Bibo layouts.
 *
 * Styles and scripts are enqueued in inc/assets.php; nothing is printed
 * here directly.
 */
$kratos_og_title = is_singular() ? single_post_title( '', false ) : wp_get_document_title();
$kratos_og_url   = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="Cache-Control" content="no-transform">
	<meta http-equiv="Cache-Control" content="no-siteapp">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<meta name="format-detection" content="telephone=no,email=no">
	<?php if ( apply_filters( 'kratos_print_meta_tags', true ) ) : ?>
	<meta name="keywords" content="<?php kratos_keywords(); ?>">
	<meta name="description" content="<?php kratos_description(); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $kratos_og_title ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<meta property="og:type" content="<?php echo is_singular( 'post' ) ? 'article' : 'website'; ?>">
	<meta property="og:description" content="<?php kratos_description(); ?>">
	<meta property="og:url" content="<?php echo esc_url( $kratos_og_url ); ?>">
	<meta name="twitter:title" content="<?php echo esc_attr( $kratos_og_title ); ?>">
	<meta name="twitter:description" content="<?php kratos_description(); ?>">
	<meta name="twitter:card" content="summary">
	<?php endif; ?>
	<meta name="referrer" content="same-origin">
	<?php if ( ! has_site_icon() && kratos_option( 'site_ico' ) ) : ?>
	<link rel="icon" href="<?php echo esc_url( kratos_option( 'site_ico' ) ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'kratos' ); ?></a>
<?php if ( ! kratos_is_bibo() ) : ?>
<div class="theme-bg"></div>
<?php endif; ?>
<div id="kratos-wrapper">
	<div id="kratos-page">
		<?php
		get_template_part( 'template-parts/header/site-header' );
		if ( ! kratos_is_bibo() ) {
			get_template_part( 'template-parts/header/hero' );
		}
