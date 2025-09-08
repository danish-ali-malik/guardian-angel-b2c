<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$new_instace = $block;
$anchor      = '';
if ( ! empty( $new_instace['anchor'] ) ) {
	$anchor = 'id="' . esc_attr( $new_instace['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = '';
if ( ! empty( $new_instace['className'] ) ) {
	$class_name .= ' ' . $new_instace['className'];
}

$id = $new_instace['id'];

$select_form = get_field( 'select_form' );


?>

<div class="ga-forms ga-forms<?php echo esc_attr( $select_form ); ?>" <?php echo $anchor; ?> id="<?php echo $id; ?>"> 
		<?php

		if ( $select_form === 'ga_login' ) {
			if ( ! is_user_logged_in() ) {
				echo do_shortcode( '[woocommerce_my_account]' );
			} else {
				echo '<p>You are already logged in.</p>';
			}
		}

		if ( $select_form === 'ga_register' ) {
			if ( ! is_user_logged_in() ) {
				?>
				<h2 class="ga-forms-title">Register</h2>
				<form method="post">
					<div class="form-group">
						<label for="email">Email</label>
						<input type="email" name="email" id="email" class="form-control" required placeholder="Email address*">
					</div>
					<div class="form-group">
						<p>A link to set a new password will be sent to your email address.</p>
						<input type="submit" name="ga_register_submit" value="Submit" class="btn">
					</div>
					<div class="instructions">
						<?php
							echo get_field( 'enter_text_to_show_after_submit_button' );
						?>
					</div>
				</form>
				<?php
			} elseif ( is_admin() ) {
					echo '<p>You are already logged in.</p>';
			}
		}

		// Handle form submission
		if ( isset( $_POST['ga_register_submit'] ) && ! empty( $_POST['email'] ) ) {
			$email = sanitize_email( $_POST['email'] );

			if ( ! email_exists( $email ) ) {
				// Generate a unique token (you can also use wp_nonce if you prefer)
				$token = wp_generate_password( 20, false );

				// Save the token and email in usermeta or a custom table
				$expiration = time() + 60 * 60 * 24; // Token valid for 24 hours
				add_option(
					'ga_user_registration_' . $token,
					array(
						'email'      => $email,
						'expiration' => $expiration,
					)
				);

				// Generate a registration URL with the token
				$registration_url = add_query_arg(
					array(
						'ga_action' => 'register',
						'token'     => $token,
					),
					site_url( '/user-registration' )
				);

				// Send the email
				$subject = 'Your Registration Link';
				$message = 'Click the following link to complete your registration: ' . $registration_url;
				$headers = array( 'Content-Type: text/html; charset=UTF-8' );

				wp_mail( $email, $subject, $message, $headers );

				// Success message
				echo '<p>A registration link has been sent to your email address.</p>';
			} else {
				echo '<p>This email is already registered.</p>';
			}
		}

		?>
</div>
<?php
