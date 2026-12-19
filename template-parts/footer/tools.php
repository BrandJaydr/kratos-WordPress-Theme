<?php
/**
 * Floating tool buttons: back to top, WeChat QR, layout switch, search.
 */
?>
<div class="cd-tool text-center">
	<div class="<?php echo kratos_option( 'cd_weixin' ) ? 'gotop-box2 ' : ''; ?>gotop-box"><div class="gotop-btn" role="button" aria-label="<?php esc_attr_e( 'Back to top', 'kratos' ); ?>"><span class="fa fa-chevron-up"></span></div></div>
	<?php if ( kratos_option( 'cd_weixin' ) && kratos_option( 'weixin_image' ) ) : ?>
		<div id="wechat-img" class="wechat-img"><span class="fa fa-weixin"></span><div id="wechat-pic"><img src="<?php echo esc_url( kratos_option( 'weixin_image' ) ); ?>" alt="WeChat"></div></div>
	<?php endif; ?>
	<?php if ( kratos_option( 'bibo_open' ) && kratos_option( 'bibo_pagelink' ) ) : ?>
		<div class="bilbili-box">
			<a href="<?php echo esc_url( add_query_arg( 'style', kratos_is_bibo() ? 'kratos' : 'bibo', home_url( '/' ) ) ); ?>" title="<?php esc_attr_e( 'Switch Style', 'kratos' ); ?>"><span class="fa fa-exchange"></span></a>
		</div>
	<?php endif; ?>
	<div class="search-box">
		<span class="fa fa-search" role="button" aria-label="<?php esc_attr_e( 'Search', 'kratos' ); ?>"></span>
		<form class="search-form" role="search" method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" name="s" id="search" placeholder="<?php esc_attr_e( 'Search...', 'kratos' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'kratos' ); ?>" style="display:none">
		</form>
	</div>
</div>
