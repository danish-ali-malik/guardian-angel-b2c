<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Shortcode to display the user set new password form after clicking on the registration link
 */

function ga_user_registration_shortcode() {
	ob_start(); // Start output buffering

	if ( isset( $_GET['token'] ) && ! is_user_logged_in() && isset( $_GET['ga_action'] ) ) {
		$token             = sanitize_text_field( $_GET['token'] );
		$option_key        = 'ga_user_registration_' . $token;
		$registration_data = get_option( $option_key );

		if ( $registration_data ) {
			$email      = $registration_data['email'];
			$expiration = $registration_data['expiration'];

			// Check if the token has expired
			if ( time() > $expiration ) {
				echo '<p>This registration link has expired.</p>';
				return ob_get_clean(); // Return the output buffer and stop the execution
			}

			// Check if form is submitted
			if ( isset( $_POST['set_password'] ) && isset( $_POST['password'] ) && isset( $_POST['confirm_password'] ) ) {
				$password         = sanitize_text_field( $_POST['password'] );
				$confirm_password = sanitize_text_field( $_POST['confirm_password'] );

				// Validate the passwords
				if ( $password !== $confirm_password ) {
					echo '<p>Passwords do not match. Please try again.</p>';
				} else {
					// Create the user with the email and password
					$user_id = wp_create_user( $email, $password, $email );

					if ( ! is_wp_error( $user_id ) ) {
						// Set the user role to "customer"
						$user = new WP_User( $user_id );
						$user->set_role( 'customer' );

						// Delete the token after successful registration
						delete_option( $option_key );

						// Log the user in automatically after registration
						wp_set_auth_cookie( $user_id, true );
						wp_redirect( wc_get_page_permalink( 'myaccount' ) );
						exit;
					} else {
						echo '<p>There was an error creating the user. Please try again.</p>';
					}
				}
			}

			// Display the form to set the password
			?>
			<form method="post" class="ga-new-password-form">
				<div class="container">
					<div class="form-group">
						<!-- <label for="password">New Password</label> -->
						<input type="password" name="password" placeholder="New Password" id="password" class="form-control" required>
					</div>
					<div class="form-group">
						<!-- <label for="confirm_password">Confirm Password</label> -->
						<input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-control" required>
					</div>
					<div class="form-group">
						<input type="submit" name="set_password" value="Set Password" class="btn btn-black-border">
					</div>
				</div>
			</form>
			<?php
		} else {
			echo '<p>Invalid registration link.</p>';
		}
	}

	return ob_get_clean(); // Return the buffer content
}
add_shortcode( 'ga_user_registration', 'ga_user_registration_shortcode' );
