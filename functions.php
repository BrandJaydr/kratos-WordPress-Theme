<?php
/**
 * Kratos theme bootstrap.
 *
 * @package Kratos
 */

define( 'KRATOS_VERSION', '3.0.0-dev' );

$kratos_includes = array(
	'inc/helpers.php',
	'inc/core.php',
	'inc/assets.php',
	'pages/bilibililive/BilibiliLive.php',
	'inc/shortcode.php',
	'inc/blocks.php',
	'inc/imgcfg.php',
	'inc/post.php',
	'inc/ua.php',
	'inc/widgets.php',
	'inc/smtp.php',
	'inc/logincfg.php',
	'inc/avatars.php',
	'inc/avatar-picker.php',
	'inc/myfunction.php',
	'inc/friend-links.php',
	'inc/live2d/live2d.php',
);

foreach ( $kratos_includes as $kratos_file ) {
	require_once get_template_directory() . '/' . $kratos_file;
}
unset( $kratos_includes, $kratos_file );
