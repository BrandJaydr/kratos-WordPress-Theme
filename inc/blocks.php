<?php
/**
 * Block editor support: custom blocks, block styles, patterns, embeds and
 * editable block template parts.
 *
 * The theme stays a classic (PHP template) theme. This file adds the block
 * features that let authors build content without shortcodes. The old
 * shortcodes in inc/shortcode.php still work for existing posts.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current reader may see "reply to view" content.
 *
 * Shared by the kratos/reply-gate block and the [hide] shortcode.
 *
 * @param bool $this_post_only Require a comment on the current post (true) or on any post (false).
 * @param int  $post_id        Post to check when $this_post_only is true. Defaults to the current post.
 * @return bool
 */
function kratos_reader_has_commented( $this_post_only = true, $post_id = 0 ) {
	$user = wp_get_current_user();
	if ( ! $user->exists() ) {
		return false;
	}
	if ( user_can( $user, 'edit_post', $post_id ? $post_id : get_the_ID() ) ) {
		return true;
	}
	$query = array(
		'author_email' => $user->user_email,
		'status'       => 'approve',
		'count'        => true,
	);
	if ( $this_post_only ) {
		$query['post_id'] = $post_id ? $post_id : get_the_ID();
	}
	return (int) get_comments( $query ) > 0;
}

/**
 * Register the theme's blocks from blocks/<name>/block.json.
 */
function kratos_register_blocks() {
	foreach ( glob( get_template_directory() . '/blocks/*/block.json' ) as $file ) {
		register_block_type( dirname( $file ) );
	}
}
add_action( 'init', 'kratos_register_blocks' );

/**
 * Block styles for core blocks. These replace the visual shortcodes:
 * [success]/[info]/[danger], [successbox]/[infobox]/[dangerbox], [title],
 * [ypbtn] and [collapse].
 */
function kratos_register_block_styles() {
	$styles = array(
		'core/group'   => array(
			'kratos-notice-success' => __( 'Notice: success', 'kratos' ),
			'kratos-notice-info'    => __( 'Notice: info', 'kratos' ),
			'kratos-notice-danger'  => __( 'Notice: warning', 'kratos' ),
			'kratos-panel-success'  => __( 'Panel: success', 'kratos' ),
			'kratos-panel-info'     => __( 'Panel: info', 'kratos' ),
			'kratos-panel-danger'   => __( 'Panel: warning', 'kratos' ),
			'kratos-card'           => __( 'Card', 'kratos' ),
		),
		'core/heading' => array(
			'kratos-title' => __( 'Section title', 'kratos' ),
		),
		'core/button'  => array(
			'kratos-download' => __( 'Download', 'kratos' ),
		),
		'core/details' => array(
			'kratos-collapse' => __( 'Collapsible panel', 'kratos' ),
		),
		'core/image'   => array(
			'kratos-rounded-shadow' => __( 'Rounded with shadow', 'kratos' ),
		),
	);
	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'kratos_register_block_styles' );

/**
 * Pattern category. The patterns themselves live in patterns/ and are
 * registered by WordPress automatically.
 */
function kratos_register_pattern_category() {
	register_block_pattern_category( 'kratos', array( 'label' => __( 'Kratos', 'kratos' ) ) );
}
add_action( 'init', 'kratos_register_pattern_category' );

/**
 * Styles for the block styles and theme blocks, on the front end and in the
 * editor canvas.
 */
function kratos_enqueue_block_styles() {
	$ver = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'kratos-blocks', get_template_directory_uri() . '/static/css/kratos-blocks.css', array(), $ver );
}
add_action( 'enqueue_block_assets', 'kratos_enqueue_block_styles' );

/**
 * Editor-only script: code block language picker and embed variations.
 */
