<?php
/**
 * Plugin Name:       SayFix AI Chat
 * Plugin URI:        https://sayfix.ai/
 * Description:       Adds the SayFix AI support chat to your site. The chat learns your pages and FAQ, answers visitors in their language and hands the conversation to you in one click.
 * Version:           1.0.1
 * Author:            SayFix
 * Author URI:        https://sayfix.ai/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sayfix-ai-chat
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

defined( 'ABSPATH' ) || exit;

define( 'SAYFIX_CHAT_VERSION', '1.0.1' );
define( 'SAYFIX_CHAT_OPTION', 'sayfix_chat_settings' );
define( 'SAYFIX_CHAT_SCRIPT_URL', 'https://sayfix.ai/widget.js' );

/**
 * Saved settings merged with defaults.
 *
 * @return array
 */
function sayfix_chat_settings() {
	$defaults = array(
		'platform_id'       => '',
		'widget_position'   => 'bottom-right',
		'widget_theme'      => 'auto',
		'widget_color'      => '',
		'widget_name'       => '',
		'widget_tagline'    => '',
		'auto_open'         => 'off',
		'auto_open_seconds' => 5,
	);
	$stored = get_option( SAYFIX_CHAT_OPTION, array() );
	return array_merge( $defaults, is_array( $stored ) ? $stored : array() );
}

/**
 * Cleans every field before it is saved.
 *
 * @param mixed $input Raw form values.
 * @return array
 */
function sayfix_chat_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$out   = sayfix_chat_settings();

	$platform_id = isset( $input['platform_id'] ) ? strtolower( trim( sanitize_text_field( $input['platform_id'] ) ) ) : '';
	if ( '' === $platform_id || preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $platform_id ) ) {
		$out['platform_id'] = $platform_id;
	} else {
		add_settings_error( SAYFIX_CHAT_OPTION, 'platform_id', __( 'The Platform ID should look like 1a2b3c4d-0000-0000-0000-000000000000. Copy it from your SayFix dashboard.', 'sayfix-ai-chat' ) );
	}

	$position               = isset( $input['widget_position'] ) ? sanitize_key( $input['widget_position'] ) : 'bottom-right';
	$out['widget_position'] = in_array( $position, array( 'bottom-right', 'bottom-left' ), true ) ? $position : 'bottom-right';

	$theme               = isset( $input['widget_theme'] ) ? sanitize_key( $input['widget_theme'] ) : 'auto';
	$out['widget_theme'] = in_array( $theme, array( 'auto', 'light', 'dark' ), true ) ? $theme : 'auto';

	$color               = isset( $input['widget_color'] ) ? trim( sanitize_text_field( $input['widget_color'] ) ) : '';
	$out['widget_color'] = preg_match( '/^#[0-9a-fA-F]{3,8}$/', $color ) ? $color : '';

	$out['widget_name']    = isset( $input['widget_name'] ) ? mb_substr( sanitize_text_field( $input['widget_name'] ), 0, 60 ) : '';
	$out['widget_tagline'] = isset( $input['widget_tagline'] ) ? mb_substr( sanitize_text_field( $input['widget_tagline'] ), 0, 80 ) : '';

	$auto             = isset( $input['auto_open'] ) ? sanitize_key( $input['auto_open'] ) : 'off';
	$out['auto_open'] = in_array( $auto, array( 'off', 'immediate', 'delay' ), true ) ? $auto : 'off';

	$secs                     = isset( $input['auto_open_seconds'] ) ? absint( $input['auto_open_seconds'] ) : 5;
	$out['auto_open_seconds'] = max( 1, min( 600, $secs ) );

	return $out;
}

/**
 * Loads the chat script on the public site once a Platform ID is saved.
 */
