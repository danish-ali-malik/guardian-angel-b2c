<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/*
* Meta Box 1
* adding meta box in product on right side below the thumbnail to check the thumbnmail in background on shop page
*
*/
add_action( 'add_meta_boxes', 'ga_add_meta_box' );

function ga_add_meta_box() {
	add_meta_box(
		'ga_product_background',
		__( 'Product Background', 'guardian-angel' ),
		'ga_product_background_callback',
		'product',
		'side',
		'low'
	);
}
function ga_product_background_callback( $post ) {
	wp_nonce_field( 'ga_product_background', 'ga_product_background_nonce' );

	$background = get_post_meta( $post->ID, '_ga_product_background', true );

	?>
	<p>
		<label for="ga_product_background"><?php _e( 'Show Thumbnail in Background on Shop Page', 'guardian-angel' ); ?></label>
		<input type="checkbox" id="ga_product_background" name="ga_product_background" value="1" <?php checked( $background, '1' ); ?> />

	</p>
	<?php
}

add_action( 'save_post', 'ga_save_meta_box_data' );

function ga_save_meta_box_data( $post_id ) {
	if ( ! isset( $_POST['ga_product_background_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['ga_product_background_nonce'], 'ga_product_background' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$background = isset( $_POST['ga_product_background'] ) ? '1' : '';
	update_post_meta( $post_id, '_ga_product_background', $background );
}

/**********************  Meta Box 1 Product background thumbnail ends *******************************/
/**********************  Meta Box 1 Product background thumbnail ends *******************************/
/**********************  Meta Box 1 Product background thumbnail ends *******************************/
