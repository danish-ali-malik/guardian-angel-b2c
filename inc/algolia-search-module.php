<?php

require_once realpath( __DIR__ . '/vendor/autoload.php' );

use Algolia\AlgoliaSearch\Api\SearchClient;

// function save_to_algolia() {

// 	$appID = 'ZSRY66AG4E';
// 	// API key with `addObject` and `search` ACL
// 	$apiKey    = '22dbc634fb769b5b87f1f5c513b48d83';
// 	$indexName = 'test-index';

// 	$client = SearchClient::create( $appID, $apiKey );

// 	// // Create a new record
// 	// $record = [
// 	//   "objectID" => "object-1",
// 	//   "name" => "test record",
// 	// ];

// 	// // Add the record to an index
// 	// $saveResp = $client->saveObject($indexName, $record);

// 	// // Wait until indexing is done
// 	// $client->waitForTask($indexName, $saveResp['taskID']);

// 	// // Search for 'test'
// 	// $searchResponse = $client->search(
// 	//   ['requests' => [
// 	//     ['indexName' => $indexName, 'query' => 'test']
// 	//   ]],
// 	// );

// 	// echo json_encode($searchResponse);

// 	$indexName = 'products';
// 	$products  = wc_get_products( array( 'limit' => -1 ) );
// 	$records   = array();
// 	foreach ( $products as $product ) {
// 		$records[] = array(
// 			'objectID'    => $product->get_id(),
// 			'name'        => $product->get_name(),
// 			'description' => $product->get_description(),
// 			'price'       => $product->get_price(),
// 			'url'         => get_permalink( $product->get_id() ),
// 		);
// 	}
// 	$client->saveObjects( $indexName, $records );
// }
// add_action( 'init', 'save_to_algolia' );
