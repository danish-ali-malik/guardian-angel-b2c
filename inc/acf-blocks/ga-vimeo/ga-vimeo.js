jQuery(document).ready(function ($) {
	// Initialize Fancybox for each unique video gallery
	function initFancybox() {
	  $("[data-fancybox]").each(function () {
		var galleryGroup = $(this).data("fancybox"); // Get the unique gallery group ID
  
		// Initialize Fancybox for the current gallery group
		Fancybox.bind('[data-fancybox="' + galleryGroup + '"]', {
		  // Fancybox options can be customized here
		  infinite: false,
		  arrows: true,
		  buttons: [
			"zoom",
			"slideShow",
			"fullScreen",
			"download",
			"thumbs",
			"close",
		  ],
		});
	  });
	}
  
	function gaVimeoSlider() {
	  $(".ga-vimeo-block").each(function () {
		const $vimeoSlider = $(this).find(".ga-vimeo-slider");
		const $currentSlide = $(this).find(".current-slide");
		const $totalSlides = $(this).find(".total-slides");
  
		// Destroy slick slider if it's already initialized
		if ($vimeoSlider.hasClass("slick-initialized")) {
		  $vimeoSlider.slick("unslick");
		}
  
		$vimeoSlider.on("init", function (event, slick) {
		  $totalSlides.text(slick.slideCount); // Set total number of slides on init
		});
  
		// Initialize Slick slider
		$vimeoSlider.slick({
		  prevArrow: $(this).find(".custom-prev-arrow"),
		  nextArrow: $(this).find(".custom-next-arrow"),
		  slidesToShow: 5,
		  slidesToScroll: 1,
		  infinite: true,
		  autoplay: true,
		  autoplaySpeed: 3000,
		  arrows: true,
		  dots: false,
		  fade: false,
		  responsive: [
			{
			  breakpoint: 1260,
			  settings: {
				slidesToShow: 2,
			  },
			},
			{
			  breakpoint: 767,
			  settings: {
				slidesToShow: 1,
			  },
			},
		  ],
		});
  
		$vimeoSlider.on(
		  "beforeChange",
		  function (event, slick, currentSlide, nextSlide) {
			$currentSlide.text(nextSlide + 1);
		  }
		);
	  });
	}
  
	// Function to initialize  Slick slider
	function initializeBlock($block) {

	  // Initialize Vimeo Slider
	  if ($block.find(".ga-vimeo-slider").length > 0) {
		gaVimeoSlider();
	  }
	}
  
	// Gutenberg block preview handler
	if (window.acf) {
	  window.acf.addAction(
		"render_block_preview/type=gavimeo",
		function ($block) {
		  initializeBlock($block);

		  //aslo remove the href attribute from the anchor tag with class ga-fancybox-video
		  $block.find(".ga-fancybox-video").removeAttr("href");
		}
	  );
	} else {
	  // Initialize on page load for frontend
	  if ($(".ga-vimeo-slider").length > 0) {
		gaVimeoSlider();
		initFancybox();
	  }
	}
  
	// Handle block re-rendering on editor mode to prevent slider breaking
	$(document).on("ready post-load", function () {
	  if ($(".ga-vimeo-slider").length > 0) {
		gaVimeoSlider();
	  }
	});
  });
  