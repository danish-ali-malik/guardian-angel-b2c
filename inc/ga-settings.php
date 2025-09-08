<?php

/**
 * Adding a GA Settings menu page in default WordPress Settings menu
 * Using default WordPress tabs markup
 */

// Add the Guardian Angel settings menu to WordPress admin
add_action( 'admin_menu', 'guardian_angel_settings_menu' );

function guardian_angel_settings_menu() {
	add_options_page(
		'Guardian Angel Settings',
		'Guardian Angel',
		'manage_options',
		'guardian-angel-settings',
		'guardian_angel_settings_page'
	);
}

// Display the settings page
function guardian_angel_settings_page() {

	$cache_cleared = false;

	if ( isset( $_POST['vimeo_clear_cache'] ) ) {
		global $wpdb;
		
		// Clear transients with '_transient_ga_showcase_videos_' prefix
		$transient_prefix = '_transient_ga_showcase_videos_';
		$transients = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT option_name FROM $wpdb->options WHERE option_name LIKE %s",
				$transient_prefix . '%'
			)
		);
		
		// Clear transients with 'ga_showcase_videos_' prefix (without '_transient_' prefix)
		$direct_prefix = 'ga_showcase_videos_';
		$direct_transients = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT option_name FROM $wpdb->options WHERE option_name LIKE %s",
				$direct_prefix . '%'
			)
		);
		
		// Combine both results and remove duplicates
		$all_transients = array_unique(array_merge($transients, $direct_transients));
		
		// Loop through and delete each transient
		foreach ( $all_transients as $transient ) {
			// Remove the WordPress prefix '_transient_' if it exists
			$transient_name = str_replace( '_transient_', '', $transient );
			delete_transient( $transient_name );
		}
		
		$cache_cleared = true;
	}
	
	// Handle form submission for General settings
	if ( isset( $_POST['ga_save_general_settings'] ) && check_admin_referer( 'ga_save_general_settings_nonce', 'ga_general_nonce_field' ) ) {
		// Save general settings (add your general settings handling here)
		$no_of_pro_shop = sanitize_text_field( $_POST['ga_no_of_pro_shop'] );
		$no_of_reviews_product = sanitize_text_field( $_POST['ga_no_of_reviews_product'] );
		$no_of_questions_product = sanitize_text_field( $_POST['ga_no_of_questions_product'] );

		// Update options
		update_option( 'ga_no_of_pro_shop', $no_of_pro_shop );
		update_option( 'ga_no_of_reviews_product', $no_of_reviews_product );
		update_option( 'ga_no_of_questions_product', $no_of_questions_product );

		echo '<div class="updated"><p>Settings saved successfully.</p></div>';
	}

	// Retrieve saved general settings
	$no_of_pro_shop = get_option( 'ga_no_of_pro_shop' );
	$no_of_reviews_product = get_option( 'ga_no_of_reviews_product' );
	$no_of_questions_product = get_option( 'ga_no_of_questions_product' );
	// Retrieve saved Vimeo credentials
	$vimeo_credentials = get_option( 'ga_vimeo_credentials' );

	// Mask Vimeo credentials if they exist
	$vimeo_client_id     = ! empty( $vimeo_credentials['client_id'] ) ? '********' : '';
	$vimeo_client_secret = ! empty( $vimeo_credentials['client_secret'] ) ? '********' : '';
	$vimeo_access_token  = ! empty( $vimeo_credentials['access_token'] ) ? '********' : '';

	// Handle form submission for Vimeo settings
	if ( isset( $_POST['ga_save_vimeo_settings'] ) && check_admin_referer( 'ga_save_vimeo_settings_nonce', 'ga_vimeo_nonce_field' ) ) {
		$submitted_client_id     = sanitize_text_field( $_POST['vimeo_client_id'] );
		$submitted_client_secret = sanitize_text_field( $_POST['vimeo_client_secret'] );
		$submitted_access_token  = sanitize_text_field( $_POST['vimeo_access_token'] );

		// Preserve existing values if masked (********) and use the new value only if not masked
		$client_id     = ( $submitted_client_id === '********' ) ? $vimeo_credentials['client_id'] : $submitted_client_id;
		$client_secret = ( $submitted_client_secret === '********' ) ? $vimeo_credentials['client_secret'] : $submitted_client_secret;
		$access_token  = ( $submitted_access_token === '********' ) ? $vimeo_credentials['access_token'] : $submitted_access_token;

		// Save credentials as an object in the options table
		$vimeo_credentials = array(
			'client_id'     => $client_id,
			'client_secret' => $client_secret,
			'access_token'  => $access_token,
		);
		update_option( 'ga_vimeo_credentials', $vimeo_credentials );

		echo '<div class="updated"><p>Vimeo settings saved successfully.</p></div>';
	}

	?>

	<div class="wrap">
		<h1>Guardian Angel Settings</h1>
		<h2 class="nav-tab-wrapper">
			<a href="#general" class="nav-tab nav-tab-active">General</a>
			<a href="#vimeotab" class="nav-tab">Vimeo</a>
		</h2>

		<!-- General Settings Tab -->
		<div id="general" class="tab-content">
			<h3>General Settings</h3>
			<form method="post" action="">
				<?php wp_nonce_field( 'ga_save_general_settings_nonce', 'ga_general_nonce_field' ); ?>

				<table class="form-table">
					<tr>
						<th scope="row"><label for="no_of_pro_shop">Enter number of products to show on the shop page</label></th>
						<td>
							<input type="number" name="ga_no_of_pro_shop" id="no_of_pro_shop" value="<?php echo esc_attr( $no_of_pro_shop ); ?>" placeholder="Products" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="no_of_reviews_product">Number of reviews to show on product</label></th>
						<td>
							<input type="number" name="ga_no_of_reviews_product" id="no_of_reviews_product" value="<?php echo esc_attr( $no_of_reviews_product ); ?>" placeholder="Reviews" />
						</td>
					</tr>
					<tr style="display: none;">
						<th scope="row"><label for="no_of_questions_product">Number of questions to show on product</label></th>
						<td>
							<input type="number" name="ga_no_of_questions_product" id="no_of_questions_product" value="<?php echo esc_attr( $no_of_questions_product ); ?>" placeholder="Questions" />
						</td>
					</tr>
				</table>

				<?php submit_button( 'Save Settings', 'primary', 'ga_save_general_settings' ); ?>
			</form>
		</div>

		<!-- Vimeo Settings Tab -->
		<div id="vimeotab" class="tab-content" style="display: none;">
			<h3>Vimeo App Credentials</h3>
			<form method="post" action="">
				<?php wp_nonce_field( 'ga_save_vimeo_settings_nonce', 'ga_vimeo_nonce_field' ); ?>

				<table class="form-table">
					<tr>
						<th scope="row"><label for="vimeo_client_id">Client ID</label></th>
						<td>
							<input type="text" name="vimeo_client_id" id="vimeo_client_id" value="<?php echo esc_attr( $vimeo_client_id ); ?>" placeholder="Enter Vimeo Client ID" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="vimeo_client_secret">Client Secret</label></th>
						<td>
							<input type="text" name="vimeo_client_secret" id="vimeo_client_secret" value="<?php echo esc_attr( $vimeo_client_secret ); ?>" placeholder="Enter Vimeo Client Secret" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="vimeo_access_token">Access Token</label></th>
						<td>
							<input type="text" name="vimeo_access_token" id="vimeo_access_token" value="<?php echo esc_attr( $vimeo_access_token ); ?>" placeholder="Enter Vimeo Access Token" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="vimeo_clear_cache">Cache</label></th>
						<td>
							<input type="submit" name="vimeo_clear_cache" id="vimeo_clear_cache" value="Clear Cache" class="button button-secondary" />
							<?php if ( $cache_cleared ) : ?>
								<p class="notice notice-success" style="width: 200px; margin-top: 10px; padding: 5px 10px;"
								>Cache cleared successfully.</p>
							<?php endif; ?>
						</td>
					</tr>
				</table>

				<?php submit_button( 'Save Vimeo Settings', 'primary', 'ga_save_vimeo_settings' ); ?>
			</form>
		</div>
	</div>
	<?php
}