function sayfix_chat_enqueue() {
	if ( is_admin() ) {
		return;
	}
	$s = sayfix_chat_settings();
	if ( '' === $s['platform_id'] ) {
		return;
	}
	wp_enqueue_script( 'sayfix-chat', SAYFIX_CHAT_SCRIPT_URL, array(), SAYFIX_CHAT_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'sayfix_chat_enqueue' );

/**
 * Adds async loading and the chat settings as data attributes to the script tag.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @param string $src    Script URL.
 * @return string
 */
function sayfix_chat_script_tag( $tag, $handle, $src ) {
	if ( 'sayfix-chat' !== $handle ) {
		return $tag;
	}
	$s     = sayfix_chat_settings();
	$attrs = array(
		'src'              => $src,
		'async'            => 'async',
		'data-cfasync'     => 'false',
		'data-platform-id' => $s['platform_id'],
		'data-position'    => $s['widget_position'],
		'data-theme'       => $s['widget_theme'],
	);
	if ( '' !== $s['widget_color'] ) {
		$attrs['data-accent'] = $s['widget_color'];
	}
	if ( '' !== $s['widget_name'] ) {
		$attrs['data-title'] = $s['widget_name'];
	}
	if ( '' !== $s['widget_tagline'] ) {
		$attrs['data-subtitle'] = $s['widget_tagline'];
	}
	if ( 'immediate' === $s['auto_open'] ) {
		$attrs['data-auto-popup-delay'] = '500';
	} elseif ( 'delay' === $s['auto_open'] ) {
		$attrs['data-auto-popup-delay'] = (string) ( (int) $s['auto_open_seconds'] * 1000 );
	}
	$html = '';
	foreach ( $attrs as $name => $value ) {
		$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
	}
	return '<script' . $html . "></script>\n";
}
add_filter( 'script_loader_tag', 'sayfix_chat_script_tag', 10, 3 );

/**
 * Settings screen under Settings > SayFix Chat.
 */
function sayfix_chat_admin_menu() {
	add_options_page(
		__( 'SayFix Chat', 'sayfix-ai-chat' ),
		__( 'SayFix Chat', 'sayfix-ai-chat' ),
		'manage_options',
		'sayfix-chat',
		'sayfix_chat_render_settings'
	);
}
add_action( 'admin_menu', 'sayfix_chat_admin_menu' );

function sayfix_chat_register_settings() {
	register_setting(
		'sayfix_chat',
		SAYFIX_CHAT_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sayfix_chat_sanitize',
			'default'           => array(),
		)
	);
}
add_action( 'admin_init', 'sayfix_chat_register_settings' );

/**
 * Link to the settings from the Plugins screen.
 *
 * @param array $links Action links.
 * @return array
 */
