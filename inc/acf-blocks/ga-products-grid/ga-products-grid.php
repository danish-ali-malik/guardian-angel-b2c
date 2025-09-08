<?php
/**
 * Block Name: GA Products Grid
 * Acf fields: select_product_category (term_id array), number_of_products (default 3)
 * function ga_schema_product_item( $product_id, $function_class = '', $thumbnail_size = 'medium' ){}
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$new_instance = $block;
$anchor       = ! empty( $new_instance['anchor'] ) ? 'id="' . esc_attr( $new_instance['anchor'] ) . '" ' : '';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = ! empty( $new_instance['className'] ) ? $new_instance['className'] : '';

$products_categories = get_field( 'select_product_category' ); // Array of term IDs
$number_of_products  = get_field( 'number_of_products' );

// Set defaults if fields are not defined
$number_of_products = ! empty( $number_of_products ) ? $number_of_products : 3;

// Convert term IDs to slugs for the `category` argument
$category_slugs = array();
if ( ! empty( $products_categories ) && is_array( $products_categories ) ) {
	foreach ( $products_categories as $term_id ) {
		$gaterm = get_term( $term_id );
		if ( $gaterm && ! is_wp_error( $gaterm ) ) {
			$category_slugs[] = $gaterm->slug;
		}
	}
}

// Prepare query arguments
$args = array(
	'category' => $category_slugs, // Pass slugs instead of IDs
	'limit'    => $number_of_products,
);

// Get products
$products = wc_get_products( $args );

// Debugging output
if ( empty( $products ) ) {
	echo '<p>No products found. Please adjust your filters or add products to the selected categories.</p>';
	return;
}

// Output grid
?>
<div class="ga-quickview-products-grid <?php echo esc_attr( $class_name ); ?>" <?php echo $anchor; ?>>
	<div class="container">
		<div class="quickview-wrapper">
			<?php foreach ( $products as $product ) : ?>
				<?php
				// Custom function to display product item
				echo ga_schema_product_item( $product->get_id(), '', 'medium' );
				?>
			<?php endforeach; ?>
		</div>
	</div>
</div>
