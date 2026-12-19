<?php
/**
 * Mobile side-panel profile and the top navigation bar.
 */
$kratos_color_header = 'pic' !== kratos_option( 'head_mode' );
?>
<div id="sider-bar">
	<div class="clearfix text-center hide show" id="aside-user">
		<div class="dropdown wrapper">
			<div>
				<a href="<?php echo esc_url( kratos_option( 'person_link' ) ? kratos_option( 'person_link' ) : home_url( '/' ) ); ?>">
					<span class="thumb-lg w-auto-folded avatar m-t-sm">
						<?php if ( kratos_option( 'phone_sideer_image' ) ) : ?>
						<img src="<?php echo esc_url( kratos_option( 'phone_sideer_image' ) ); ?>" class="img-full" alt="">
						<?php endif; ?>
					</span>
				</a>
			</div>
			<span class="clear">
				<span class="block m-t-sm"><strong class="font-bold text-lt"><?php echo esc_html( kratos_option( 'person_nickname' ) ); ?></strong></span><br>
				<span class="text-muted text-xs block"><?php echo esc_html( kratos_option( 'person_sign' ) ); ?></span>
			</span>
		</div>
		<div class="line dk hidden-folded"></div>
	</div>
</div>
<div id="kratos-header">
	<?php if ( $kratos_color_header || 'side' === kratos_option( 'mobi_mode' ) ) : ?>
		<div class="nav-toggle"><a class="kratos-nav-toggle js-kratos-nav-toggle" href="#" role="button" aria-label="<?php esc_attr_e( 'Menu', 'kratos' ); ?>"><i></i></a></div>
	<?php endif; ?>
	<header id="kratos-header-section"<?php echo $kratos_color_header ? ' class="color-banner"' : ''; ?>>
		<div class="container">
			<div class="nav-header">
				<?php if ( $kratos_color_header ) : ?>
					<div class="color-logo">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php
						if ( has_custom_logo() ) {
							echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
						} elseif ( kratos_option( 'banner_logo' ) ) {
							echo '<img src="' . esc_url( kratos_option( 'banner_logo' ) ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
						} else {
							bloginfo( 'name' );
						}
						?>
						</a>
					</div>
				<?php endif; ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'header_menu',
						'container'      => 'nav',
						'container_id'   => 'kratos-menu-wrap',
						'menu_class'     => 'sf-menu',
						'menu_id'        => 'kratos-primary-menu',
						'fallback_cb'    => 'kratos_menu_fallback',
					)
				);
				?>
			</div>
		</div>
	</header>
</div>
