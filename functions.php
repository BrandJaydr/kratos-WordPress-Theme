<?php
/**
 * Kratos theme bootstrap.
 *
 * @package Kratos
 */

define( 'KRATOS_VERSION', '3.0.0-dev.4' );

$kratos_includes = array(
	'inc/helpers.php',
	'inc/modules.php', // Before core.php: option defaults include the module settings.
	'inc/core.php',
	'inc/assets.php',
	'inc/shortcode.php',
	'inc/blocks.php',
	'inc/imgcfg.php',
	'inc/post.php',
	'inc/widgets.php',
	'inc/smtp.php',
	'inc/logincfg.php',
	'inc/avatars.php',
	'inc/myfunction.php',
	'inc/friend-links.php',
	'inc/theme-tools.php',
);

foreach ( $kratos_includes as $kratos_file ) {
	require_once get_template_directory() . '/' . $kratos_file;
}
unset( $kratos_includes, $kratos_file );

// Optional features (Theme Settings > Modules).
kratos_load_modules();
