<?php
/**
 * Ultra Simple Maintenance Mode
 *
 * @package           USMM
 * @author            Mike Castro Demaria
 * @copyright         2023 Mike Castro Demaria
 * @license           GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Ultra Simple Maintenance Mode
 * Plugin URI:        https://www.ultra-prod.com/wordpress-plugins/ultra-simple-maintenance-mode
 * Description:       Activate a maintenance mode for your website that redirects visitors to the login page or displays a custom maintenance page.
 * Version:           2.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Mike Castro Demaria
 * Author URI:        https://www.ultra-prod.com/
 * Text Domain:       ultra-simple-maintenance-mode
 * Domain Path:       /languages
 * License:           GPL v2 or later
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the settings page for Ultra Simple Maintenance Mode plugin.
 *
 * @since 1.0.0
 */
function usmm_settings_page() {
	add_options_page(
		'Ultra Simple Maintenance Mode',
		'Maintenance Mode',
		'manage_options',
		'usmm_settings',
		'usmm_settings_callback'
	);
}
add_action( 'admin_menu', 'usmm_settings_page' );

/**
 * Enqueue color picker assets on the plugin settings page.
 *
 * @since 1.2.0
 *
 * @param string $hook_suffix The current admin page hook suffix.
 */
function usmm_enqueue_admin_scripts( $hook_suffix ) {
	if ( 'settings_page_usmm_settings' !== $hook_suffix ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'dashicons' );
	
	// Enqueue WordPress editor for maintenance message
	wp_enqueue_editor();
	
	// Enqueue CodeMirror for CSS editor
	wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
	wp_enqueue_script( 'wp-theme-plugin-editor' );
	wp_enqueue_style( 'wp-codemirror' );
	
	wp_enqueue_script(
		'usmm-admin-script', // Unique handle for our script
		plugins_url( 'assets/js/admin.js', __FILE__ ), // Placeholder for an actual script file if needed later, otherwise will be empty
		array( 'jquery', 'wp-color-picker' ), // Dependencies for our inline script
		'2.0.1',
		true
	);
	
	// Initialize color picker and editors
	wp_add_inline_script( 'usmm-admin-script', '
		jQuery(document).ready(function($) {
			// Initialize color picker
			$(".usmm-color-picker").wpColorPicker();
			
			// Initialize CSS editor
			if (typeof wp.codeEditor !== "undefined" && $("#usmm_custom_css").length) {
				var cssEditorSettings = wp.codeEditor.defaultSettings ? _.clone(wp.codeEditor.defaultSettings) : {};
				cssEditorSettings.codemirror = _.extend({}, cssEditorSettings.codemirror, {
					mode: "css",
					indentUnit: 2,
					tabSize: 2,
					lineNumbers: true,
					lineWrapping: true
				});
				var cssEditor = wp.codeEditor.initialize($("#usmm_custom_css"), cssEditorSettings);
			}
		});
	' );
	
	// Add custom CSS for social media fields and editors
	wp_add_inline_style( 'wp-color-picker', '
		.usmm-social-field {
			margin-bottom: 10px;
			display: none; /* Hidden by default */
			transition: all 0.3s ease;
		}
		.usmm-social-field label {
			display: flex;
			align-items: center;
			gap: 5px;
		}
		.usmm-social-field .dashicons {
			font-size: 20px;
			width: 20px;
			height: 20px;
		}
		
		/* Style for the maintenance message editor */
		#usmm_maintenance_message {
			min-height: 200px;
			width: 100%;
		}
		
		/* Style for CSS editor */
		.CodeMirror {
			border: 1px solid #ddd;
			border-radius: 4px;
			min-height: 300px;
		}
		
		/* Ensure fields are visible when checkbox is checked */
		.usmm-show-social-media:checked ~ .usmm-social-field {
			display: block;
		}
	' );
}
add_action( 'admin_enqueue_scripts', 'usmm_enqueue_admin_scripts' );

/**
 * Display an admin notice when maintenance mode is active.
 *
 * @since 1.2.0
 */
function usmm_admin_notice() {
	if ( get_option( 'usmm_maintenance_mode', 'off' ) !== 'on' ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p>
			<strong><?php esc_html_e( 'Maintenance Mode is active.', 'ultra-simple-maintenance-mode' ); ?></strong>
			<?php esc_html_e( 'Your site is not accessible to visitors.', 'ultra-simple-maintenance-mode' ); ?>
			<a href="<?php echo esc_url( admin_url( 'options-general.php?page=usmm_settings' ) ); ?>">
				<?php esc_html_e( 'Settings', 'ultra-simple-maintenance-mode' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'usmm_admin_notice' );

/**
 * Sanitize the maintenance mode value.
 *
 * @since 1.2.0
 *
 * @param string $value The value to sanitize.
 * @return string 'on' or 'off'.
 */
function usmm_sanitize_on_off( $value ) {
	return ( 'on' === $value ) ? 'on' : 'off';
}

/**
 * Sanitize CSS input.
 *
 * @since 1.3.0
 *
 * @param string $css The CSS to sanitize.
 * @return string Sanitized CSS.
 */
function usmm_sanitize_css( $css ) {
	// For custom CSS, we're relying on CodeMirror for syntax highlighting
	// and expecting users to input valid CSS.
	// Stripping all tags or using wp_kses on raw CSS is too aggressive
	// and can remove legitimate CSS properties and values.
	// We'll only remove script tags and on-event handlers for basic security.
	
	// Remove script tags
	$css = preg_replace( '/<script.*?>.*?<\/script>/is', '', $css );
	
	// Remove any remaining script-like content (on-event handlers)
	$css = preg_replace( '/on\w+\s*=\s*[^\s]+/i', '', $css );
	
	return $css;
}

/**
 * Sanitize datetime input.
 *
 * @since 1.3.0
 *
 * @param string $datetime The datetime to sanitize.
 * @return string Sanitized datetime.
 */
function usmm_sanitize_datetime( $datetime ) {
	// Allow empty value
	if (empty($datetime)) {
		return '';
	}
	
	// Validate datetime format (YYYY-MM-DD HH:MM:SS)
	if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $datetime)) {
		return $datetime;
	}
	
	// Try to parse and reformat if not in correct format
	$timestamp = strtotime($datetime);
	if ($timestamp !== false) {
		return gmdate('Y-m-d H:i:s', $timestamp);
	}
	
	// If all else fails, return empty string
	return '';
}

/**
 * Initialize the settings sections and fields for Ultra Simple Maintenance Mode plugin.
 *
 * @since 1.0.0
 */
function usmm_settings_init() {
	register_setting( 'usmm_settings_group', 'usmm_maintenance_mode', array(
		'type'              => 'string',
		'default'           => 'off',
		'sanitize_callback' => 'usmm_sanitize_on_off',
	) );
	register_setting( 'usmm_settings_group', 'usmm_background_color', array(
		'type'              => 'string',
		'default'           => '#f5f5f5',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	register_setting( 'usmm_settings_group', 'usmm_redirect_to_wp_admin', array(
		'type'              => 'string',
		'default'           => 'on',
		'sanitize_callback' => 'usmm_sanitize_on_off',
	) );
	register_setting( 'usmm_settings_group', 'usmm_maintenance_message', array(
		'type'              => 'string',
		'default'           => __( 'This site is currently undergoing maintenance. We\'ll be back soon!', 'ultra-simple-maintenance-mode' ),
		'sanitize_callback' => 'wp_kses_post',
	) );

register_setting( 'usmm_settings_group', 'usmm_custom_css', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'usmm_sanitize_css',
	) );

// Social media settings
register_setting( 'usmm_settings_group', 'usmm_show_social_media', array(
		'type'              => 'string',
		'default'           => 'off',
		'sanitize_callback' => 'usmm_sanitize_on_off',
	) );

register_setting( 'usmm_settings_group', 'usmm_facebook_url', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

register_setting( 'usmm_settings_group', 'usmm_twitter_url', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

register_setting( 'usmm_settings_group', 'usmm_instagram_url', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

register_setting( 'usmm_settings_group', 'usmm_linkedin_url', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

register_setting( 'usmm_settings_group', 'usmm_youtube_url', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );

// Countdown timer setting
register_setting( 'usmm_settings_group', 'usmm_estimated_return', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => 'usmm_sanitize_datetime',
	) );

register_setting( 'usmm_settings_group', 'usmm_show_countdown', array(
		'type'              => 'string',
		'default'           => 'off',
		'sanitize_callback' => 'usmm_sanitize_on_off',
	) );

	add_settings_section(
		'usmm_settings_section',
		__( 'Maintenance Mode Settings', 'ultra-simple-maintenance-mode' ),
		'usmm_settings_section_callback',
		'usmm_settings'
	);

	add_settings_field(
		'usmm_maintenance_mode_field',
		__( 'Activate Maintenance Mode', 'ultra-simple-maintenance-mode' ),
		'usmm_maintenance_mode_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	add_settings_field(
		'usmm_redirect_to_wp_admin_field',
		__( 'Redirect to WP-Admin or display maintenance page', 'ultra-simple-maintenance-mode' ),
		'usmm_redirect_to_wp_admin_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	add_settings_field(
		'usmm_background_color_field',
		__( 'Background Color', 'ultra-simple-maintenance-mode' ),
		'usmm_background_color_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	add_settings_field(
		'usmm_maintenance_message_field',
		__( 'Maintenance Message', 'ultra-simple-maintenance-mode' ),
		'usmm_maintenance_message_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	// Template Variables Guide field
	add_settings_field(
		'usmm_template_vars_field',
		__( 'Template Variables Guide', 'ultra-simple-maintenance-mode' ),
		'usmm_template_vars_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	add_settings_field(
		'usmm_custom_css_field',
		__( 'Custom CSS', 'ultra-simple-maintenance-mode' ),
		'usmm_custom_css_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	// Social media toggle field
	add_settings_field(
		'usmm_show_social_media_field',
		__( 'Enable Social Media Links', 'ultra-simple-maintenance-mode' ),
		'usmm_show_social_media_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	// Social media fields
	add_settings_field(
		'usmm_social_media_field',
		__( 'Social Media Links', 'ultra-simple-maintenance-mode' ),
		'usmm_social_media_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	// Countdown timer fields
	add_settings_field(
		'usmm_show_countdown_field',
		__( 'Show Countdown Timer', 'ultra-simple-maintenance-mode' ),
		'usmm_show_countdown_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);

	add_settings_field(
		'usmm_estimated_return_field',
		__( 'Estimated Return Time', 'ultra-simple-maintenance-mode' ),
		'usmm_estimated_return_field_callback',
		'usmm_settings',
		'usmm_settings_section'
	);
}
add_action( 'admin_init', 'usmm_settings_init' );

/**
 * Callback function for rendering the Ultra Simple Maintenance Mode plugin settings page.
 *
 * @since 1.0.0
 */
function usmm_settings_callback() {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'usmm_settings_group' ); ?>
			<?php do_settings_sections( 'usmm_settings' ); ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Output the HTML for the settings section header.
 *
 * @since 1.0.0
 */
function usmm_settings_section_callback() {
	?>
	<p><?php esc_html_e( 'Choose whether to activate or deactivate maintenance mode for your website.', 'ultra-simple-maintenance-mode' ); ?></p>
	<p><?php esc_html_e( 'If you choose to display the maintenance page, the following default settings will be used:', 'ultra-simple-maintenance-mode' ); ?></p>
	<ul>
		<li><?php esc_html_e( 'Logo: The default WordPress logo or your website logo if available', 'ultra-simple-maintenance-mode' ); ?></li>
		<li><?php esc_html_e( 'Site Title: Your website name', 'ultra-simple-maintenance-mode' ); ?></li>
		<li><?php esc_html_e( 'Tagline: Your website description', 'ultra-simple-maintenance-mode' ); ?></li>
		<li><?php esc_html_e( 'Background Color:', 'ultra-simple-maintenance-mode' ); ?> <?php echo esc_html( get_option( 'usmm_background_color', '#f5f5f5' ) ); ?></li>
		<li><?php esc_html_e( 'Maintenance Message:', 'ultra-simple-maintenance-mode' ); ?> <?php echo esc_html( get_option( 'usmm_maintenance_message', __( 'This site is currently undergoing maintenance. We\'ll be back soon!', 'ultra-simple-maintenance-mode' ) ) ); ?></li>
	</ul>
	<?php
}

/**
 * Output the HTML for the "Activate Maintenance Mode" settings field.
 *
 * @since 1.0.0
 */
function usmm_maintenance_mode_field_callback() {
	$maintenance_mode = get_option( 'usmm_maintenance_mode', 'off' );
	?>
	<label>
		<input type="radio" name="usmm_maintenance_mode" value="on" <?php checked( $maintenance_mode, 'on' ); ?>>
		<?php esc_html_e( 'Activate Maintenance Mode', 'ultra-simple-maintenance-mode' ); ?>
	</label>
	<br>
	<label>
		<input type="radio" name="usmm_maintenance_mode" value="off" <?php checked( $maintenance_mode, 'off' ); ?>>
		<?php esc_html_e( 'Deactivate Maintenance Mode', 'ultra-simple-maintenance-mode' ); ?>
	</label>
	<?php
}

/**
 * Activates maintenance mode if the option is set to 'on'.
 *
 * @since 1.1.0
 */
function usmm_activate_maintenance_mode() {
	if ( get_option( 'usmm_maintenance_mode', 'off' ) !== 'on' || is_user_logged_in() ) {
		return;
	}

	$redirect_to_wp_admin = get_option( 'usmm_redirect_to_wp_admin', 'on' );

	if ( 'on' === $redirect_to_wp_admin ) {
		header( 'X-Robots-Tag: noindex, nofollow' );
		wp_safe_redirect( wp_login_url() );
		exit();
	}

	// Display custom maintenance page.
	status_header( 503 );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Retry-After: 3600' );

	wp_enqueue_style( 'dashicons' );

	$background_color    = get_option( 'usmm_background_color', '#f5f5f5' );
	$site_logo           = get_custom_logo();
	$site_name           = get_bloginfo( 'name' );
	$site_description    = get_bloginfo( 'description' );
	$maintenance_message = get_option( 'usmm_maintenance_message', __( 'This site is currently undergoing maintenance. We\'ll be back soon!', 'ultra-simple-maintenance-mode' ) );

	include plugin_dir_path( __FILE__ ) . 'templates/maintenance-page.php';
	exit();
}
add_action( 'template_redirect', 'usmm_activate_maintenance_mode' );

/**
 * Add a "Settings" link to the plugin in the list of installed plugins.
 *
 * @since 1.0.0
 *
 * @param array $links An array of action links for the plugin.
 * @return array Modified array of action links.
 */
function usmm_plugin_settings_link( $links ) {
	$settings_link = '<a href="options-general.php?page=usmm_settings">' . esc_html__( 'Settings', 'ultra-simple-maintenance-mode' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'usmm_plugin_settings_link' );

/**
 * Callback function for rendering the background color field.
 *
 * @since 1.0.0
 */
function usmm_background_color_field_callback() {
	$background_color = get_option( 'usmm_background_color', '#f5f5f5' );
	?>
	<input type="text" name="usmm_background_color" id="usmm_background_color" value="<?php echo esc_attr( $background_color ); ?>" class="usmm-color-picker" />
	<?php
}

/**
 * Callback function for the redirect option field.
 *
 * @since 1.0.0
 */
function usmm_redirect_to_wp_admin_field_callback() {
	$redirect_to_wp_admin = get_option( 'usmm_redirect_to_wp_admin', 'on' );
	?>
	<label>
		<input type="radio" name="usmm_redirect_to_wp_admin" value="on" <?php checked( $redirect_to_wp_admin, 'on' ); ?>>
		<?php esc_html_e( 'Redirect to WP-Admin', 'ultra-simple-maintenance-mode' ); ?>
	</label>
	<br>
	<label>
		<input type="radio" name="usmm_redirect_to_wp_admin" value="off" <?php checked( $redirect_to_wp_admin, 'off' ); ?>>
		<?php esc_html_e( 'Display maintenance page', 'ultra-simple-maintenance-mode' ); ?>
	</label>
	<?php if ( 'off' === $redirect_to_wp_admin ) : ?>
	<p class="description"><?php esc_html_e( 'The site title, tagline, and logo will be used to create the maintenance page.', 'ultra-simple-maintenance-mode' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Callback function for the maintenance message field.
 *
 * @since 2.0.0
 */
function usmm_maintenance_message_field_callback() {
	$maintenance_message = get_option( 'usmm_maintenance_message', '' );
	$editor_settings = array(
		'textarea_name' => 'usmm_maintenance_message',
		'textarea_rows' => 10,
		'media_buttons' => false,
		'tinymce' => array(
			'theme_advanced_buttons1' => 'bold,italic,underline,separator,bullist,numlist,separator,link,unlink,separator,code',
			'theme_advanced_buttons2' => '',
			'theme_advanced_buttons3' => '',
			'theme_advanced_buttons4' => '',
		),
		'quicktags' => true,
		'editor_css' => '<style>#wp-usmm_maintenance_message-wrap .wp-editor-container {border: 1px solid #ddd; border-radius: 4px;}</style>',
	);
	
	wp_editor( $maintenance_message, 'usmm_maintenance_message', $editor_settings );
}

/**
 * Callback function for the template variables guide field.
 *
 * @since 2.0.0
 */
function usmm_template_vars_field_callback() {
	?>
	<div class="usmm-template-vars-field">
		<h4><?php esc_html_e( 'Template Variables Guide', 'ultra-simple-maintenance-mode' ); ?></h4>
		<p><?php esc_html_e( 'Use these CSS selectors to customize specific elements:', 'ultra-simple-maintenance-mode' ); ?></p>
		<ul class="usmm-template-vars-list">
			<li><code>body</code> - <?php esc_html_e( 'Maintenance page body', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>.container</code> - <?php esc_html_e( 'Main content container', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>.site-logo</code> - <?php esc_html_e( 'Site logo container', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>h1</code> - <?php esc_html_e( 'Site title heading', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>p</code> - <?php esc_html_e( 'Paragraph text', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>.usmm-countdown-timer</code> - <?php esc_html_e( 'Countdown timer', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>.usmm-social-icons</code> - <?php esc_html_e( 'Social media icons', 'ultra-simple-maintenance-mode' ); ?></li>
			<li><code>.usmm-social-icons-list a</code> - <?php esc_html_e( 'Individual social icons', 'ultra-simple-maintenance-mode' ); ?></li>
		</ul>
		<p class="usmm-template-example">
			<strong><?php esc_html_e( 'Example:', 'ultra-simple-maintenance-mode' ); ?></strong>
			<code>body { background: #f0f0f0; } .usmm-countdown-timer { border-radius: 10px; }</code>
		</p>
	</div>
	<style>
		.usmm-template-vars-field {
			background-color: #f9f9f9;
			padding: 15px;
			border-radius: 4px;
			margin-bottom: 20px;
			border-left: 3px solid #2271b1;
		}
		.usmm-template-vars-field h4 {
			margin-top: 0;
			color: #2271b1;
		}
		.usmm-template-vars-list {
			margin-left: 20px;
			columns: 2;
		}
		.usmm-template-vars-list li {
			margin-bottom: 8px;
			break-inside: avoid;
		}
		.usmm-template-vars-list code {
			background: #fff;
			padding: 2px 6px;
			border-radius: 3px;
			border: 1px solid #ddd;
			font-family: monospace;
		}
		.usmm-template-example {
			margin-top: 15px;
			padding: 10px;
			background: #fff;
			border-radius: 4px;
			border: 1px solid #ddd;
		}
		.usmm-template-example code {
			display: block;
			white-space: pre-wrap;
			background: #f5f5f5;
			padding: 10px;
			border-radius: 4px;
			margin-top: 5px;
		}
	</style>
	<?php
}

/**
 * Callback function for the custom CSS field.
 *
 * @since 2.0.0
 */
function usmm_custom_css_field_callback() {
	$custom_css = get_option( 'usmm_custom_css', '' );
	?>
	<textarea name="usmm_custom_css" id="usmm_custom_css" rows="15" class="large-text code-editor"><?php echo esc_textarea( $custom_css ); ?></textarea>
	<p class="description"><?php esc_html_e( 'Add custom CSS for your maintenance page. No need for <style> tags.', 'ultra-simple-maintenance-mode' ); ?></p>
	<?php
}

/**
 * Callback function for the social media field.
 *
 * @since 2.0.0
 */
function usmm_social_media_field_callback() {
	$show_social = get_option( 'usmm_show_social_media', 'off' );
	$social_platforms = array(
		'facebook'  => __('Facebook', 'ultra-simple-maintenance-mode'),
		'twitter'   => __('Twitter', 'ultra-simple-maintenance-mode'),
		'instagram' => __('Instagram', 'ultra-simple-maintenance-mode'),
		'linkedin'  => __('LinkedIn', 'ultra-simple-maintenance-mode'),
		'youtube'   => __('YouTube', 'ultra-simple-maintenance-mode'),
	);
	
	// Always show social media fields (they will be toggled by JavaScript)
	foreach ($social_platforms as $platform => $label) {
		$url = get_option( 'usmm_' . $platform . '_url', '' );
		?>
		<div class="usmm-social-field" style="display: <?php echo ($show_social === 'on') ? 'block' : 'none'; ?>;">
			<label for="usmm_<?php echo esc_attr( $platform ); ?>_url">
				<span class="dashicons dashicons-<?php 
					if ( 'facebook' === $platform ) {
						echo 'facebook-alt';
					} elseif ( 'twitter' === $platform ) {
						echo 'twitter-alt';
					} elseif ( 'instagram' === $platform ) {
						echo 'instagram';
					} elseif ( 'linkedin' === $platform ) {
						echo 'linkedin';
					} elseif ( 'youtube' === $platform ) {
						echo 'youtube';
					} else {
						echo esc_attr( $platform ); // Fallback for any other custom platforms
					}
				?>"></span>
				<?php echo esc_html( $label ); ?>:
			</label>
			<input type="url" name="usmm_<?php echo esc_attr( $platform ); ?>_url" 
			       id="usmm_<?php echo esc_attr( $platform ); ?>_url" 
			       value="<?php echo esc_url( $url ); ?>" 
			       class="regular-text" 
			       placeholder="https://<?php echo esc_attr( $platform ); ?>.com/yourpage">
		</div>
		<?php
	}
	?>
	<p class="description"><?php esc_html_e( 'Add your social media profiles to display on the maintenance page.', 'ultra-simple-maintenance-mode' ); ?></p>
	<?php
}

/**
 * Callback function for the show countdown field.
 *
 * @since 1.3.0
 */
function usmm_show_countdown_field_callback() {
	$show_countdown = (string) get_option( 'usmm_show_countdown', 'off' );
	?>
	<label>
		<input type="checkbox" name="usmm_show_countdown" value="on" <?php checked( $show_countdown, 'on' ); ?>>
		<?php esc_html_e( 'Display a countdown timer on the maintenance page', 'ultra-simple-maintenance-mode' ); ?>
	</label>
	<?php
}

/**
 * Callback function for the show social media toggle.
 *
 * @since 2.0.0
 */
function usmm_show_social_media_field_callback() {
	$show_social = get_option( 'usmm_show_social_media', 'off' );
	?>
	<label>
		<input type="checkbox" name="usmm_show_social_media" value="on" <?php checked( $show_social, 'on' ); ?>>
		<?php esc_html_e( 'Display social media links on the maintenance page', 'ultra-simple-maintenance-mode' ); ?>
	</label>
	<?php
}

/**
 * Callback function for the estimated return field.
 *
 * @since 1.3.0
 */
function usmm_estimated_return_field_callback() {
	$estimated_return = get_option( 'usmm_estimated_return', '' );
	?>
	<input type="datetime-local" name="usmm_estimated_return" 
	       id="usmm_estimated_return" 
	       value="<?php echo esc_attr( str_replace( ' ', 'T', $estimated_return ) ); ?>" 
	       class="regular-text">
	<p class="description"><?php esc_html_e( 'Set the estimated time when your site will be back online.', 'ultra-simple-maintenance-mode' ); ?></p>
	<?php
}