function sayfix_chat_action_links( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=sayfix-chat' ) ) . '">' . esc_html__( 'Settings', 'sayfix-ai-chat' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'sayfix_chat_action_links' );

function sayfix_chat_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s    = sayfix_chat_settings();
	$name = SAYFIX_CHAT_OPTION;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SayFix AI Chat', 'sayfix-ai-chat' ); ?></h1>
		<?php settings_errors( $name ); ?>
		<?php if ( '' === $s['platform_id'] ) : ?>
			<div class="notice notice-info inline"><p>
				<?php
				printf(
					/* translators: %s: link to the SayFix sign-up page */
					esc_html__( 'You need a SayFix account. Create one for free at %s, add this site, then paste your Platform ID below.', 'sayfix-ai-chat' ),
					'<a href="https://sayfix.ai/?signup=1" target="_blank" rel="noopener">sayfix.ai</a>'
				);
				?>
			</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'sayfix_chat' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="sayfix-platform-id"><?php esc_html_e( 'Platform ID', 'sayfix-ai-chat' ); ?></label></th>
					<td>
						<input type="text" class="regular-text code" id="sayfix-platform-id" name="<?php echo esc_attr( $name ); ?>[platform_id]" value="<?php echo esc_attr( $s['platform_id'] ); ?>" placeholder="00000000-0000-0000-0000-000000000000" />
						<p class="description"><?php esc_html_e( 'In your SayFix dashboard: Settings, Integration. The chat appears on your site once this is saved.', 'sayfix-ai-chat' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="sayfix-position"><?php esc_html_e( 'Position', 'sayfix-ai-chat' ); ?></label></th>
					<td>
						<select id="sayfix-position" name="<?php echo esc_attr( $name ); ?>[widget_position]">
							<option value="bottom-right" <?php selected( $s['widget_position'], 'bottom-right' ); ?>><?php esc_html_e( 'Bottom right', 'sayfix-ai-chat' ); ?></option>
							<option value="bottom-left" <?php selected( $s['widget_position'], 'bottom-left' ); ?>><?php esc_html_e( 'Bottom left', 'sayfix-ai-chat' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="sayfix-theme"><?php esc_html_e( 'Theme', 'sayfix-ai-chat' ); ?></label></th>
					<td>
						<select id="sayfix-theme" name="<?php echo esc_attr( $name ); ?>[widget_theme]">
							<option value="auto" <?php selected( $s['widget_theme'], 'auto' ); ?>><?php esc_html_e( 'Match the visitor\'s device', 'sayfix-ai-chat' ); ?></option>
							<option value="light" <?php selected( $s['widget_theme'], 'light' ); ?>><?php esc_html_e( 'Light', 'sayfix-ai-chat' ); ?></option>
							<option value="dark" <?php selected( $s['widget_theme'], 'dark' ); ?>><?php esc_html_e( 'Dark', 'sayfix-ai-chat' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="sayfix-color"><?php esc_html_e( 'Brand color', 'sayfix-ai-chat' ); ?></label></th>
					<td><input type="text" id="sayfix-color" name="<?php echo esc_attr( $name ); ?>[widget_color]" value="<?php echo esc_attr( $s['widget_color'] ); ?>" placeholder="#7c3aed" size="10" maxlength="9" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="sayfix-name"><?php esc_html_e( 'Chat name', 'sayfix-ai-chat' ); ?></label></th>
					<td><input type="text" class="regular-text" id="sayfix-name" maxlength="60" name="<?php echo esc_attr( $name ); ?>[widget_name]" value="<?php echo esc_attr( $s['widget_name'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="sayfix-tagline"><?php esc_html_e( 'Tagline', 'sayfix-ai-chat' ); ?></label></th>
					<td><input type="text" class="regular-text" id="sayfix-tagline" maxlength="80" name="<?php echo esc_attr( $name ); ?>[widget_tagline]" value="<?php echo esc_attr( $s['widget_tagline'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Open the chat', 'sayfix-ai-chat' ); ?></th>
					<td>
						<select name="<?php echo esc_attr( $name ); ?>[auto_open]" aria-label="<?php esc_attr_e( 'Open the chat', 'sayfix-ai-chat' ); ?>">
							<option value="off" <?php selected( $s['auto_open'], 'off' ); ?>><?php esc_html_e( 'Only when the visitor clicks', 'sayfix-ai-chat' ); ?></option>
							<option value="immediate" <?php selected( $s['auto_open'], 'immediate' ); ?>><?php esc_html_e( 'Right after the page loads', 'sayfix-ai-chat' ); ?></option>
							<option value="delay" <?php selected( $s['auto_open'], 'delay' ); ?>><?php esc_html_e( 'After a delay', 'sayfix-ai-chat' ); ?></option>
						</select>
						<input type="number" min="1" max="600" class="small-text" name="<?php echo esc_attr( $name ); ?>[auto_open_seconds]" value="<?php echo esc_attr( (string) $s['auto_open_seconds'] ); ?>" aria-label="<?php esc_attr_e( 'Delay in seconds', 'sayfix-ai-chat' ); ?>" />
						<?php esc_html_e( 'seconds', 'sayfix-ai-chat' ); ?>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p><?php esc_html_e( 'Answers, the knowledge base, operators and notifications are managed in your SayFix dashboard.', 'sayfix-ai-chat' ); ?>
			<a href="https://sayfix.ai/dashboard" target="_blank" rel="noopener"><?php esc_html_e( 'Open the dashboard', 'sayfix-ai-chat' ); ?></a></p>
	</div>
	<?php
}
