jQuery(document).ready(function ($) {
  function intializedHeroSlider() {
    $(".hero").each(function () {
      let $dataid = $(this).data("id");

      let countSlic_slides = $(this).find(
        ".slider-" + $dataid + " .slider-item"
      ).length;

      var s = $(this).find(".slider-" + $dataid),
        p = $(".hero-progress-bar"),
        d = 3000,
        t = countSlic_slides;

      if (!s.hasClass("slick-initialized")) {
        s.slick({
          dots: !1,
          infinite: !0,
          prevArrow: false,
          nextArrow: false,
          slidesToShow: 1,
          slidesToScroll: 1,
          autoplay: !0,
          autoplaySpeed: d,
          cssEase: "linear",
          pauseOnHover: !1,
          pauseOnFocus: !1,
        });

        s.on("beforeChange", function (e, i, s, n) {
          p.css("width", ((n + 1) / t) * 100 + "%");
        });
        p.css("width", (1 / t) * 100 + "%");
      }
    });
  }

  function ourProductsSlider() {
    $(".products-slider").each(function () {
      const $sliderId = $(this).data("id");
      const $slider = $(this).find(".slider-" + $sliderId);

      const $currentSlide = $(this).find(".current-slide");
      const $totalSlides = $(this).find(".total-slides");

      $slider.on("init", function (event, slick) {
        $currentSlide.text(slick.currentSlide + 1);
        $totalSlides.text(slick.slideCount);
        setItemHeight($slider);
      });

      const settings = {
        autoplay: false,
        autoplaySpeed: 5000,
        arrows: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        prevArrow: $(this).find(".custom-prev-arrow"),
        nextArrow: $(this).find(".custom-next-arrow"),
        dots: false,
        infinite: true,
        responsive: [
          {
            breakpoint: 1124,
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
      };

      if ($(this).hasClass("bothcategorybackground")) {
        settings.slidesToShow = 3;
      } else if ($(this).hasClass("onlycategory")) {
        settings.slidesToShow = 5;
      }

      if (!$slider.hasClass("slick-initialized")) {
        $slider.slick(settings);

        $slider.on(
          "beforeChange",
          function (event, slick, currentSlide, nextSlide) {
            $currentSlide.text(nextSlide + 1);
          }
        );
      }
    });
  }

  function setItemHeight($slider) {
    const $sliderItems = $slider.find(".slider-item");
    let maxHeight = 0;

    $sliderItems.each(function () {
      const itemHeight = $(this).height();
      if (itemHeight > maxHeight) {
        maxHeight = itemHeight;
      }
    });

    $sliderItems.each(function () {
      $(this).height(maxHeight);
    });
  }

  $(window).on("resize", function () {
    $(".products-slider").each(function () {
      const $slider = $(this).find(".slider-" + $(this).data("id"));
      setItemHeight($slider);
      $slider.slick("setPosition");
    });
  });

  function marqueeSlider() {
    $(".trusted-organization").each(function () {
      const $slider = $(this).find(".marquee-slider");

      if (!$slider.hasClass("slick-initialized")) {
        $slider.slick({
          speed: 5000,
          autoplay: true,
          autoplaySpeed: 0,
          cssEase: "linear",
          slidesToShow: 2,
          slidesToScroll: 1,
          infinite: true,
          arrows: false,
          dots: false,
          variableWidth: true,
        });
      }
    });
  }

  function testimonialSlider() {
    $(".testimonials").each(function () {
      const $testimonalSlider = $(this).find(".testimonial-slider");
      const $testimonalCurrentSlide = $(this).find(".current-slide");
      const $testimonalTotalSlides = $(this).find(".total-slides");

      $testimonalSlider.on("init", function (event, slick) {
        $testimonalTotalSlides.text(slick.slideCount); // Set total number of slides on init
      });

      $testimonalSlider.slick({
        prevArrow: $(this).find(".custom-prev-arrow"),
        nextArrow: $(this).find(".custom-next-arrow"),
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: false,
        fade: false,
      });

      $testimonalSlider.on(
        "beforeChange",
        function (event, slick, testimonalCurrentSlide, nextSlide) {
          $testimonalCurrentSlide.text(nextSlide + 1);
        }
      );
    });
  }

  if (window.acf) {
    window.acf.addAction(
      "render_block_preview/type=sliders",
      function ($block) {
        if ($block.find(".hero").length > 0) {
          intializedHeroSlider();
        }

        if ($block.find(".our-products-slider").length > 0) {
          ourProductsSlider();
        }

        if ($block.find(".marquee-slider").length > 0) {
          marqueeSlider();
        }

        if ($block.find(".testimonial-slider").length > 0) {
          testimonialSlider();
        }
      }
    );
  } else {
    if ($(".hero").length > 0) {
      intializedHeroSlider();
    }

    if ($(".our-products-slider").length > 0) {
      ourProductsSlider();
    }

    if ($(".marquee-slider").length > 0) {
      marqueeSlider();
    }

    if ($(".testimonial-slider").length > 0) {
      testimonialSlider();
    }
  }

  function updateHeroBackgrounds() {
    $(".hero").each(function () {
      if ($(window).width() < 768) {
        var mobileImage = $(this).attr("data-mobile-image");
        $(this).css("background-image", "url(" + mobileImage + ")");
      } else {
        var desktopImage = $(this).attr("data-desktop-image");
        $(this).css("background-image", "url(" + desktopImage + ")");
      }
    });
  }

  $(window).on("resize", updateHeroBackgrounds).resize();
});
