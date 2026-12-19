<?php
/**
 * Social profile icons in the footer.
 */
$kratos_social = array(
	'social_weibo'    => array( 'fa-weibo', 'Weibo' ),
	'social_tweibo'   => array( 'fa-tencent-weibo', 'Tencent Weibo' ),
	'social_mail'     => array( 'fa-envelope', 'Email' ),
	'social_twitter'  => array( 'fa-twitter', 'Twitter' ),
	'social_facebook' => array( 'fa-facebook-official', 'Facebook' ),
	'social_linkedin' => array( 'fa-linkedin-square', 'LinkedIn' ),
	'social_github'   => array( 'fa-github', 'GitHub' ),
);
?>
<p class="kratos-social-icons">
	<?php
	foreach ( $kratos_social as $option => $icon ) {
		$url = kratos_option( $option );
		if ( ! $url ) {
			continue;
		}
		$url = ( 'social_mail' === $option && is_email( $url ) ) ? 'mailto:' . $url : $url;
		printf(
			'<a%s target="_blank" rel="nofollow noopener" href="%s" aria-label="%s"><i class="fa %s" aria-hidden="true"></i></a>',
			'social_github' === $option ? ' class="github-tip"' : '',
			esc_url( $url, array( 'http', 'https', 'mailto' ) ),
			esc_attr( $icon[1] ),
			esc_attr( $icon[0] )
		);
	}
	if ( kratos_option( 'show_rss' ) ) {
		printf( '<a class="rss-tip" target="_blank" rel="nofollow noopener" href="%s" aria-label="RSS"><i class="fa fa-rss" aria-hidden="true"></i></a>', esc_url( get_feed_link() ) );
	}
	if ( kratos_option( 'social_bilibili' ) ) {
		printf(
			'<a target="_blank" rel="nofollow noopener" href="%s"><img class="kratos-bilibili-icon" alt="bilibili" src="%s"></a>',
			esc_url( 'https://space.bilibili.com/' . absint( kratos_option( 'social_bilibili' ) ) ),
			esc_url( get_template_directory_uri() . '/static/images/ua/bilibili.png' )
		);
	}
	?>
</p>
