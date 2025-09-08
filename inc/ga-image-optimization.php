<?php
/**
 * Guardian Angel image optimization.
 * Compress original images on upload, remove EXIF data and type lossless.
 * Convert formats from jpg/jpeg/png to webp with compression.
 * Requires PHP Imagick extension.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ga_optimize_and_convert_image( $file_path, $original_image_folder ) {
	// Check if Imagick is available
	if ( ! class_exists( 'Imagick' ) ) {
		error_log( 'Imagick is not available.' );
		return;
	}

	try {
        $image = new Imagick($file_path); // phpcs:ignore

		// Remove EXIF data
		$image->stripImage();

		// Get the file extension
		$file_extension = strtolower( pathinfo( $file_path, PATHINFO_EXTENSION ) );

		// Compress based on type
		if ( $file_extension === 'png' ) {
			// Lossy PNG Compression
			$image->setImageCompression( Imagick::COMPRESSION_ZIP );
			$image->setImageCompressionQuality( 80 ); // Set lower for higher compression
			$image->writeImage( $file_path );
		} elseif ( $file_extension === 'jpg' || $file_extension === 'jpeg' ) {
			// Lossy JPEG Compression
			$image->setImageCompression( Imagick::COMPRESSION_JPEG );
			$image->setImageCompressionQuality( 80 ); // Set to 80% quality
			$image->writeImage( $file_path );
		}

		// Use the original image folder for WebP path
		$upload_dir = wp_upload_dir();
		$webp_path  = $upload_dir['basedir'] . '/' . $original_image_folder . '/' . pathinfo( $file_path, PATHINFO_FILENAME ) . '.webp';

		// WebP Conversion with Near-Lossless Compression
		$image->setImageFormat( 'webp' );
		$image->setImageCompressionQuality( 85 ); // Adjust quality (80-90) to balance size and quality
		$image->writeImage( $webp_path );

		$image->clear();
		$image->destroy();

		error_log( "Optimized and WebP version created for: {$file_path}" );
	} catch ( Exception $e ) {
		error_log( 'Error processing image: ' . $e->getMessage() );
	}
}

function ga_optimize_original_image( $file ) {

	$file_path             = $file['file'];
	$original_image_folder = dirname( $file_path ); // Get original folder

	// Convert the image to WebP
	if ( file_exists( $file_path ) ) {
		ga_optimize_and_convert_image( $file_path, $original_image_folder );
	}

	return $file;
}
// add_filter( 'wp_handle_upload', 'ga_optimize_original_image' );


function ga_convert_auto_img_to_webp( $metadata, $attachment_id ) {
	$upload_dir            = wp_upload_dir();
	$acceptable_formats    = array( 'jpg', 'jpeg', 'png' );
	$original_image_folder = dirname( $metadata['file'] ); // Get original folder

	$original_file_path = $upload_dir['basedir'] . '/' . $metadata['file'];
	$webp_file          = pathinfo( $original_file_path, PATHINFO_FILENAME ) . '.webp';
	$webp_path          = $upload_dir['basedir'] . '/' . $original_image_folder . '/' . $webp_file;

	// Convert the image to WebP
	if ( file_exists( $original_file_path ) ) {
		ga_optimize_and_convert_image( $original_file_path, $original_image_folder );
	}

	if ( file_exists( $webp_path ) ) {
		$metadata['webp'] = $original_image_folder . '/' . $webp_file;
	}

	if ( isset( $metadata['sizes'] ) ) {
		foreach ( $metadata['sizes'] as $size => $file_info ) {
			$size_file_path = $upload_dir['basedir'] . '/' . $original_image_folder . '/' . $file_info['file'];

			$file_extension = strtolower( pathinfo( $size_file_path, PATHINFO_EXTENSION ) );

			if ( in_array( $file_extension, $acceptable_formats ) ) {
				ga_optimize_and_convert_image( $size_file_path, $original_image_folder );

				$size_webp_file = pathinfo( $file_info['file'], PATHINFO_FILENAME ) . '.webp';
				$size_webp_path = $upload_dir['basedir'] . '/' . $original_image_folder . '/' . $size_webp_file;

				if ( file_exists( $size_webp_path ) ) {
					$metadata['sizes'][ $size ]['webp'] = $size_webp_file;
				}
			}
		}
	}

	return $metadata;
}

// add_filter( 'wp_generate_attachment_metadata', 'ga_convert_auto_img_to_webp', 10, 2 );


// When deleting the image, delete the WebP files as well
function ga_delete_webp_files( $attachment_id ) {
	$upload_dir = wp_upload_dir();
	$meta       = wp_get_attachment_metadata( $attachment_id );

	if ( ! $meta ) {
		return;
	}

	// Delete the main WebP file
	$original_file = $upload_dir['basedir'] . '/' . $meta['file'];
	$webp_file     = pathinfo( $original_file, PATHINFO_FILENAME ) . '.webp';

	// Get the original image folder to construct the WebP path correctly
	$original_image_folder = dirname( $meta['file'] ); // This will give you the year/month folder
	$webp_path             = $upload_dir['basedir'] . '/' . $original_image_folder . '/' . $webp_file;

	if ( file_exists( $webp_path ) ) {
		unlink( $webp_path ); // Delete the WebP file
	}

	// Remove the webp entry from metadata
	if ( isset( $meta['webp'] ) ) {
		unset( $meta['webp'] );
	}

	// Process the generated image sizes
	foreach ( $meta['sizes'] as $size => $file_info ) {
		$webp_file = pathinfo( $file_info['file'], PATHINFO_FILENAME ) . '.webp';
		$webp_path = $upload_dir['basedir'] . '/' . $original_image_folder . '/' . $webp_file;

		if ( file_exists( $webp_path ) ) {
			unlink( $webp_path ); // Delete the WebP file
		}
	}
}

// add_action( 'delete_attachment', 'ga_delete_webp_files' );



function ga_custom_post_thumbnail_html( $html, $post_id, $post_thumbnail_id, $size, $attr ) {

	$image_meta = wp_get_attachment_metadata( $post_thumbnail_id );

	// Get image metadata for the post thumbnail
	if ( ! $image_meta || ! isset( $image_meta['file'] ) ) {
		return $html; // Fallback if metadata is not available
	}

	$upload_dir_url       = wp_get_upload_dir();
	$upload_Dir_base_url  = $upload_dir_url['baseurl'];
	$image_upload_dir_url = $upload_Dir_base_url . '/' . dirname( $image_meta['file'] );

	// Initialize variables for srcsets
	$webp_srcset     = '';
	$fallback_srcset = '';

	// Construct srcsets for WebP and original images
	if ( isset( $image_meta['sizes'] ) ) {
		foreach ( $image_meta['sizes'] as $size_name => $size_info ) {
			if ( isset( $size_info['webp'] ) && ! empty( $size_info['webp'] ) ) {
				$webp_file    = $size_info['webp'];
				$webp_path    = $image_upload_dir_url . '/' . $webp_file;
				$webp_srcset .= esc_url( $webp_path ) . ' ' . intval( $size_info['width'] ) . 'w, ';
			}

			$fallback_path    = $image_upload_dir_url . '/' . $size_info['file'];
			$fallback_srcset .= esc_url( $fallback_path ) . ' ' . intval( $size_info['width'] ) . 'w, ';
		}
	}

	// Handle the default image format and sizes
	$main_src = '';

	if ( isset( $image_meta['sizes'][ $size ] ) ) {
		$size_info = $image_meta['sizes'][ $size ];

		// Use fallback image path
		$fallback_path = $image_upload_dir_url . '/' . $size_info['file'];
		$main_src     .= esc_url( $fallback_path );
		$width         = $size_info['width'];
		$height        = $size_info['height'];
		$sizes         = '(max-width: ' . $width . 'px) 100vw, ' . $width . 'px';
	} else {
		$main_src = $upload_Dir_base_url . '/' . $image_meta['file'];
		$width    = $image_meta['width'];
		$height   = $image_meta['height'];
		$sizes    = '(max-width: ' . $width . 'px) 100vw, ' . $width . 'px';
	}

	// Construct the <picture> element
	$new_content = '<figure><picture>';

	// If WebP srcset is not empty, add it to the <source> tag
	if ( ! empty( trim( $webp_srcset ) ) ) {
		$new_content .= '<source type="image/webp" srcset="' . esc_attr( rtrim( $webp_srcset, ', ' ) ) . '" sizes="' . esc_attr( $sizes ) . '">';
	}

	// Alt text handling
	$image_alt_text = get_post_meta( $post_thumbnail_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $post_thumbnail_id );

	// Add the default <img> tag with fallback srcset
	$new_content .= '<img loading="lazy" decoding="async" itemprop="image" width="' . esc_attr( $width ) . '" height="' . esc_attr( $height ) . '" src="' . esc_url( $main_src ) . '" alt="' . esc_attr( $image_alt_text ) . '" srcset="' . esc_attr( rtrim( $fallback_srcset, ', ' ) ) . '" sizes="' . esc_attr( $sizes ) . '" />';

	$new_content .= '</picture></figure>'; // Close <picture> and <figure>

	return $new_content; // Return the modified image markup
}

add_filter( 'post_thumbnail_html', 'ga_custom_post_thumbnail_html', 10, 5 );



function ga_custom_image_block_render( $block_content, $block ) {
	// Check if the block is the core/image block
	if ( $block['blockName'] === 'core/image' ) {

		// Get the image ID from the block attributes
		$post_thumbnail_id = $block['attrs']['id'] ?? 0;

		if ( ! $post_thumbnail_id ) {
			return $block_content;
		}

		$image_width  = $block['attrs']['width'] ?? '';
		$image_height = $block['attrs']['height'] ?? '';
		$size         = $block['attrs']['sizeSlug'] ?? '';

		$default_class     = 'wp-block-image';
		$size_class        = $size ? "size-$size" : '';
		$is_resized        = $image_width || $image_height;
		$is_resized_class  = $is_resized ? 'is-resized' : '';
		$block_class       = $block['attrs']['className'] ?? '';
		$block_id          = $block['attrs']['id'] ?? '';
		$aspect_ratio      = $block['attrs']['aspectRatio'] ?? '';
		$aspect_ratio_attr = $aspect_ratio ? 'aspect-ratio: ' . $aspect_ratio . ';' : '';
		$object_fit        = $block['attrs']['objectFit'] ?? '';
		$oobject_fit_attr  = $object_fit ? 'object-fit: ' . $object_fit . ';' : '';

		$image_meta = wp_get_attachment_metadata( $post_thumbnail_id );

		// Get image metadata for the post thumbnail
		if ( ! $image_meta || ! isset( $image_meta['file'] ) ) {
			return $block_content; // Fallback if metadata is not available
		}

		$upload_dir_url       = wp_get_upload_dir();
		$upload_Dir_base_url  = $upload_dir_url['baseurl'];
		$image_upload_dir_url = $upload_Dir_base_url . '/' . dirname( $image_meta['file'] );

		// Initialize variables for srcsets
		$webp_srcset     = '';
		$fallback_srcset = '';

		// Construct srcsets for WebP and original images
		if ( isset( $image_meta['sizes'] ) ) {
			foreach ( $image_meta['sizes'] as $size_name => $size_info ) {
				if ( isset( $size_info['webp'] ) && ! empty( $size_info['webp'] ) ) {
					$webp_file    = $size_info['webp'];
					$webp_path    = $image_upload_dir_url . '/' . $webp_file;
					$webp_srcset .= esc_url( $webp_path ) . ' ' . intval( $size_info['width'] ) . 'w, ';
				}

				$fallback_path    = $image_upload_dir_url . '/' . $size_info['file'];
				$fallback_srcset .= esc_url( $fallback_path ) . ' ' . intval( $size_info['width'] ) . 'w, ';
			}
		}

		// Handle the default image format and sizes
		$main_src = '';

		if ( isset( $image_meta['sizes'][ $size ] ) && $size != 'full' && empty( $image_width ) && empty( $image_height ) ) {
			$size_info = $image_meta['sizes'][ $size ];
			// Use fallback image path
			$fallback_path = $image_upload_dir_url . '/' . $size_info['file'];
			$main_src     .= esc_url( $fallback_path );
			$width         = $size_info['width'];
			$height        = $size_info['height'];
			$sizes         = '(max-width: ' . $width . 'px) 100vw, ' . $width . 'px';
		} else {
			$main_src = $upload_Dir_base_url . '/' . $image_meta['file'];
			$width    = ! empty( $image_width ) ? $image_width : $image_meta['width'];
			$height   = ! empty( $image_height ) ? $image_height : $image_meta['height'];
			$sizes    = '(max-width: ' . $width . 'px) 100vw, ' . $width . 'px';

			$append_srcset = $main_src . ' ' . $width . 'w, ';

			$fallback_srcset = $append_srcset . $fallback_srcset;

		}

		
		// Construct the <picture> element
		$new_content  = '<figure class="' . $default_class . ' ' . $size_class . ' ' . $block_class . '">';
		$new_content .= '<picture>';

		// If WebP srcset is not empty, add it to the <source> tag
		if ( ! empty( trim( $webp_srcset ) ) ) {
			$new_content .= '<source type="image/webp" srcset="' . esc_attr( rtrim( $webp_srcset, ', ' ) ) . '" sizes="' . esc_attr( $sizes ) . '">';
		}

		// Alt text handling
		$image_alt_text = get_post_meta( $post_thumbnail_id, '_wp_attachment_image_alt', true ) ?: get_the_title( $post_thumbnail_id );

		// Add the default <img> tag with fallback srcset
		$new_content .= '<img class="' . $is_resized_class . '" style="' . $oobject_fit_attr . ' ' . $aspect_ratio_attr . '" loading="lazy" decoding="async" width="' . esc_attr( $width ) . '" height="' . esc_attr( $height ) . '" src="' . esc_url( $main_src ) . '" alt="' . esc_attr( $image_alt_text ) . '" srcset="' . esc_attr( rtrim( $fallback_srcset, ', ' ) ) . '" sizes="' . esc_attr( $sizes ) . '" />';

		$new_content .= '</picture></figure>'; // Close <picture> and <figure>

		return $new_content; // Return the modified image markup

	}

	return $block_content; // Return the original content if not an image block
}

// add_filter( 'render_block', 'ga_custom_image_block_render', 10, 2 );
