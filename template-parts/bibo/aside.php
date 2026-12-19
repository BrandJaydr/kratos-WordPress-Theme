<?php
/**
 * Left-hand profile sidebar of the Bibo home page.
 */
$bili  = kratos_bilibili_profile();
$space = 'https://space.bilibili.com/' . absint( kratos_option( 'bilibili_uid' ) );
?>
<aside id="aside" class="left">
	<div class="inner wow bounceInLeft">
		<ul class="sns web-info">
			<li class="frinum"><a href="<?php echo esc_url( $space . '/fans/follow' ); ?>"><?php echo esc_html( number_format_i18n( $bili->attation ) ); ?> <span><?php esc_html_e( 'Following', 'kratos' ); ?></span></a></li>
			<li class="vitnum"><a href="<?php echo esc_url( $space . '/fans/fans' ); ?>"><?php echo esc_html( number_format_i18n( $bili->fans ) ); ?> <span><?php esc_html_e( 'Fans', 'kratos' ); ?></span></a></li>
			<li class="ptnum"><?php echo esc_html( number_format_i18n( $bili->play ) ); ?> <span><?php esc_html_e( 'Plays', 'kratos' ); ?></span></li>
		</ul>
		<div class="sns master-info">
			<?php if ( kratos_option( 'bibo_auth' ) ) : ?>
			<div class="person-info">
				<div class="item">
					<div class="row user-auth"><span title="<?php echo esc_attr( kratos_option( 'bibo_auth' ) ); ?>" class="auth-description"><a href="<?php echo esc_url( $space ); ?>" title="<?php esc_attr_e( 'Personal Authentication', 'kratos' ); ?>" target="_blank" rel="noopener" class="auth-icon personal-auth"></a>
						<?php esc_html_e( 'Bilibili Authentication', 'kratos' ); ?><br><?php echo esc_html( kratos_option( 'bibo_auth' ) ); ?>
					</span></div>
				</div>
			</div>
			<?php endif; ?>
			<ul class="m_info-items">
				<?php if ( kratos_option( 'bibo_palce' ) ) : ?>
					<li class="item"><i class="icon louie-location"></i> <span class="tips-right" aria-label="<?php echo esc_attr( kratos_option( 'bibo_palce' ) ); ?>"><?php echo esc_html( kratos_option( 'bibo_palce' ) ); ?></span></li>
				<?php endif; ?>
				<?php if ( $bili->birthday ) : ?>
					<li class="item"><i class="icon louie-time-o"></i> <span class="tips-right"><?php echo esc_html( sprintf( __( 'Birthday: %s', 'kratos' ), $bili->birthday ) ); ?></span></li>
				<?php endif; ?>
				<?php if ( kratos_option( 'bibo_descript' ) ) : ?>
					<li class="item"><i class="icon louie-smiling"></i> <span class="tips-right" aria-label="<?php echo esc_attr( kratos_option( 'bibo_descript' ) ); ?>"><?php echo esc_html( sprintf( __( 'Intro: %s', 'kratos' ), kratos_option( 'bibo_descript' ) ) ); ?></span></li>
				<?php endif; ?>
				<?php if ( kratos_option( 'bibo_push' ) ) : ?>
					<li class="item last"><i class="icon louie-link-o"></i> <a class="tips-right" href="<?php echo esc_url( kratos_option( 'bibo_pushlink' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( kratos_option( 'bibo_push' ) ); ?></a></li>
				<?php endif; ?>
			</ul>
			<?php if ( kratos_option( 'bibo_more' ) ) : ?>
				<div class="sns readmore"><a href="<?php echo esc_url( kratos_option( 'bibo_more' ) ); ?>"><?php esc_html_e( 'View More', 'kratos' ); ?>&nbsp;&gt;</a></div>
			<?php endif; ?>
		</div>

		<?php if ( kratos_option( 'bibo_post' ) ) : ?>
		<div class="alteration">
			<div class="widget">
				<h3 class="widget-title"><i class="icon louie-notice"></i><?php esc_html_e( 'Announcement', 'kratos' ); ?></h3>
				<div class="textwidget"><div class="info"><?php echo wp_kses_post( kratos_option( 'bibo_post' ) ); ?></div></div>
			</div>
		</div>
		<?php endif; ?>

		<?php
		$bookmarks = kratos_option( 'bibo_friend' ) ? get_bookmarks( array( 'orderby' => 'rand', 'limit' => 10 ) ) : array();
		if ( $bookmarks ) :
			?>
		<div class="widget">
			<h3 class="widget-title"><i class="icon louie-smile"></i><?php esc_html_e( 'Friend Links', 'kratos' ); ?></h3>
			<ul class="items links-bar">
				<?php foreach ( $bookmarks as $bookmark ) : ?>
					<li class="item"><a href="<?php echo esc_url( $bookmark->link_url ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $bookmark->link_description ); ?>"><?php echo esc_html( $bookmark->link_name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php endif; ?>

		<?php if ( kratos_option( 'bibo_hot' ) ) : ?>
		<div class="widget">
			<h3 class="widget-title"><i class="icon louie-trend"></i><?php esc_html_e( 'Hot Articles', 'kratos' ); ?></h3>
			<ul class="items hot-views"><li class="item"><?php most_hot_posts( 180, 10 ); ?></li></ul>
		</div>
		<?php endif; ?>
	</div>
</aside>
