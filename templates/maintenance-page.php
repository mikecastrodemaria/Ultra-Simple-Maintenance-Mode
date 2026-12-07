<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( get_bloginfo( 'name' ) ); ?> - <?php esc_html_e( 'Maintenance Mode', 'ultra-simple-maintenance-mode' ); ?></title>
	<style>
		body {
			background-color: <?php echo esc_attr( $background_color ); ?> !important;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			color: #333;
			margin: 0;
			padding: 0;
		}

		.container {
			max-width: 800px;
			margin: 0 auto;
			padding: 50px 20px;
			text-align: center;
		}

		.site-logo {
			max-width: 200px;
			margin: 0 auto 50px;
		}

		.site-logo img {
			max-width: 100%;
			height: auto;
		}

		h1 {
			font-size: 36px;
			margin-bottom: 10px;
		}

		p {
			font-size: 18px;
			margin-bottom: 30px;
		}
		
		.usmm-social-icons {
			margin-top: 40px;
			padding-top: 20px;
			border-top: 1px solid rgba(0,0,0,0.1);
		}
		
		.usmm-social-icons p {
			margin-bottom: 15px;
			font-size: 16px;
			color: #666;
		}
		
		.usmm-social-icons-list {
			display: flex;
			justify-content: center;
			gap: 20px;
		}
		
		.usmm-social-icons-list a {
			color: #333;
			font-size: 30px;
			transition: all 0.3s ease;
		}
		
		.usmm-social-icons-list a:hover {
			transform: translateY(-3px);
		}
		
		.usmm-social-icons-list .dashicons-facebook {
			color: #3b5998;
		}
		
		.usmm-social-icons-list .dashicons-twitter {
			color: #1da1f2;
		}
		
		.usmm-social-icons-list .dashicons-instagram {
			color: #e1306c;
		}
		
		.usmm-social-icons-list .dashicons-linkedin {
			color: #0077b5;
		}
		
		.usmm-social-icons-list .dashicons-youtube {
			color: #ff0000;
		}
		
		.usmm-countdown-timer {
			margin: 30px 0;
			padding: 20px;
			background-color: rgba(255, 255, 255, 0.9);
			border-radius: 8px;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
		}
		
		.usmm-countdown-timer p {
			margin-bottom: 15px;
			font-size: 18px;
			color: #555;
			text-align: center;
		}
		
		.usmm-countdown-display {
			display: flex;
			justify-content: center;
			gap: 15px;
			flex-wrap: wrap;
		}
		
		.usmm-countdown-part {
			display: flex;
			flex-direction: column;
			align-items: center;
			min-width: 80px;
		}
		
		.usmm-countdown-part span {
			font-size: 36px;
			font-weight: bold;
			color: #333;
			line-height: 1;
		}
		
		.usmm-countdown-label {
			font-size: 14px;
			color: #777;
			margin-top: 5px;
			text-transform: uppercase;
			letter-spacing: 1px;
		}
		
		<?php
		// Output custom CSS if available
		$usmm_custom_css = get_option('usmm_custom_css', '');
		if (!empty($usmm_custom_css)) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS content; wp_strip_all_tags() removes HTML injection, no WP escaping function exists for raw CSS.
			echo wp_strip_all_tags($usmm_custom_css);
		}
		?>
	</style>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<div class="container">
		<?php if ( $site_logo ) : ?>
		<div class="site-logo">
			<?php echo wp_kses_post( $site_logo ); ?>
		</div>
		<?php endif; ?>
		<h1><?php echo esc_html( $site_name ); ?></h1>
		<p><?php echo esc_html( $site_description ); ?></p>
		<div class="usmm-maintenance-message"><?php echo wp_kses_post( $maintenance_message ); ?></div>
		
		<?php
		// Display countdown timer if enabled
		if (get_option('usmm_show_countdown', 'off') === 'on') {
			$usmm_estimated_return = get_option('usmm_estimated_return', '');
			if (!empty($usmm_estimated_return)) {
				$usmm_return_timestamp = strtotime($usmm_estimated_return);
				$usmm_current_timestamp = current_time('U');
				
				if ($usmm_return_timestamp > $usmm_current_timestamp) {
					echo '<div class="usmm-countdown-timer">';
					echo '<p>' . esc_html__('We will be back in:', 'ultra-simple-maintenance-mode') . '</p>';
					echo '<div class="usmm-countdown-display" id="usmm-countdown">';
					echo '<div class="usmm-countdown-part">';
					echo '<span id="usmm-countdown-days">00</span>';
					echo '<span class="usmm-countdown-label">' . esc_html__('Days', 'ultra-simple-maintenance-mode') . '</span>';
					echo '</div>';
					echo '<div class="usmm-countdown-part">';
					echo '<span id="usmm-countdown-hours">00</span>';
					echo '<span class="usmm-countdown-label">' . esc_html__('Hours', 'ultra-simple-maintenance-mode') . '</span>';
					echo '</div>';
					echo '<div class="usmm-countdown-part">';
					echo '<span id="usmm-countdown-minutes">00</span>';
					echo '<span class="usmm-countdown-label">' . esc_html__('Minutes', 'ultra-simple-maintenance-mode') . '</span>';
					echo '</div>';
					echo '<div class="usmm-countdown-part">';
					echo '<span id="usmm-countdown-seconds">00</span>';
					echo '<span class="usmm-countdown-label">' . esc_html__('Seconds', 'ultra-simple-maintenance-mode') . '</span>';
					echo '</div>';
					echo '</div>';
					echo '</div>';
				}
			}
		}
		
		// Display social media icons if enabled and any are set
		$usmm_show_social_media = get_option('usmm_show_social_media', 'off');
		$usmm_social_platforms = array('facebook', 'twitter', 'instagram', 'linkedin', 'youtube');
		$usmm_has_social = false;
		
		if ($usmm_show_social_media === 'on') {
			foreach ($usmm_social_platforms as $usmm_platform) {
				if (!empty(get_option('usmm_' . $usmm_platform . '_url'))) {
					$usmm_has_social = true;
					break;
				}
			}
		}
		
		if ($usmm_has_social) {
			echo '<div class="usmm-social-icons">';
			echo '<p>' . esc_html__('Follow us on:', 'ultra-simple-maintenance-mode') . '</p>';
			echo '<div class="usmm-social-icons-list">';
			
			foreach ($usmm_social_platforms as $usmm_platform) {
				$usmm_url = get_option('usmm_' . $usmm_platform . '_url');
				if (!empty($usmm_url)) {
					$usmm_platform_names = array(
						'facebook'  => __('Facebook', 'ultra-simple-maintenance-mode'),
						'twitter'   => __('Twitter', 'ultra-simple-maintenance-mode'),
						'instagram' => __('Instagram', 'ultra-simple-maintenance-mode'),
						'linkedin'  => __('LinkedIn', 'ultra-simple-maintenance-mode'),
						'youtube'   => __('YouTube', 'ultra-simple-maintenance-mode'),
				);
					echo '<a href="' . esc_url($usmm_url) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr($usmm_platform_names[$usmm_platform]) . '">';
					echo '<span class="dashicons dashicons-';
					if ( 'facebook' === $usmm_platform ) {
						echo 'facebook-alt';
					} elseif ( 'twitter' === $usmm_platform ) {
						echo 'twitter-alt';
					} elseif ( 'instagram' === $usmm_platform ) {
						echo 'instagram';
					} elseif ( 'linkedin' === $usmm_platform ) {
						echo 'linkedin';
					} elseif ( 'youtube' === $usmm_platform ) {
						echo 'youtube';
					} else {
						echo esc_attr( $usmm_platform ); // Fallback for any other custom platforms
					}
					echo '"></span>';
					echo '</a>';
				}
			}
			
			echo '</div>';
			echo '</div>';
		}
		?>
	</div>
	<?php wp_footer(); ?>
	
	<?php
	// Add countdown timer JavaScript if enabled
	if (get_option('usmm_show_countdown', 'off') === 'on') {
		$usmm_estimated_return = get_option('usmm_estimated_return', '');
		if (!empty($usmm_estimated_return)) {
			$usmm_return_timestamp = strtotime($usmm_estimated_return);
			$usmm_current_timestamp = current_time('U');
			
			if ($usmm_return_timestamp > $usmm_current_timestamp) {
				$usmm_seconds_remaining = $usmm_return_timestamp - $usmm_current_timestamp;
				?>
				<script>
					document.addEventListener('DOMContentLoaded', function() {
						function updateCountdown() {
							const seconds = <?php echo (int) $usmm_seconds_remaining; ?>;
							const now = Math.floor(Date.now() / 1000);
							const remaining = seconds - (now - <?php echo (int) $usmm_current_timestamp; ?>);
							
							if (remaining <= 0) {
								document.getElementById('usmm-countdown').innerHTML = '<?php echo esc_js( __( 'We are back online!', 'ultra-simple-maintenance-mode' ) ); ?>';
								return;
							}
							
							const days = Math.floor(remaining / (24 * 60 * 60));
							const hours = Math.floor((remaining % (24 * 60 * 60)) / (60 * 60));
							const minutes = Math.floor((remaining % (60 * 60)) / 60);
							const secs = Math.floor(remaining % 60);

							document.getElementById('usmm-countdown-days').textContent = days.toString().padStart(2, '0');
							document.getElementById('usmm-countdown-hours').textContent = hours.toString().padStart(2, '0');
							document.getElementById('usmm-countdown-minutes').textContent = minutes.toString().padStart(2, '0');
							document.getElementById('usmm-countdown-seconds').textContent = secs.toString().padStart(2, '0');
						}
						
						updateCountdown();
						setInterval(updateCountdown, 1000);
					});
				</script>
				<?php
			}
		}
	}
	?>
</body>
</html>
