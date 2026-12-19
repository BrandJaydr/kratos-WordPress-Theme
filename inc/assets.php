<?php
/**
 * Front-end styles and scripts.
 *
 * @package Kratos
 *
 * Every stylesheet and script the theme uses is registered here, so
 * templates print no <link> or <script> tags of their own, caching and
 * optimisation plugins see everything, and child themes can dequeue any
 * handle.
 */

/**
 * Whether the Live2D mascot is shown on this request.
 *
 * @return bool
 */
function kratos_live2d_enabled() {
	return (bool) apply_filters( 'kratos_live2d_enabled', kratos_module_active( 'live2d' ) && ! wp_is_mobile() );
}

/**
 * Parse an "r,g,b,a" option into a CSS rgba() value, or '' if invalid.
 *
 * @param string $value Option value.
 * @return string
 */
function kratos_css_rgba( $value ) {
	$value = preg_replace( '/\s+/', '', (string) $value );
	if ( preg_match( '/^\d{1,3},\d{1,3},\d{1,3}(,(0|1|0?\.\d+))?$/', $value ) ) {
		return 'rgba(' . $value . ')';
	}
	return '';
}

/**
 * Escape a URL for use inside CSS url().
 *
 * @param string $url URL.
 * @return string
 */
function kratos_css_url( $url ) {
	$url = esc_url_raw( (string) $url );
	return $url ? 'url("' . str_replace( array( '"', '\\', "\n" ), '', $url ) . '")' : '';
}

/**
 * CSS built from theme settings, attached to the main stylesheet.
 *
 * @return string
 */
function kratos_dynamic_css() {
	$css = array();

	// The mobile drawer starts below the 190px profile panel (#aside-user), which would otherwise cover its first items.
	$css[] = kratos_is_bibo() ? '#offcanvas-menu{background:#3a3f51;top:190px;width:198px}' : '#offcanvas-menu{background:#3a3f51;top:190px}';

	$banner = kratos_css_rgba( kratos_option( 'banner_color' ) );
	if ( $banner ) {
		$css[] = '#kratos-header-section.color-banner{background:' . $banner . '}';
	}
	$footer = kratos_css_rgba( kratos_option( 'footer_color' ) );
	if ( $footer ) {
		$css[] = '#footer{background:' . $footer . '}';
	}

	if ( ! kratos_is_bibo() && 'pic' === kratos_head_mode() ) {
		$css[] = '.affix{top:61px}';
		if ( $bg = kratos_css_url( kratos_option( 'background_image' ) ) ) {
			$css[] = '.kratos-cover.kratos-cover_2{background-image:' . $bg . '}';
		}
		if ( $bg = kratos_css_url( kratos_option( 'background_image_mobi' ) ) ) {
			$css[] = '@media(max-width:768px){.kratos-cover.kratos-cover_2{background-image:' . $bg . '}}';
		}
		if ( 'side' === kratos_option( 'mobi_mode' ) ) {
			$css[] = '@media(max-width:768px){#kratos-header-section{display:none}nav#offcanvas-menu{top:0;padding-top:190px}.kratos-cover .desc.desc2{margin-top:-55px}}';
		}
	}

	if ( 'image' === kratos_option( 'background_mode' ) && ( $bg = kratos_css_url( kratos_option( 'background_index_image' ) ) ) ) {
		$css[] = '@media(min-width:768px){.pagination>li>a{background-color:rgba(255,255,255,.9)}.comment-list .children li{background-color:rgba(255,253,232,.7)!important}.theme-bg{background-image:' . $bg . ';background-size:cover;background-attachment:fixed}}';
	}
	if ( kratos_option( 'openphoneimg' ) && ( $bg = kratos_css_url( kratos_option( 'phone_img' ) ) ) ) {
		$css[] = '@media(max-width:768px){.theme-bg{background-image:' . $bg . ';background-position:center center;top:0}}';
	}

	$body = '';
	foreach ( array(
		'site_font_family' => 'font-family',
		'site_font_size'   => 'font-size',
		'site_line_height' => 'line-height',
	) as $option => $property ) {
		$value = trim( (string) kratos_option( $option ) );
		// Allow font names, quotes, commas and units; never braces or semicolons.
		if ( '' !== $value && preg_match( '/^[\w\s,\'".%-]+$/u', $value ) ) {
			$body .= $property . ':' . $value . ';';
		}
	}
	if ( $body ) {
		$css[] = 'body{' . $body . '}';
	}

	if ( kratos_live2d_enabled() ) {
		$side = explode( ':', (string) kratos_option( 'wifuside' ) . ':' );
		$pos  = in_array( $side[0], array( 'left', 'right' ), true ) ? $side[0] : 'left';
		// On posts the mascot can move to the other side, away from the sidebar.
		if ( is_singular() && kratos_option( 'wifuchange' ) ) {
			$pos = 'left' === $pos ? 'right' : 'left';
		}
		$css[] = '.waifu{' . $pos . ':' . absint( $side[1] ) . 'px}';
	}

	$custom = (string) kratos_option( 'add_css' );
	if ( '' !== $custom ) {
		$css[] = str_ireplace( '</style', '', wp_strip_all_tags( $custom ) );
	}

	return implode( "\n", $css );
}

