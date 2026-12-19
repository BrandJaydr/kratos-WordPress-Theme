<?php
/**
 * Bilibili profile banner shown at the top of every page in the Bibo layout.
 */
$bili     = kratos_bilibili_profile();
$uid      = absint( kratos_option( 'bilibili_uid' ) );
$space    = 'https://space.bilibili.com/' . $uid;
$new_tab  = ! empty( $args['new_tab'] ) ? ' target="_blank" rel="noopener"' : '';
?>
<header id="header" class="site-header">
	<section class="banner bg"<?php if ( $bili->spacepicture ) : ?> style="background-image:url(<?php echo esc_url( $bili->spacepicture ); ?>)"<?php endif; ?>>
		<div class="big-title">
			<h1 class="big-title-h1"><?php echo esc_html( $bili->usrname ); ?>
				<span id="h-gender" class="icon gender male"></span>
				<a href="https://www.bilibili.com/html/help.html#k" target="_blank" rel="noopener" lvl="<?php echo esc_attr( $bili->level ); ?>" class="h-level m-level"></a>
				<?php if ( $bili->isvip ) : ?>
					<a href="https://account.bilibili.com/account/big" target="_blank" rel="noopener" class="h-vipType"><?php esc_html_e( 'Annual VIP', 'kratos' ); ?></a>
				<?php endif; ?>
			</h1>
			<h3 class="big-title-h3 tips-top" aria-label="<?php echo esc_attr( $bili->sign ); ?>" id="yiyan"><?php echo esc_html( $bili->sign ); ?><br></h3>
		</div>
		<div class="contactme">
			<a href="<?php echo esc_url( $space ); ?>"<?php echo $new_tab; ?>><div class="weixin"><?php esc_html_e( 'Follow', 'kratos' ); ?></div></a>
			<a class="qq" href="<?php echo esc_url( 'https://message.bilibili.com/#whisper/mid' . $uid ); ?>"<?php echo $new_tab; ?>><?php esc_html_e( 'Message', 'kratos' ); ?></a>
		</div>
	</section>
	<div class="touxiang">
		<a href="<?php echo esc_url( $space ); ?>" target="_top"><img src="<?php echo esc_url( $bili->advanter ? $bili->advanter : get_template_directory_uri() . '/static/images/avatar.png' ); ?>" alt="<?php esc_attr_e( 'Avatar', 'kratos' ); ?>"></a>
		<span class="renzheng" style="background-image:url(<?php echo esc_url( get_template_directory_uri() . '/pages/bilibililive/images/icon2.png' ); ?>);"></span>
	</div>
	<div class="banner-item width">
		<a class="active" href="<?php echo esc_url( $space ); ?>"<?php echo $new_tab; ?>><?php esc_html_e( 'Homepage', 'kratos' ); ?></a>
		<a href="<?php echo esc_url( $space . '/album' ); ?>"<?php echo $new_tab; ?>><?php esc_html_e( 'Album', 'kratos' ); ?></a>
	</div>
</header>
