<?php
/**
 * Optional feature modules.
 *
 * Each niche feature is a module that can be switched on or off in
 * Theme Settings > Modules. A module that is off loads none of its PHP,
 * CSS or JavaScript. Child themes and plugins can add modules or force one
 * on or off with the `kratos_modules` and `kratos_module_active` filters.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

/**
 * Module definitions.
 *
 * Keys of each module:
 * - label, description: shown in Theme Settings > Modules.
 * - option:  the setting that switches the module on.
 * - default: '1' or '0' for a fresh install.
 * - files:   theme files loaded when the module is on.
 * - plugin:  if this plugin is active, the bundled copy is not loaded.
 *
 * @return array<string,array>
 */
function kratos_modules() {
	$modules = array(
		'bilibili'      => array(
			'label'       => __( 'Bilibili and Bibo', 'kratos' ),
			'description' => __( 'Bilibili integration: the Bibo layout and dynamics wall, the anime tracker page template and the Bilibili profile in the Bibo sidebar. Configure it on the Bilibili Dynamics Interface Settings tab.', 'kratos' ),
			'option'      => 'module_bilibili',
			'default'     => kratos_bilibili_in_use() ? '1' : '0',
			'files'       => array( 'pages/bilibililive/BilibiliLive.php' ),
		),
		'live2d'        => array(
			'label'       => __( 'Live2D mascot', 'kratos' ),
			'description' => __( 'An animated Live2D character in the corner of the page. Needs a Live2D model API (set the URL below). Hidden on mobile.', 'kratos' ),
			'option'      => 'openlive2d',
			'default'     => '0',
		),
		'qplayer'       => array(
			'label'       => __( 'QPlayer music player', 'kratos' ),
			'description' => __( 'A floating background music player. Settings appear under Settings > QPlayer once it is on.', 'kratos' ),
			'option'      => 'openmusicplug',
			'default'     => '0',
			'files'       => array( 'inc/QPlayer/QPlayer.php' ),
			'plugin'      => 'QPlayer/QPlayer.php',
		),
		'toc'           => array(
			'label'       => __( 'Table of contents', 'kratos' ),
			'description' => __( 'A table of contents on posts that have headings.', 'kratos' ),
			'option'      => 'opencontent',
			'default'     => '1',
		),
		'donate'        => array(
			'label'       => __( 'Donate button', 'kratos' ),
			'description' => __( 'A Donate button under posts that shows your Alipay or WeChat Pay QR code. It only appears once a QR code is set.', 'kratos' ),
			'option'      => 'module_donate',
			'default'     => '1',
		),
		'share'         => array(
			'label'       => __( 'Share buttons', 'kratos' ),
			'description' => __( 'A Share button under posts with links to QQ, Qzone, Weibo, Facebook and X.', 'kratos' ),
			'option'      => 'module_share',
			'default'     => '1',
		),
		'ua_icons'      => array(
			'label'       => __( 'Commenter browser and OS icons', 'kratos' ),
			'description' => __( 'Shows the browser and operating system of each commenter next to their comment.', 'kratos' ),
			'option'      => 'comment_ua',
			'default'     => '0',
			'files'       => array( 'inc/ua.php' ),
		),
		'subscription'  => array(
			'label'       => __( 'Email subscription', 'kratos' ),
			'description' => __( 'Lets registered users subscribe to new posts by email from their profile page.', 'kratos' ),
			'option'      => 'openpassage',
			'default'     => '0',
		),
		'avatar_picker' => array(
			'label'       => __( 'Anime avatar picker', 'kratos' ),
			'description' => __( 'Lets users pick a profile picture from alphacoders.com (a third-party site) in Theme Settings.', 'kratos' ),
			'option'      => 'module_avatar_picker',
			'default'     => '0',
			'files'       => array( 'inc/avatar-picker.php' ),
		),
		'tinymce'       => array(
			'label'       => __( 'Classic Editor toolbar (TinyMCE Advanced)', 'kratos' ),
			'description' => __( 'Extra toolbar buttons for the Classic Editor. Only useful when the Block Editor setting is off.', 'kratos' ),
			'option'      => 'open_tinymce',
			'default'     => '0',
			'files'       => array( 'inc/tinymce-advanced/tinymce-advanced.php' ),
			'plugin'      => 'tinymce-advanced/tinymce-advanced.php',
		),
		'enlighter'     => array(
			'label'       => __( 'Enlighter code highlighter', 'kratos' ),
			'description' => __( 'The Enlighter plugin for inserting and highlighting code. The theme already highlights Code blocks, so most sites do not need this.', 'kratos' ),
			'option'      => 'open_enlighter',
			'default'     => '0',
			'files'       => array( 'inc/enlighter/Enlighter.php' ),
			'plugin'      => 'enlighter/Enlighter.php',
		),
	);
	return (array) apply_filters( 'kratos_modules', $modules );
}

