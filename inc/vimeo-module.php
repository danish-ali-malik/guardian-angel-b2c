<?php

/**
 * Get Vimeo credentials from the options table
 */
function ga_get_vimeo_credentials() {
	$credentials = get_option( 'ga_vimeo_credentials' );
	return $credentials ? $credentials : false;
}

// $vimeo_credentials = ga_get_vimeo_credentials();
// $client_id = isset($vimeo_credentials['client_id']) ? $vimeo_credentials['client_id'] : '';
// $client_secret = isset($vimeo_credentials['client_secret']) ? $vimeo_credentials['client_secret'] : '';
// $access_token = isset($vimeo_credentials['access_token']) ? $vimeo_credentials['access_token'] : '';


/**
* Vimeo API request to fetch all albums (showcases)
*  Parameter  |  Data type |  Description
*  -direction | String | The sort direction of the results.
*  -- asc - Sort the results in ascending order.
*  --desc - Sort the results in descending order.
*  -page |  Number | The page number of the results to show.
*  -per_page |  Number | The number of items to show on each page of results, up to a maximum of 100.
*  -query | String | The search query to use to filter the results.
*  -sort  | String | The way to sort the results.
*  --alphabetical - Sort the results alphabetically.
*  --date - Sort the results by date of creation.
*  --duration - Sort the results by duration.
*  --videos - Sort the results by the number of videos.
*/
use Vimeo\Vimeo;

function ga_fetch_vimeo_albums( $client_id, $client_secret, $access_token ) {

	require_once get_template_directory() . '/inc/vendor/autoload.php';

    $client = new Vimeo($client_id, $client_secret, $access_token); // phpcs:ignore

	$ga_albums_data = array();
	$page           = 1;
	$per_page       = 100; // Max number of items per page
	$total_albums   = 0;

	do {
		// Make request to get albums, one page at a time
		$response = $client->request(
			'/me/albums',
			array(
				'per_page' => $per_page,
				'page'     => $page,
			),
			'GET'
		);

		// Check if the request was successful and data exists
		if ( $response['status'] === 200 && ! empty( $response['body']['data'] ) ) {

			foreach ( $response['body']['data'] as $album ) {
				// Store only the album's ID, name, and link
				$ga_albums_data[] = array(
					'id'   => $album['uri'],
					'name' => $album['name'],
					'link' => $album['link'],
				);
			}

			// Increment the page number for the next request
			++$page;
			$total_albums += count( $response['body']['data'] );
		} else {
			// Stop loop if no more data or request failed
			break;
		}
	} while ( count( $response['body']['data'] ) === $per_page ); // Continue looping while there are more pages

	// Save albums data in the WordPress database
	if ( ! empty( $ga_albums_data ) ) {
		update_option( 'ga_vimeo_albums', $ga_albums_data );
	}

	// Return the albums data or an error message if no data was found
	return ! empty( $ga_albums_data ) ? $ga_albums_data : array( 'error' => 'No albums found' );
}

/**
 * Get Vimeo albums from the options table
 */

function ga_get_saved_vimeo_albums() {
	// Get saved albums data from the database
	$ga_albums_data = get_option( 'ga_vimeo_albums', array() );

	if ( empty( $ga_albums_data ) ) {
		return array( 'error' => 'No albums found in the database. Please sync to fetch data.' );
	}

	return $ga_albums_data;
}


/**
 * Fetch videos by showcases, with transient caching for 30 days.
 */
