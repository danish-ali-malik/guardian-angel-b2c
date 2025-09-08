jQuery(document).ready(function ($) {
  function initFancybox() {
    // Check if Fancybox is defined
    if (typeof Fancybox === "undefined") {
      console.error("Fancybox library is not loaded");
      return;
    }

    $("[data-fancybox]").each(function () {
      const $element = $(this);
      const galleryGroup = $element.data("fancybox");

      // Only log unique gallery groups
      if (!$element.data("fancybox-initialized")) {
        console.log("Initializing gallery group:", galleryGroup);

        // Unbind existing Fancybox instances to prevent multiple bindings
        Fancybox.unbind(`[data-fancybox="${galleryGroup}"]`);

        // Bind Fancybox with improved configuration
        Fancybox.bind(`[data-fancybox="${galleryGroup}"]`, {
          infinite: false,
          groupAll: true, // Ensure all images in the group are included
          animated: true,
          arrows: true,
          dragToClose: true,
          placeFocusBack: false,
          autoFocus: false,
          trapFocus: false,

          // Buttons configuration
          buttons: [
            "zoom",
            "slideShow",
            "fullScreen",
            "download",
            "thumbs",
            "close",
          ],

          // Detailed toolbar configuration
          toolbar: {
            display: {
              left: ["infobar"],
              middle: [
                "zoomIn",
                "zoomOut",
                "toggle1to1",
                "rotateCCW",
                "rotateCW",
                "flipX",
                "flipY",
              ],
              right: ["slideshow", "thumbs", "close"],
            },
          },

          // Error handling
          on: {
            error: (fancybox, slide, error) => {
              console.error("Fancybox error:", error);
            },
          },
        });

        // Mark as initialized to prevent multiple bindings
        $element.data("fancybox-initialized", true);
      }
    });
  }

  initFancybox();

  const productGalleryWrappers = document.querySelectorAll(
    ".woocommerce-product-gallery__wrapper"
  );
  

  productGalleryWrappers.forEach((wrapper) => {
    const productCarousel = new Carousel(
      wrapper,
      {
        infinite: true,
        Dots: false,
        Navigation: false,
        Thumbs: {
          type: "classic",
          Carousel: {
            slidesPerPage: 1,
            Navigation: true,
            dragFree: true,
            infinite: true,
          },
        },
        on: {
          init: () => {
            setTimeout(() => {
              try {
                const $nextButton = $(".woocommerce-product-gallery .f-carousel__nav .is-next");
                const $prevButton = $(".woocommerce-product-gallery .f-carousel__nav .is-prev");

                // Remove any existing click handlers first
                $nextButton.off('click');
                $prevButton.off('click');

                // if ($nextButton.length) {
                  $nextButton.on("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    productCarousel.slideNext();
                  });
                // }
                
                // if ($prevButton.length) {
                  $prevButton.on("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    productCarousel.slidePrev();
                  });
                // }
              } catch (error) {
                console.error('Error initializing carousel navigation:', error);
              }
            }, 500);
          },
        },
      },
      { Thumbs }
    );
  });

  const singleQuickviewGallery = document.querySelectorAll(
    "#singleQuickviewGallery"
  );

  singleQuickviewGallery.forEach((wrapper) => {
    const singleQuick = new Carousel(
      wrapper,
      {
        infinite: true,
        Dots: false,
        Navigation: false,
        Thumbs: {
          type: "classic",
          Carousel: {
            slidesPerPage: 5,
            Navigation: true,
            dragFree: true,
            infinite: true,
          },
        },
        on: {
          init: () => {
            setTimeout(() => {
              try {
                const $nextButton = $(".quickview-gallery .f-carousel__nav .is-next");
                const $prevButton = $(".quickview-gallery .f-carousel__nav .is-prev");

                // Remove any existing click handlers first
                $nextButton.off('click');
                $prevButton.off('click');

                $nextButton.on("click", function(e) {
                  e.preventDefault();
                  e.stopPropagation();
                  singleQuick.slideNext();
                });
                
                $prevButton.on("click", function(e) {
                  e.preventDefault();
                  e.stopPropagation();
                  singleQuick.slidePrev();
                });
              } catch (error) {
                console.error('Error initializing quickview carousel navigation:', error);
              }
            }, 500);
          },
        },
      },
      { Thumbs }
    );
  });

  const customerStories = document.querySelector(
    ".ga-single-product-customer-stories"
  );
  if (customerStories) {
    new Carousel(customerStories, {
      slidesPerPage: 3,
      Dots: false,
      arrows: true,
    });
  }
});