/**
 * Click-effect words from the "click_content" setting.
 *
 * The setting holds a comma-separated list of quoted strings, e.g.
 * "Tech Geek", "Anime". It used to be pasted into JavaScript verbatim;
 * now it is parsed as data.
 *
 * @return string[]
 */
function kratos_click_words() {
	$raw = trim( (string) kratos_option( 'click_content' ) );
	if ( '' === $raw ) {
		return array();
	}
	$words = json_decode( '[' . $raw . ']', true );
	if ( ! is_array( $words ) ) {
		$words = str_getcsv( $raw, ',', '"', '\\' );
	}
	$words = array_map( static fn( $w ) => trim( wp_strip_all_tags( (string) $w ), " \t\n\r\0\x0B'\"" ), $words );
	return array_values( array_filter( $words, 'strlen' ) );
}

/**
 * Register and enqueue front-end assets.
 */
function kratos_enqueue_assets() {
	$uri = get_template_directory_uri();
	$ver = KRATOS_VERSION;

	// Styles.
	// The Bibo layout was designed without Bootstrap; adding it shifts its grid.
	$base = array( 'fontawe' );
	if ( ! kratos_is_bibo() ) {
		wp_enqueue_style( 'bootstrap', $uri . '/static/css/bootstrap.min.css', array(), '3.3.7' );
		$base[] = 'bootstrap';
	}
	$fa = kratos_option( 'fa_url' ) ? esc_url_raw( kratos_option( 'fa_url' ) ) : $uri . '/static/css/font-awesome.min.css';
	wp_enqueue_style( 'fontawe', $fa, array(), '4.7.0' );
	if ( $fonts = trim( (string) kratos_option( 'google_fonts' ) ) ) {
		wp_enqueue_style( 'kratos-fonts', 'https://fonts.googleapis.com/css?family=' . rawurlencode( $fonts ) . '&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- External font URL, versioned by Google.
	}
	wp_enqueue_style( 'kratos-bilibili', $uri . '/pages/bilibililive/style/style.css', $base, $ver );
	if ( kratos_is_bibo() ) {
		wp_enqueue_style( 'kratos-bibo', $uri . '/pages/bilibililive/style/main.css', array( 'kratos-bilibili' ), $ver );
	}
	wp_enqueue_style( 'kratos', $uri . '/static/css/kratos.min.css', $base, $ver );
	wp_enqueue_style( 'kratos-layout', $uri . '/static/css/kratos-layout.css', array( 'kratos' ), $ver );
	$needs_code = kratos_content_needs( 'code' );
	if ( $needs_code ) {
		wp_enqueue_style( 'prism', $uri . '/static/css/prism.css', array(), $ver );
	}
	if ( kratos_option( 'animal_load' ) ) {
		wp_enqueue_style( 'animate', $uri . '/static/css/animate.min.css', array(), '3.5.2' );
	}
	if ( kratos_live2d_enabled() ) {
		wp_enqueue_style( 'kratos-waifu', $uri . '/inc/live2d/waifu.css', array(), $ver );
	}
	wp_add_inline_style( 'kratos-layout', kratos_dynamic_css() );

	// Scripts. The theme's own scripts are plain JavaScript. jQuery (handle
	// "theme-jq", with a global $ alias) is only loaded by features that still
	// need it: the [wxmusic] player, Live2D, QPlayer and third-party plugins.
	if ( kratos_option( 'jq_url' ) ) {
		wp_register_script( 'theme-jq', esc_url_raw( kratos_option( 'jq_url' ) ), array(), null, array( 'in_footer' => true ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Admin-chosen external CDN URL.
	} else {
		wp_register_script( 'theme-jq', false, array( 'jquery' ), $ver, array( 'in_footer' => true ) );
		wp_add_inline_script( 'jquery-core', 'window.$=window.jQuery;' );
	}
	// Theme scripts touch the DOM as soon as they run, so they load at the end of <body>.
	wp_enqueue_script( 'owo', $uri . '/static/js/owo.js', array(), '1.0.2', array( 'in_footer' => true ) );
	wp_enqueue_script( 'kratos', $uri . '/static/js/kratos.js', array( 'owo' ), $ver, array( 'in_footer' => true ) );
	$extras_deps = array();
	if ( $needs_code ) {
		wp_enqueue_script( 'prism', $uri . '/static/js/prism.js', array(), $ver, array( 'in_footer' => true ) );
		$extras_deps[] = 'prism';
	}
	if ( kratos_content_needs( 'wxmusic' ) ) {
		wp_enqueue_script( 'weixin-audio', $uri . '/static/js/weixinAudio.js', array( 'theme-jq' ), $ver, array( 'in_footer' => true ) );
		$extras_deps[] = 'weixin-audio';
	}
	if ( kratos_option( 'animal_load' ) ) {
		wp_enqueue_script( 'wow', $uri . '/static/js/wow.min.js', array(), '1.1.2', array( 'in_footer' => true ) );
		$extras_deps[] = 'wow';
	}
	if ( kratos_option( 'page_pjax' ) ) {
		wp_enqueue_script( 'pjax', $uri . '/static/js/pjax.js', array( 'kratos' ), $ver, array( 'in_footer' => true ) );
	}
	wp_enqueue_script( 'kratos-extras', $uri . '/static/js/kratos-extras.js', $extras_deps, $ver, array( 'in_footer' => true ) );
	if ( kratos_live2d_enabled() ) {
		wp_enqueue_script( 'kratos-waifu-tips', $uri . '/inc/live2d/waifu-tips.js', array( 'theme-jq' ), $ver, array( 'in_footer' => true ) );
		wp_enqueue_script( 'kratos-live2d', $uri . '/inc/live2d/live2d.js', array( 'kratos-waifu-tips' ), $ver, array( 'in_footer' => true ) );
		$live2d_api = trim( (string) kratos_option( 'live2d_api' ) );
		$live2d_js  = $live2d_api ? 'live2d_settings.modelAPI=' . wp_json_encode( trailingslashit( esc_url_raw( $live2d_api ) ) ) . ';' : '';
		wp_add_inline_script( 'kratos-live2d', $live2d_js . 'initModel(' . wp_json_encode( $uri . '/inc/live2d/waifu-tips.json' ) . ');' );
	}

	$site_sa_h = 0;
	if ( kratos_option( 'site_sa' ) && ! wp_is_mobile() ) {
		$site_sa_h = 'pic' === kratos_option( 'head_mode' ) ? 61 : 103;
	}
	wp_localize_script(
		'kratos',
		'xb',
		array(
			'thome'    => get_stylesheet_directory_uri(),
			'ctime'    => kratos_option( 'createtime' ),
			'alipay'   => kratos_option( 'alipayqr_url' ),
			'wechat'   => kratos_option( 'wechatpayqr_url' ),
			'copy'     => kratos_option( 'copy_notice' ),
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'order'    => get_option( 'comment_order' ),
			'owo'      => $uri,
			'owoapi'   => kratos_owo_api_url(),
			'site_sh'  => $site_sa_h,
			'love'     => wp_create_nonce( 'kratos-love-nonce' ),
		)
	);
	wp_localize_script(
		'kratos-extras',
		'kratosExtras',
		array(
			'titleAway'  => (string) kratos_option( 'title_change' ),
			'titleBack'  => (string) kratos_option( 'title_back' ),
			'clickWords' => kratos_click_words(),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'kratos_enqueue_assets' );

/**
 * Print the site owner's own analytics and custom scripts in the footer.
 *
 * These settings are raw JavaScript by design, so only users who may post
 * unfiltered HTML should be able to change them (see options.php).
 */
function kratos_print_custom_scripts() {
	foreach ( array( 'script_tongji', 'add_script' ) as $option ) {
		$js = trim( (string) kratos_option( $option ) );
		if ( '' === $js ) {
			continue;
		}
		// Accept either bare JS or a pasted <script>…</script> snippet.
		if ( false !== stripos( $js, '<script' ) ) {
			echo $js . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- administrator-supplied markup.
		} else {
			wp_print_inline_script_tag( $js, array( 'id' => 'kratos-' . str_replace( '_', '-', $option ) ) );
		}
	}
}
add_action( 'wp_footer', 'kratos_print_custom_scripts', 100 );

/**
 * Whether the posts on the current page use a feature that needs extra
 * assets, so Prism (365 KB) and the WeChat audio player only load where
 * they are used. With PJAX on, a page that needs assets the current page
 * lacks is loaded in full, so nothing breaks.
 *
 * @param string $feature 'code' or 'wxmusic'.
 * @return bool
 */
function kratos_content_needs( $feature ) {
	static $cache = array();
	if ( isset( $cache[ $feature ] ) ) {
		return $cache[ $feature ];
	}
	global $wp_query;
	$needs = false;
	$posts = ( $wp_query instanceof WP_Query && is_array( $wp_query->posts ) ) ? $wp_query->posts : array();
	foreach ( $posts as $post ) {
		if ( ! $post instanceof WP_Post ) {
			continue;
		}
		$content = (string) $post->post_content;
		if ( 'code' === $feature ) {
			$needs = false !== stripos( $content, '<pre' ) || false !== stripos( $content, '<code' )
				|| has_shortcode( $content, 'highlight' ) || has_shortcode( $content, 'block' );
		} elseif ( 'wxmusic' === $feature ) {
			$needs = has_shortcode( $content, 'wxmusic' );
		}
		if ( $needs ) {
			break;
		}
	}
	$cache[ $feature ] = (bool) apply_filters( 'kratos_content_needs', $needs, $feature );
	return $cache[ $feature ];
}

/**
 * URL of the comment emoji picker data.
 *
 * The image packs (Tieba, Zhihu, bilibili, TV) need the optional smilies
 * download from Theme Tools. Until it is installed the picker uses the
 * text-only emoticon pack, so it does not request hundreds of missing images.
 *
 * @return string
 */
function kratos_owo_api_url() {
	$installed = (bool) glob( get_template_directory() . '/static/images/smilies/*/*.{png,gif}', GLOB_BRACE );
	$file      = $installed ? 'OwO.json' : 'OwO-text.json';
	return (string) apply_filters( 'kratos_owo_api_url', get_template_directory_uri() . '/inc/' . $file, $installed );
}