function kratos_enqueue_block_editor_assets() {
	$ver = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_script(
		'kratos-editor',
		get_template_directory_uri() . '/static/js/editor.js',
		array( 'wp-blocks', 'wp-dom-ready', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-compose', 'wp-hooks', 'wp-i18n' ),
		$ver,
		true
	);
	wp_localize_script( 'kratos-editor', 'kratosEditor', array( 'languages' => kratos_code_languages() ) );
}
add_action( 'enqueue_block_editor_assets', 'kratos_enqueue_block_editor_assets' );

/**
 * Languages offered for code blocks. All are included in static/js/prism.js.
 *
 * @return array<string,string> Prism language id => label.
 */
function kratos_code_languages() {
	$languages = array(
		'markup'     => 'HTML / XML',
		'css'        => 'CSS',
		'scss'       => 'SCSS',
		'javascript' => 'JavaScript',
		'typescript' => 'TypeScript',
		'jsx'        => 'JSX',
		'json'       => 'JSON',
		'php'        => 'PHP',
		'python'     => 'Python',
		'ruby'       => 'Ruby',
		'go'         => 'Go',
		'rust'       => 'Rust',
		'java'       => 'Java',
		'kotlin'     => 'Kotlin',
		'swift'      => 'Swift',
		'c'          => 'C',
		'cpp'        => 'C++',
		'csharp'     => 'C#',
		'sql'        => 'SQL',
		'bash'       => 'Bash / Shell',
		'powershell' => 'PowerShell',
		'yaml'       => 'YAML',
		'toml'       => 'TOML',
		'ini'        => 'INI',
		'docker'     => 'Dockerfile',
		'nginx'      => 'Nginx',
		'markdown'   => 'Markdown',
		'diff'       => 'Diff',
		'lua'        => 'Lua',
		'r'          => 'R',
	);
	return apply_filters( 'kratos_code_languages', $languages );
}

/**
 * Add Prism classes to core/code blocks that have a language chosen in the
 * editor (attribute kratosLanguage). This replaces the [highlight] shortcode.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function kratos_render_code_block( $html, $block ) {
	$lang = isset( $block['attrs']['kratosLanguage'] ) ? sanitize_html_class( $block['attrs']['kratosLanguage'] ) : '';
	if ( '' === $lang ) {
		return $html;
	}
	$numbers = ! isset( $block['attrs']['kratosLineNumbers'] ) || $block['attrs']['kratosLineNumbers'];
	$tags    = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'pre' ) ) {
		if ( $numbers ) {
			$tags->add_class( 'line-numbers' );
		}
		if ( $tags->next_tag( 'code' ) ) {
			$tags->add_class( 'language-' . $lang );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/code', 'kratos_render_code_block', 10, 2 );

/**
 * Embed handlers so a Bilibili video or NetEase Cloud Music song URL can be
 * pasted into the Embed block (or on its own line in any post). These
 * replace the [bilibili] and [music] shortcodes.
 */
function kratos_register_embed_handlers() {
	wp_embed_register_handler(
		'kratos_bilibili',
		'~^https?://(?:www\.|m\.)?bilibili\.com/video/(BV[0-9A-Za-z]{10}|av\d+)/?(?:\?(\S*))?$~i',
		'kratos_embed_bilibili'
	);
	wp_embed_register_handler(
		'kratos_netease_music',
		'~^https?://(?:y\.)?music\.163\.com/(?:#/|m/)?song\?(?:\S*&)?id=(\d+)~i',
		'kratos_embed_netease_music'
	);
}
add_action( 'init', 'kratos_register_embed_handlers' );

/**
 * Bilibili player iframe.
 *
 * @param array  $matches Regex matches: 1 = video id, 2 = query string.
 * @param array  $attr    Embed attributes.
 * @param string $url     Original URL.
 * @return string
 */
function kratos_embed_bilibili( $matches, $attr, $url ) {
	$query = array();
	if ( ! empty( $matches[2] ) ) {
		wp_parse_str( $matches[2], $query );
	}
	$args = array(
		'page'     => isset( $query['p'] ) ? max( 1, absint( $query['p'] ) ) : 1,
		'autoplay' => 0,
	);
	if ( 0 === stripos( $matches[1], 'av' ) ) {
		$args['aid'] = absint( substr( $matches[1], 2 ) );
	} else {
		$args['bvid'] = $matches[1];
	}
	$src  = add_query_arg( $args, 'https://player.bilibili.com/player.html' );
	$html = sprintf(
		'<div class="kratos-video-embed"><iframe src="%1$s" title="%2$s" loading="lazy" allowfullscreen sandbox="allow-scripts allow-same-origin allow-popups allow-presentation"></iframe></div>',
		esc_url( $src ),
		esc_attr__( 'Bilibili video player', 'kratos' )
	);
	return apply_filters( 'kratos_embed_bilibili', $html, $matches, $attr, $url );
}

/**
 * NetEase Cloud Music player iframe.
 *
 * @param array  $matches Regex matches: 1 = song id.
 * @param array  $attr    Embed attributes.
 * @param string $url     Original URL.
 * @return string
 */
function kratos_embed_netease_music( $matches, $attr, $url ) {
	$src  = add_query_arg(
		array(
			'type'   => 2,
			'id'     => absint( $matches[1] ),
			'auto'   => 0,
			'height' => 66,
		),
		'https://music.163.com/outchain/player'
	);
	$html = sprintf(
		'<iframe class="kratos-music-embed" src="%1$s" title="%2$s" height="86" loading="lazy"></iframe>',
		esc_url( $src ),
		esc_attr__( 'NetEase Cloud Music player', 'kratos' )
	);
	return apply_filters( 'kratos_embed_netease_music', $html, $matches, $attr, $url );
}

/**
 * Print an editable block template part, if it has content.
 *
 * Parts are defined in parts/*.html and edited in Appearance > Editor >
 * Patterns > Template Parts. Empty parts print nothing.
 *
 * @param string $slug Template part slug.
 */
function kratos_block_part( $slug ) {
	if ( ! function_exists( 'block_template_part' ) || ! current_theme_supports( 'block-template-parts' ) ) {
		return;
	}
	ob_start();
	block_template_part( $slug );
	$html = (string) ob_get_clean();
	if ( '' === trim( wp_strip_all_tags( $html ) ) && ! preg_match( '/<(img|iframe|video|audio|svg|form|input|hr)\b/i', $html ) ) {
		return;
	}
	printf( '<div class="kratos-block-part kratos-block-part-%1$s">%2$s</div>', esc_attr( $slug ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered block markup.
}
