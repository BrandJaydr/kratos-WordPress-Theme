<?php
/**
 * Share box toggled by the "Share" button. Plain links: no JavaScript or
 * third-party scripts are loaded until a visitor clicks one.
 */
$kratos_share_url     = get_permalink();
$kratos_share_title   = '【' . wp_strip_all_tags( get_the_title() ) . '】';
$kratos_share_excerpt = wp_strip_all_tags( get_the_excerpt() );
$kratos_share_image   = share_post_image();

$kratos_share = array(
	'qq'       => array(
		'icon'  => 'fa-qq',
		'class' => 'twitter',
		'label' => 'QQ',
		'url'   => add_query_arg(
			array(
				'url'     => rawurlencode( $kratos_share_url ),
				'title'   => rawurlencode( $kratos_share_title ),
				'pics'    => rawurlencode( $kratos_share_image ),
				'summary' => rawurlencode( $kratos_share_excerpt ),
			),
			'https://connect.qq.com/widget/shareqq/index.html'
		),
	),
	'qzone'    => array(
		'icon'  => 'fa-star',
		'class' => 'weixin',
		'label' => 'Qzone',
		'url'   => add_query_arg(
			array(
				'url'     => rawurlencode( $kratos_share_url ),
				'title'   => rawurlencode( $kratos_share_title ),
				'pics'    => rawurlencode( $kratos_share_image ),
				'summary' => rawurlencode( $kratos_share_excerpt ),
			),
			'https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey'
		),
	),
	'weibo'    => array(
		'icon'  => 'fa-weibo',
		'class' => 'weibo',
		'label' => 'Weibo',
		'url'   => add_query_arg(
			array(
				'url'   => rawurlencode( $kratos_share_url ),
				'title' => rawurlencode( $kratos_share_title . $kratos_share_excerpt ),
				'pic'   => rawurlencode( $kratos_share_image ),
			),
			'https://service.weibo.com/share/share.php'
		),
	),
	'facebook' => array(
		'icon'  => 'fa-facebook',
		'class' => 'facebook style-plain',
		'label' => 'Facebook',
		'url'   => add_query_arg( 'u', rawurlencode( $kratos_share_url ), 'https://www.facebook.com/sharer/sharer.php' ),
	),
	'twitter'  => array(
		'icon'  => 'fa-twitter',
		'class' => 'twitter style-plain',
		'label' => 'X (Twitter)',
		'url'   => add_query_arg(
			array(
				'text' => rawurlencode( $kratos_share_title . $kratos_share_excerpt ),
				'url'  => rawurlencode( $kratos_share_url ),
			),
			'https://twitter.com/intent/tweet'
		),
	),
);

/**
 * Filters the share targets shown under posts and pages.
 *
 * @param array $kratos_share Targets keyed by slug: icon, class, label, url.
 */
$kratos_share = apply_filters( 'kratos_share_targets', $kratos_share );
?>
<div class="share-wrap" style="display:none;">
	<div class="share-group">
		<?php foreach ( $kratos_share as $target ) : ?>
			<a href="<?php echo esc_url( $target['url'] ); ?>" class="share-plain <?php echo esc_attr( $target['class'] ); ?>" target="_blank" rel="nofollow noopener" aria-label="<?php echo esc_attr( $target['label'] ); ?>">
				<div class="icon-wrap"><i class="fa <?php echo esc_attr( $target['icon'] ); ?>" aria-hidden="true"></i></div>
			</a>
		<?php endforeach; ?>
	</div>
</div>
