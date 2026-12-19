<?php
/**
 * "Theme Tools" admin page (Settings > Theme Tools): Live2D settings, friend-link
 * applications, email subscribers and optional image resource packs.
 *
 * Every form is nonce-protected and capability-checked. The previous version had
 * no CSRF protection at all (a malicious link opened by an admin could rewrite the
 * Live2D JavaScript served to every visitor), downloaded ZIP files and extracted
 * them unchecked into the theme, and could unpack a remote archive into the web
 * root.
 *
 * @package Kratos
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'FILE_PATH' ) ) {
	define( 'FILE_PATH', get_template_directory() . '/inc/live2d' ); // Kept for backwards compatibility with child themes.
}

/**
 * Remote image packs published by the original theme author (served over HTTPS
 * via jsDelivr). Only image files are ever extracted from them.
 *
 * @return array[]
 */
function kratos_tools_resource_packs() {
	$base = 'https://cdn.jsdelivr.net/gh/xiaoyou66/Kratos-@3.0/';
	$img  = get_template_directory() . '/static/images/';
	return array(
		'thumb_anime'    => array( 'Default anime post backgrounds', $base . 'thumb.zip', $img . 'thumb/' ),
		'thumb_bilibili' => array( 'Bilibili post backgrounds', $base . 'bilibili.zip', $img . 'thumb/' ),
		'avatar_male'    => array( 'Anime male avatars', $base . 'avatarman.zip', $img . 'avatar/' ),
		'avatar_female'  => array( 'Anime female avatars', $base . 'avatarwoman.zip', $img . 'avatar/' ),
		'smilies'        => array( 'Comment emoji images (OwO)', $base . 'smile.zip', $img . 'smilies/' ),
	);
}

/**
 * Download a ZIP and extract only image files from it.
 *
 * @param string $url  HTTPS URL of the archive.
 * @param string $dest Destination directory inside the theme.
 * @return int|WP_Error Number of images written.
 */
function kratos_install_image_pack( $url, $dest ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'kratos_no_zip', 'The PHP zip extension is not available on this server.' );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$tmp = download_url( $url, 120 );
	if ( is_wp_error( $tmp ) ) {
		return $tmp;
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $tmp ) ) {
		wp_delete_file( $tmp );
		return new WP_Error( 'kratos_bad_zip', 'The downloaded file is not a valid ZIP archive.' );
	}
	wp_mkdir_p( $dest );
	$written = 0;
	for ( $i = 0; $i < $zip->numFiles; $i++ ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName.PropertyNotSnakeCase -- ZipArchive property.
		$name = (string) $zip->getNameIndex( $i );
		if ( ! preg_match( '/\.(png|jpe?g|gif|webp)$/i', $name ) ) {
			continue; // Never extract scripts, PHP or anything else.
		}
		$parts = array_filter(
			array_map( 'sanitize_file_name', explode( '/', str_replace( '\\', '/', $name ) ) ),
			function ( $part ) {
				return '' !== $part && '.' !== $part && '..' !== $part;
			}
		);
		if ( ! $parts ) {
			continue;
		}
		$target = trailingslashit( $dest ) . implode( '/', $parts );
		wp_mkdir_p( dirname( $target ) );
		$data = $zip->getFromIndex( $i );
		if ( false !== $data && false !== file_put_contents( $target, $data ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			++$written;
		}
	}
	$zip->close();
	wp_delete_file( $tmp );
	return $written;
}

/**
 * Whether the current user may edit the Live2D script file.
 *
 * @return bool
 */
function kratos_tools_can_edit_js() {
	return current_user_can( 'edit_themes' ) && current_user_can( 'unfiltered_html' );
}

/**
 * Process a submitted tools form.
 *
 * @return array[] Notices as [ type, message ].
 */
