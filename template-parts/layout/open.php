<?php
/**
 * Opens the content area. Closed by template-parts/layout/close.php.
 *
 * Bibo layout: profile banner, then a full-width column (or, on the home
 * view, the profile aside plus a right-hand column).
 * Standard layout: Bootstrap container with an optional widget sidebar.
 */
$context = $args['context'] ?? 'home';

if ( kratos_is_bibo() ) :
	$bg = kratos_option( 'bibo_background' );
	?>
	<div id="wrapper" class="theme kratos-bibo"<?php if ( $bg ) : ?> style="background-image:url(<?php echo esc_url( $bg ); ?>)"<?php endif; ?>>
		<?php get_template_part( 'template-parts/bibo/profile', null, array( 'new_tab' => 'page' !== $context ) ); ?>
		<div id="kratos-blog-post">
			<div id="container" class="container">
				<section id="contents" class="width">
				<?php if ( 'home' === $context ) : ?>
					<?php get_template_part( 'template-parts/bibo/aside' ); ?>
					<div id="loop" class="right">
						<main id="main" class="width-half index" role="main">
				<?php else : ?>
					<div id="loop" class="right kratos-bibo-full">
						<main id="main" class="width-half index" role="main">
				<?php endif; ?>
	<?php
	return;
endif;

$layout = kratos_layout( $context );
?>
<div id="kratos-blog-post"<?php if ( 'color' === kratos_option( 'background_mode' ) && kratos_option( 'background_index_color' ) ) : ?> style="background:<?php echo esc_attr( sanitize_hex_color( kratos_option( 'background_index_color' ) ) ?: '' ); ?>"<?php endif; ?>>
	<div id="container" class="container">
		<div class="row">
			<?php
			if ( 'left_side' === $layout ) {
				get_template_part( 'template-parts/layout/sidebar' );
			}
			?>
			<main id="main" class="<?php echo 'center' === $layout ? 'col-md-12' : 'col-md-8'; ?>" role="main">
