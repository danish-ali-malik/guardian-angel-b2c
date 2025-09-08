<?php

add_action(
	'init',
	function () {
		// https://dev.guardianangeldevices.com/?ga_orders_customer_id=1&ga_from=main_site&ga_to=other_site
		if ( ! isset( $_GET['ga_orders_customer_id'], $_GET['ga_from'], $_GET['ga_to'] ) ) {
			return;
		}

		// Sanitize inputs
		$user_id     = absint( $_GET['ga_orders_customer_id'] );
		$from_site   = sanitize_text_field( $_GET['ga_from'] );
		$to_site     = sanitize_text_field( $_GET['ga_to'] );
		$from_prefix = ( 'main_site' === $from_site ) ? 'wp_' : 'wp_2_';
		$to_prefix   = ( 'other_site' === $to_site ) ? 'wp_2_' : 'wp_';

		global $wpdb;

		// Start transaction
		$wpdb->query( 'START TRANSACTION' );

		try {
			// Dynamically set source DB table name based on site prefix
			$source_db = clone $wpdb;
			if ( 'wp_2_' === $from_prefix ) {
				$source_db->set_prefix( 'wp_2_' );
			}

			// Fetch orders for the user
			$orders = $source_db->get_results(
				$source_db->prepare(
					"SELECT * FROM {$source_db->prefix}wc_orders WHERE customer_id = %d",
					$user_id
				)
			);

			if ( ! $orders ) {
				echo esc_html( "No orders found for user ID $user_id." );
				$wpdb->query( 'ROLLBACK' );
				return;
			}

			$order_id_map = array(); // Stores mapping of old order IDs -> new order IDs

			// Set target DB
			$target_db = clone $wpdb;
			if ( 'wp_2_' === $to_prefix ) {
				$target_db->set_prefix( 'wp_2_' );
			}

			// Get the highest existing order ID to prevent collisions
			$highest_id = $target_db->get_var( "SELECT MAX(id) FROM {$target_db->prefix}wc_orders" );
			$next_id = $highest_id ? $highest_id + 1 : 1;

			foreach ( $orders as $order ) {
				// Insert order into the new site with a new ID
				$target_db->insert(
					$target_db->prefix . 'wc_orders',
					array(
						'id'                   => $next_id,
						'status'               => $order->status,
						'currency'             => $order->currency,
						'type'                 => $order->type,
						'tax_amount'           => $order->tax_amount,
						'total_amount'         => $order->total_amount,
						'customer_id'          => $user_id,
						'billing_email'        => $order->billing_email,
						'date_created_gmt'     => $order->date_created_gmt,
						'date_updated_gmt'     => $order->date_updated_gmt,
						'payment_method'       => $order->payment_method,
						'payment_method_title' => $order->payment_method_title,
						'transaction_id'       => $order->transaction_id,
						'ip_address'           => $order->ip_address,
						'user_agent'           => $order->user_agent,
						'customer_note'        => $order->customer_note,
					)
				);

				if ( $target_db->last_error ) {
					throw new Exception( 'Error inserting order: ' . esc_html( $target_db->last_error ) );
				}

				$new_order_id = $next_id;
				$order_id_map[ $order->id ] = $new_order_id; // Store ID mapping
				$next_id++; // Increment for next order

				// Store old order ID in meta
				$target_db->insert(
					$target_db->prefix . 'wc_orders_meta',
					array(
						'order_id'   => $new_order_id,
						'meta_key'   => 'ga_migration_order_id',
						'meta_value' => $order->id,
					)
				);

				if ( $target_db->last_error ) {
					throw new Exception( 'Error inserting order meta: ' . esc_html( $target_db->last_error ) );
				}
			}

			// Function to copy order data with new order IDs
			function copy_order_data( $table, $source_db, $target_db, $order_id_map ) {
				foreach ( $order_id_map as $old_order_id => $new_order_id ) {
					$results = $source_db->get_results(
						$source_db->prepare(
							"SELECT * FROM {$source_db->prefix}{$table} WHERE order_id = %d",
							$old_order_id
						),
						ARRAY_A
					);

					if ( $source_db->last_error ) {
						throw new Exception( 'Error fetching data from ' . esc_html( $table ) . ': ' . esc_html( $source_db->last_error ) );
					}

					foreach ( $results as $row ) {
						$row['order_id'] = $new_order_id;
						unset( $row['id'] ); // Remove old primary key (Auto Increment)
						$target_db->insert( $target_db->prefix . $table, $row );

						if ( $target_db->last_error ) {
							throw new Exception( 'Error inserting data into ' . esc_html( $table ) . ': ' . esc_html( $target_db->last_error ) );
						}
					}
				}
			}

			// Copy all order-related tables
			$tables_to_copy = array(
				'wc_orders_meta',
				'wc_order_addresses',
				'wc_order_stats',
				'wc_order_coupon_lookup',
				'wc_order_tax_lookup',
				'wc_order_operational_data',
				'wc_order_product_lookup',
				'wc_order_bundle_lookup',
				'wc_order_composite_lookup',
			);

			foreach ( $tables_to_copy as $table ) {
				copy_order_data( $table, $source_db, $target_db, $order_id_map );
			}

			// Order items migration with new IDs
			foreach ( $order_id_map as $old_order_id => $new_order_id ) {
				$order_items = $source_db->get_results(
					$source_db->prepare(
						"SELECT * FROM {$source_db->prefix}woocommerce_order_items WHERE order_id = %d",
						$old_order_id
					),
					ARRAY_A
				);

				if ( $source_db->last_error ) {
					throw new Exception( 'Error fetching order items: ' . esc_html( $source_db->last_error ) );
				}

				$order_item_map = array(); // Store old -> new order item IDs

				foreach ( $order_items as $item ) {
					$old_item_id = $item['order_item_id'];
					unset( $item['order_item_id'] ); // Remove primary key for re-insertion
					$item['order_id'] = $new_order_id;

					$target_db->insert( $target_db->prefix . 'woocommerce_order_items', $item );

					if ( $target_db->last_error ) {
						throw new Exception( 'Error inserting order item: ' . esc_html( $target_db->last_error ) );
					}

					$new_item_id                    = $target_db->insert_id;
					$order_item_map[ $old_item_id ] = $new_item_id;
				}

				// Order item meta migration with updated item IDs
				foreach ( $order_item_map as $old_item_id => $new_item_id ) {
					$order_item_meta = $source_db->get_results(
						$source_db->prepare(
							"SELECT * FROM {$source_db->prefix}woocommerce_order_itemmeta WHERE order_item_id = %d",
							$old_item_id
						),
						ARRAY_A
					);

					if ( $source_db->last_error ) {
						throw new Exception( 'Error fetching order item meta: ' . esc_html( $source_db->last_error ) );
					}

					foreach ( $order_item_meta as $meta ) {
						unset( $meta['meta_id'] ); // Remove old primary key
						$meta['order_item_id'] = $new_item_id;
						$target_db->insert( $target_db->prefix . 'woocommerce_order_itemmeta', $meta );

						if ( $target_db->last_error ) {
							throw new Exception( 'Error inserting order item meta: ' . esc_html( $target_db->last_error ) );
						}
					}
				}
			}

			// Commit transaction
			$wpdb->query( 'COMMIT' );
			echo esc_html( "Orders for user ID $user_id successfully migrated!" );

		} catch ( Exception $e ) {
			$wpdb->query( 'ROLLBACK' );
			echo esc_html( 'Migration failed: ' . $e->getMessage() );
		}
		die();
	}
);
