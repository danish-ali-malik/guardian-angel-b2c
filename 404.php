<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Guardian_Angel
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="error-404 not-found">
	
		<div class="spotMask"></div>
		<div class="container">
			<header class="page-header">
				
			</header><!-- .page-header -->

			<div class="page-content">
				<h1 class="page-title"><?php esc_html_e('Ope! Looks like That Page Is Lost in The Dark', 'guardian-angel'); ?></h1>
				<p><?php esc_html_e('Probably a good time to browse our hands-free wearable safety lights!', 'guardian-angel'); ?></p>

				<?php
				get_search_form();
				?>

			</div><!-- .page-content -->
		</div>
	
	</section><!-- .error-404 -->

</main><!-- #main -->

<style>
:root {
	--mouse-x: 50%;
	--mouse-y: 50%;
	}
</style>
	
<script>
	// Get a reference to the .spotlight container element.
	const mask = document.querySelector('.spotMask');

	// Add an event to catch mouse movements.
	document.addEventListener('pointermove', (pos) => {
    	// Calculate mouse position in percentages.
    	let x = parseInt( pos.clientX / window.innerWidth * 100 );
    	let y = parseInt( pos.clientY / window.innerHeight * 100 );
  
    	// Update the custom property values on the body.
    	mask.style.setProperty('--mouse-x', x + '%');
    	mask.style.setProperty('--mouse-y', y + '%'); 
	});
</script>

<?php
get_footer();
