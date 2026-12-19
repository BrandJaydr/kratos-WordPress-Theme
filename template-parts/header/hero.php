<?php
/**
 * Cover image (or a plain spacer) under the navigation bar.
 */
if ( 'pic' === kratos_head_mode() ) :
	?>
	<div class="kratos-start kratos-hero-2">
		<div class="kratos-overlay"></div>
		<div class="kratos-cover kratos-cover_2 text-center">
			<div class="desc desc2 animate-box">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><h2><?php echo esc_html( kratos_option( 'background_image_text1' ) ); ?></h2><br><span><?php echo esc_html( kratos_option( 'background_image_text2' ) ); ?></span></a>
			</div>
		</div>
	</div>
<?php else : ?>
	<div class="kratos-start kratos-hero"></div>
	<?php
endif;