function kratos_tools_handle_post() {
	if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) || empty( $_POST['kratos_tool'] ) ) {
		return array();
	}
	check_admin_referer( 'kratos_tools' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You are not allowed to do this.', 403 );
	}
	$tool    = kratos_request_text( 'kratos_tool', 'post' );
	$notices = array();

	switch ( $tool ) {
		case 'live2d':
			if ( ! kratos_tools_can_edit_js() ) {
				$notices[] = array( 'error', 'Editing theme files is disabled on this site.' );
				break;
			}
			$js = isset( $_POST['live2d-setting'] ) ? wp_unslash( $_POST['live2d-setting'] ) : ''; // phpcs:ignore -- raw JavaScript by a user with unfiltered_html + edit_themes
			$ok        = false !== file_put_contents( get_template_directory() . '/inc/live2d/waifu-tips.js', $js ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$notices[] = $ok ? array( 'success', 'Live2D settings saved (clear any page cache for them to take effect).' ) : array( 'error', 'Could not write waifu-tips.js. Check file permissions.' );
			break;

		case 'subscriber_add':
			$notices[] = emaillist_add( kratos_request_text( 'email', 'post' ) ) ? array( 'success', 'Subscriber added.' ) : array( 'warning', 'Invalid address, or it is already subscribed.' );
			break;

		case 'subscriber_remove':
			$notices[] = emaillist_remove( kratos_request_text( 'email', 'post' ) ) ? array( 'success', 'Subscriber removed.' ) : array( 'warning', 'Subscriber not found.' );
			break;

		case 'link_approve':
			$notices[] = kratos_approve_link_application( kratos_request_text( 'application', 'post' ) ) ? array( 'success', 'Friend link added and the applicant notified.' ) : array( 'error', 'Could not approve that application.' );
			break;

		case 'link_delete':
			kratos_delete_link_application( kratos_request_text( 'application', 'post' ) );
			$notices[] = array( 'success', 'Application deleted.' );
			break;

		case 'packs':
			$packs   = kratos_tools_resource_packs();
			$chosen  = isset( $_POST['packs'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['packs'] ) ) : array();
			$replace = ! empty( $_POST['replace'] );
			foreach ( array_intersect( $chosen, array_keys( $packs ) ) as $key ) {
				list( $label, $url, $dest ) = $packs[ $key ];
				if ( $replace && 'smilies' !== $key ) {
					foreach ( (array) glob( $dest . '*.{png,jpg,jpeg,gif,webp}', GLOB_BRACE ) as $old ) {
						wp_delete_file( $old );
					}
				}
				$result    = kratos_install_image_pack( $url, $dest );
				$notices[] = is_wp_error( $result )
					? array( 'error', $label . ': ' . $result->get_error_message() )
					: array( 'success', sprintf( '%s: %d images installed.', $label, $result ) );
			}
			if ( ! $notices ) {
				$notices[] = array( 'warning', 'Select at least one pack.' );
			}
			break;
	}
	return $notices;
}

/**
 * Render the tools page.
 */