function ga_fetch_videos_by_showcase( $album_id, $client_id, $client_secret, $access_token ) {
	// Set a unique transient key based on the album ID with a custom prefix
	$transient_key = 'ga_showcase_videos_' . $album_id;

	// Check if data is already cached in a transient
	$cached_data = get_transient( $transient_key );
	if ( $cached_data !== false ) {
		return $cached_data;
	}

	// Require the Vimeo autoloader if not already included
	require_once get_template_directory() . '/inc/vendor/autoload.php';

	$data = array();

	$client = new Vimeo( $client_id, $client_secret, $access_token );

	// Define parameters to fetch only the required fields
	$params = array(
		'fields' => 'name,link,pictures.sizes',
	);

	// Make request to fetch videos from the album (showcase)
	$response = $client->request( "/albums/{$album_id}/videos", $params, 'GET' );

	// Check if the request was successful
	if ( $response['status'] === 200 && ! empty( $response['body']['data'] ) ) {
		$response = $response['body']['data'];

		// Loop through the videos and store relevant data
		foreach ( $response as $video ) {
			// Check for the required image size, prioritizing size 4, then 3 if 4 is not available
			$picture = null;
			if ( isset( $video['pictures']['sizes'][4]['link'] ) ) {
				$picture = $video['pictures']['sizes'][4]['link'];
			} elseif ( isset( $video['pictures']['sizes'][3]['link'] ) ) {
				$picture = $video['pictures']['sizes'][3]['link'];
			}

			$data[] = array(
				'name'     => $video['name'],
				'link'     => $video['link'],
				'pictures' => $picture,
			);
		}

		// Store the retrieved data in a transient for 30 days
		set_transient( $transient_key, $data, 30 * DAY_IN_SECONDS );

		return $data;
	} else {
		// Return an error message if request fails or no data found
		return false;
	}
}



/**
 * Retrieve a Single Video by ID
 *
 * This function fetches data for a single video based on its ID.
 * It returns an associative array containing the following video details:
 * - `name`: The name of the video.
 * - `description`: A brief description of the video content.
 * - `duration`: The length of the video in seconds.
 * - `link`: The URL to access the video.
 * - `pictures`: An array of image sizes for the video thumbnails.
 *
 * Thumbnail image sizes included:
 * - 100x75
 * - 200x150
 * - 295x166
 * - 640x360
 * - 960x540
 * - 1280x720
 * - 1920x1080
 *
 * Returns `false` if no data is found for the specified video ID.
 */


function ga_fetch_single_video_data( $video_id ) {

	$vimeo_credentials = ga_get_vimeo_credentials();

	if ( ! $vimeo_credentials ) {
		return false;
	}

	$client_id     = isset( $vimeo_credentials['client_id'] ) ? $vimeo_credentials['client_id'] : '';
	$client_secret = isset( $vimeo_credentials['client_secret'] ) ? $vimeo_credentials['client_secret'] : '';
	$access_token  = isset( $vimeo_credentials['access_token'] ) ? $vimeo_credentials['access_token'] : '';

	//return if any of the credentials are missing
	if ( empty( $client_id ) || empty( $client_secret ) || empty( $access_token ) ) {
		return false;
	}

	// Set a unique transient key based on the video ID with a custom prefix
	$transient_key = 'ga_single_video_' . $video_id;

	// Check if data is already cached in a transient
	$cached_data = get_transient( $transient_key );
	if ( $cached_data !== false ) {
		return $cached_data;
	}

	// Require the Vimeo autoloader if not already included
	require_once get_template_directory() . '/inc/vendor/autoload.php';

	$data = array();

	$client = new Vimeo( $client_id, $client_secret, $access_token );

	// Define parameters to fetch only the required fields
	$params = array(
		'fields' => 'name,description,duration,link,pictures.sizes,privacy.view',
	);

	// Make request to fetch video data by video ID
	$response = $client->request( "/videos/{$video_id}", $params, 'GET' );

	// Check if the request was successful
	if ( $response['status'] === 200 && ! empty( $response['body'] ) ) {
		$response = $response['body'];

		if ( $response['privacy']['view'] === 'nobody' ) {
			return false;
		}

		$data = array(
			'name'        => $response['name'],
			'description' => $response['description'],
			'duration'    => $response['duration'],
			'link'        => $response['link'],
			'pictures'    => $response['pictures']['sizes'],
		);

		// Store the retrieved data in a transient for 30 days
		set_transient( $transient_key, $data, 30 * DAY_IN_SECONDS );

		return $data;
	} else {
		// Return an error message if request fails or no data found
		return false;
	}
}

add_action( 'init', 'ga_fetch_single_video_data' );
