<?php
/**
 * Defines the custom field type class.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ga_acf_field_vimeo_showcases class.
 */
class ga_acf_field_vimeo_showcases extends \acf_field {
	/**
	 * Controls field type visibilty in REST requests.
	 *
	 * @var bool
	 */
	public $show_in_rest = true;

	/**
	 * Environment values relating to the theme or plugin.
	 *
	 * @var array $env Plugin or theme context such as 'url' and 'version'.
	 */
	private $env;

	/**
	 * Constructor.
	 */
	public function __construct() {
		/**
		 * Field type reference used in PHP and JS code.
		 *
		 * No spaces. Underscores allowed.
		 */
		$this->name = 'vimeo_showcases';

		/**
		 * Field type label.
		 *
		 * For public-facing UI. May contain spaces.
		 */
		$this->label = __( 'Vimeo Showcases', 'guardian-angel' );

		/**
		 * The category the field appears within in the field type picker.
		 */
		$this->category = 'basic'; // basic | content | choice | relational | jquery | layout | CUSTOM GROUP NAME

		/**
		 * Field type Description.
		 *
		 * For field descriptions. May contain spaces.
		 */
		$this->description = __( 'This is the custom field in acf fields to show the list of Vimeo showcases', 'guardian-angel' );

		/**
		 * Field type Doc URL.
		 *
		 * For linking to a documentation page. Displayed in the field picker modal.
		 */
		$this->doc_url = '';

		/**
		 * Field type Tutorial URL.
		 *
		 * For linking to a tutorial resource. Displayed in the field picker modal.
		 */
		$this->tutorial_url = '';

		/**
		 * Defaults for your custom user-facing settings for this field type.
		 */
		$this->defaults = array(
			'font_size' => 14,
		);

		/**
		 * Strings used in JavaScript code.
		 *
		 * Allows JS strings to be translated in PHP and loaded in JS via:
		 *
		 * ```js
		 * const errorMessage = acf._e("vimeo_showcases", "error");
		 * ```
		 */
		$this->l10n = array(
			'error' => __( 'Error! Please enter a higher value', 'guardian-angel' ),
		);

		$this->env = array(
			'url'     => site_url( str_replace( ABSPATH, '', __DIR__ ) ), // URL to the acf-vimeo-showcases directory.
			'version' => '1.0', // Replace this with your theme or plugin version constant.
		);

		/**
		 * Field type preview image.
		 *
		 * A preview image for the field type in the picker modal.
		 */
		$this->preview_image = $this->env['url'] . '/assets/images/field-preview-custom.png';

		parent::__construct();
	}

	/**
	 * Settings to display when users configure a field of this type.
	 *
	 * These settings appear on the ACF “Edit Field Group” admin page when
	 * setting up the field.
	 *
	 * @param array $field
	 * @return void
	 */
	public function render_field_settings( $field ) {
		/*
		 * Repeat for each setting you wish to display for this field type.
		 */

		// To render field settings on other tabs in ACF 6.0+:
		// https://www.advancedcustomfields.com/resources/adding-custom-settings-fields/#moving-field-setting
	}

	/**
	 * HTML content to show when a publisher edits the field on the edit screen.
	 *
	 * @param array $field The field settings and values.
	 * @return void
	 */
	public function render_field( $field ) {

		if ( ! function_exists( 'ga_fetch_vimeo_albums' ) ) {
			require_once 'functions.php';
		}

		// Fetch saved albums
		$ga_albums = ga_get_saved_vimeo_albums();

		$vimeo_credentials = ga_get_vimeo_credentials();
		$client_id         = isset( $vimeo_credentials['client_id'] ) ? $vimeo_credentials['client_id'] : '';
		$client_secret     = isset( $vimeo_credentials['client_secret'] ) ? $vimeo_credentials['client_secret'] : '';
		$access_token      = isset( $vimeo_credentials['access_token'] ) ? $vimeo_credentials['access_token'] : '';

		// Get the current value of the selected field (album id)
		$current_value = $field['value']; // This gets the current selected value from ACF

		// If Vimeo credentials are missing, show a prompt to set them
		if ( empty( $client_id ) || empty( $client_secret ) || empty( $access_token ) ) {
			?>
			<a href="<?php echo admin_url( 'admin.php?page=guardian-angel-settings#vimeotab' ); ?>" target="_blank">Please set Vimeo credentials</a>
			<?php
		} else {
			// Display the select box
			if ( ! empty( $ga_albums ) && ! isset( $ga_albums['error'] ) ) {
				?>
				<select name="<?php echo esc_attr( $field['name'] ); ?>" id="<?php echo esc_attr( $field['id'] ); ?>" class="acf-input setting-font-size">
					<option value=""><?php esc_html_e( 'Select an album', 'guardian-angel' ); ?></option>
					<?php
					foreach ( $ga_albums as $ga_album ) {
						?>
						<option value="<?php echo esc_attr( $ga_album['id'] ); ?>"
						<?php selected( $current_value, $ga_album['id'] ); // Check if this option is the selected one ?>>
						<?php echo esc_html( $ga_album['name'] ); ?>
						</option>
						<?php
					}
					?>
				</select>
				<?php
			} else {
				?>
				<p><?php echo esc_html( $ga_albums['error'] ); ?></p>
				<?php
			}

			// Sync button
			if ( isset( $_POST['ga_sync_vimeo_albums'] ) && check_admin_referer( 'ga_sync_albums_nonce', 'ga_nonce_field' ) ) {

				// Sync the Vimeo albums
				$albums = ga_fetch_vimeo_albums( $client_id, $client_secret, $access_token );

				if ( ! isset( $albums['error'] ) ) {
					// Reload the page immediately after sync
					echo '<script>window.location.reload();</script>';
				} else {
					echo '<div class="error"><p>' . esc_html( $albums['error'] ) . '</p></div>';
				}
			}

			// Sync button form
			?>
			<div class="wrap">
				<form method="post" action="">
					<?php wp_nonce_field( 'ga_sync_albums_nonce', 'ga_nonce_field' ); ?>
					<p>Click the button below to sync albums with Vimeo.</p>
					<input type="submit" name="ga_sync_vimeo_albums" class="button button-primary" value="Sync Albums">
				</form>
			</div>
			<?php
		}
	}


	/**
	 * Enqueues CSS and JavaScript needed by HTML in the render_field() method.
	 *
	 * Callback for admin_enqueue_script.
	 *
	 * @return void
	 */
	public function input_admin_enqueue_scripts() {
		$url     = trailingslashit( $this->env['url'] );
		$version = $this->env['version'];

		wp_register_script(
			'ga-vimeo-showcases',
			"{$url}assets/js/field.js",
			array( 'acf-input' ),
			$version
		);

		wp_register_style(
			'ga-vimeo-showcases',
			"{$url}assets/css/field.css",
			array( 'acf-input' ),
			$version
		);

		wp_enqueue_script( 'ga-vimeo-showcases' );
		wp_enqueue_style( 'ga-vimeo-showcases' );
	}
}