function live2d_option_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$notices = kratos_tools_handle_post();
	$action  = admin_url( 'options-general.php?page=live2d-plugin' );
	$field   = function ( $tool ) {
		wp_nonce_field( 'kratos_tools' );
		echo '<input type="hidden" name="kratos_tool" value="' . esc_attr( $tool ) . '">';
	};
	?>
	<div class="wrap">
		<h1>Theme Tools</h1>
		<?php foreach ( $notices as $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice[0] ); ?> is-dismissible"><p><?php echo esc_html( $notice[1] ); ?></p></div>
		<?php endforeach; ?>

		<h2>Friend Link Applications</h2>
		<?php $apps = kratos_get_link_applications(); ?>
		<?php if ( ! $apps ) : ?>
			<p>No pending applications.</p>
		<?php else : ?>
			<table class="widefat striped">
				<thead><tr><th>Name</th><th>Website</th><th>Intro</th><th>Avatar</th><th>Email</th><th></th></tr></thead>
				<tbody>
				<?php foreach ( $apps as $id => $app ) : ?>
					<tr>
						<td><?php echo esc_html( $app['name'] ); ?></td>
						<td><a href="<?php echo esc_url( $app['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $app['url'] ); ?></a></td>
						<td><?php echo esc_html( $app['intro'] ); ?></td>
						<td><?php echo $app['avatar'] ? '<img src="' . esc_url( $app['avatar'] ) . '" alt="" width="32" height="32" referrerpolicy="no-referrer">' : ''; ?></td>
						<td><?php echo esc_html( $app['email'] ); ?></td>
						<td>
							<form method="post" action="<?php echo esc_url( $action ); ?>" style="display:inline">
								<?php $field( 'link_approve' ); ?>
								<input type="hidden" name="application" value="<?php echo esc_attr( $id ); ?>">
								<?php submit_button( 'Approve', 'primary small', 'submit', false ); ?>
							</form>
							<form method="post" action="<?php echo esc_url( $action ); ?>" style="display:inline">
								<?php $field( 'link_delete' ); ?>
								<input type="hidden" name="application" value="<?php echo esc_attr( $id ); ?>">
								<?php submit_button( 'Delete', 'delete small', 'submit', false ); ?>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<h2>Email Subscribers</h2>
		<?php $subscribers = array_filter( array_map( 'trim', explode( ',', (string) get_option( 'email_list' ) ) ) ); ?>
		<p><?php echo $subscribers ? esc_html( implode( ', ', $subscribers ) ) : 'No subscribers yet.'; ?></p>
		<form method="post" action="<?php echo esc_url( $action ); ?>">
			<?php $field( 'subscriber_add' ); ?>
			<label>Add subscriber <input type="email" name="email" required></label>
			<?php submit_button( 'Add', 'secondary', 'submit', false ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( $action ); ?>" style="margin-top:8px">
			<?php $field( 'subscriber_remove' ); ?>
			<label>Remove subscriber <input type="email" name="email" required></label>
			<?php submit_button( 'Remove', 'secondary', 'submit', false ); ?>
		</form>

		<h2>Image Resource Packs</h2>
		<p>Download optional image packs published by the original theme author. Only image files are extracted.</p>
		<form method="post" action="<?php echo esc_url( $action ); ?>">
			<?php $field( 'packs' ); ?>
			<?php foreach ( kratos_tools_resource_packs() as $key => $pack ) : ?>
				<label style="display:block"><input type="checkbox" name="packs[]" value="<?php echo esc_attr( $key ); ?>"> <?php echo esc_html( $pack[0] ); ?></label>
			<?php endforeach; ?>
			<label style="display:block;margin-top:8px"><input type="checkbox" name="replace" value="1"> Delete existing background/avatar images first</label>
			<?php submit_button( 'Download selected packs', 'secondary' ); ?>
		</form>

		<h2>Live2D Model Settings</h2>
		<?php if ( kratos_tools_can_edit_js() && kratos_module_active( 'live2d' ) ) : ?>
			<p>Edits <code>inc/live2d/waifu-tips.js</code> directly. Only change the settings section. Theme updates overwrite this file, so keep a copy of your changes.</p>
			<form method="post" action="<?php echo esc_url( $action ); ?>">
				<?php $field( 'live2d' ); ?>
				<textarea rows="12" class="large-text code" name="live2d-setting"><?php echo esc_textarea( (string) file_get_contents( get_template_directory() . '/inc/live2d/waifu-tips.js' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions ?></textarea>
				<?php submit_button( 'Save Live2D settings' ); ?>
			</form>
		<?php else : ?>
			<p>File editing is disabled on this site (<code>DISALLOW_FILE_EDIT</code>), so the Live2D script can't be edited here.</p>
		<?php endif; ?>
		<p>The Live2D character needs a model API. The old one-click installer, which unpacked a remote archive into the web root, has been removed for safety. Install a Live2D API yourself if you need one.</p>
	</div>
	<?php
}

/**
 * Register the setting used by the subscriber list.
 */
function email_init() {
	register_setting( 'kratos_options', 'email_list', array( 'sanitize_callback' => 'sanitize_text_field' ) );
}
add_action( 'admin_init', 'email_init' );

/**
 * Add the page under Settings.
 */
function live2d_plugin_menu() {
	add_options_page( 'Theme Tools', 'Theme Tools', 'manage_options', 'live2d-plugin', 'live2d_option_page' );
}
add_action( 'admin_menu', 'live2d_plugin_menu' );