/**
 * Whether a module is switched on.
 *
 * @param string $id Module ID from kratos_modules().
 * @return bool
 */
function kratos_module_active( $id ) {
	$modules = kratos_modules();
	$active  = false;
	if ( isset( $modules[ $id ] ) ) {
		$active = (bool) kratos_option( $modules[ $id ]['option'] );
	}
	return (bool) apply_filters( 'kratos_module_active', $active, $id );
}

/**
 * Whether this site already uses the Bilibili features, so updating the theme
 * keeps them on for existing sites while a fresh install starts with them off.
 *
 * @return bool
 */
function kratos_bilibili_in_use() {
	static $in_use = null;
	if ( null !== $in_use ) {
		return $in_use;
	}
	$saved = get_option( 'kratos' );
	if ( is_array( $saved ) && ! empty( $saved['bibo_open'] ) ) {
		$in_use = true;
		return $in_use;
	}
	global $wpdb;
	$in_use = (bool) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT 1 FROM {$wpdb->postmeta} WHERE meta_key = '_wp_page_template' AND meta_value IN ('pages/page-bibo.php','pages/page-bilibili.php') LIMIT 1"
	);
	return $in_use;
}

/**
 * Load the files of every active module.
 */
function kratos_load_modules() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	foreach ( kratos_modules() as $id => $module ) {
		if ( empty( $module['files'] ) || ! kratos_module_active( $id ) ) {
			continue;
		}
		if ( ! empty( $module['plugin'] ) && is_plugin_active( $module['plugin'] ) ) {
			continue;
		}
		foreach ( (array) $module['files'] as $file ) {
			require_once get_template_directory() . '/' . $file;
		}
	}
}

/**
 * Settings fields for the Modules tab in Theme Settings.
 *
 * @return array[] Options Framework field definitions.
 */
function kratos_module_settings_fields() {
	$fields = array(
		array(
			'name' => __( 'Modules', 'kratos' ),
			'type' => 'heading',
		),
		array(
			'name' => __( 'Optional features', 'kratos' ),
			'desc' => __( 'Switch off what you do not use. A module that is off loads no code, styles or scripts.', 'kratos' ),
			'type' => 'info',
		),
	);
	foreach ( kratos_modules() as $module ) {
		$fields[] = array(
			'name' => $module['label'],
			'desc' => $module['description'],
			'id'   => $module['option'],
			'std'  => $module['default'],
			'type' => 'checkbox',
		);
		if ( 'openlive2d' === $module['option'] ) {
			$fields[] = array(
				'name' => __( 'Live2D model API URL', 'kratos' ),
				'desc' => __( 'Address of your Live2D model API. Leave empty to use /live2d-api/ on this site.', 'kratos' ),
				'id'   => 'live2d_api',
				'std'  => '',
				'type' => 'text',
			);
		}
		if ( 'openmusicplug' === $module['option'] ) {
			$fields[] = array(
				'name' => __( 'Expand the music player by default', 'kratos' ),
				'desc' => __( 'Show QPlayer open when a page loads.', 'kratos' ),
				'id'   => 'open_music',
				'std'  => '0',
				'type' => 'checkbox',
			);
		}
	}
	return $fields;
}

/**
 * Page templates that belong to a module.
 *
 * @return array<string,string> Template file => module ID.
 */
function kratos_module_page_templates() {
	return array(
		'pages/page-bibo.php'     => 'bilibili',
		'pages/page-bilibili.php' => 'bilibili',
	);
}

/**
 * Hide page templates of modules that are off from the template picker.
 *
 * @param array $templates Template file => name.
 * @return array
 */
function kratos_filter_module_page_templates( $templates ) {
	foreach ( kratos_module_page_templates() as $file => $module ) {
		if ( ! kratos_module_active( $module ) ) {
			unset( $templates[ $file ] );
		}
	}
	return $templates;
}
add_filter( 'theme_page_templates', 'kratos_filter_module_page_templates' );

/**
 * A page still assigned to a module template while the module is off falls
 * back to the default page template instead of breaking.
 *
 * @param string $template Template path.
 * @return string
 */
function kratos_module_template_fallback( $template ) {
	if ( ! is_page() ) {
		return $template;
	}
	$slug    = get_page_template_slug();
	$owners  = kratos_module_page_templates();
	if ( isset( $owners[ $slug ] ) && ! kratos_module_active( $owners[ $slug ] ) ) {
		$fallback = locate_template( 'page.php' );
		return $fallback ? $fallback : $template;
	}
	return $template;
}
add_filter( 'template_include', 'kratos_module_template_fallback', 20 );
