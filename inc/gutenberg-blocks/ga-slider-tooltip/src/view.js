jQuery(document).ready(function ($) {
	const slidertooltip = document.querySelector("#gaTooltipslider");
	if (slidertooltip) {
		new Carousel(slidertooltip, {
			slidesPerPage: 1,
			Dots: true,
			arrows: true,
		});
	}
});
