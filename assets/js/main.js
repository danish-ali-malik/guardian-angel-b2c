jQuery(document).ready(function ($) {
  
  /* Removed '.mobile-menu' from - $("#masthead, .mobile-menu") - Boone - 2-12-25 --*/
  $(window).on("scroll", function () {
    var $this = $(this),
      lastScrollTop = $this.data("lastScrollTop");

    if ($this.scrollTop() === 0) {
      $("#masthead").removeClass("scrolling-down scrolling-up");
    } else {
      if ($this.scrollTop() > lastScrollTop) {
        $("#masthead")
          .addClass("scrolling-down")
          .removeClass("scrolling-up");
      } else {
        $("#masthead")
          .addClass("scrolling-up")
          .removeClass("scrolling-down");
      }
    }

    $this.data("lastScrollTop", $this.scrollTop());
  });


  // Handle touch events
  $(window).on("touchstart touchend", function () {
    if ($(window).scrollTop() === 0) {
      // Remove classes when reaching the top during touch
      $("#masthead, .mobile-menu").removeClass("scrolling-down scrolling-up");
    }
  });

  //menu toggle
  $(".toggle-icon").click(function (e) {
    e.stopPropagation();
    $(this).toggleClass("active");
    $(this).closest(".toggle-menu").toggleClass("active");
  });

  $(document).on("click", function (e) {
    const $target = $(e.target);
    if (!$target.hasClass("toggle-menu") && !$target.hasClass("toggle-icon")) {
      $(".toggle-menu, .toggle-icon").removeClass("active");
    }
  });

  //prevent event propagation when clicking on .toggle-menu
  $(".toggle-menu").click(function (e) {
    e.stopPropagation();
  });

  // add open class in div when click dropbtn button
  $(".dropbtn").click(function (e) {
    $(this).parent().toggleClass("open");
    $(".dropbtn").not(this).parent().removeClass("open");
  });

  //(window width - container width) divide/ by 2 = padding-left add add it to wrapper  div
  function centerContent(wrapper, container) {
    var windowWidth = $(window).width();
    var containerWidth = $(container).width();
    var padding = (windowWidth - containerWidth) / 2;

    $(wrapper).css("padding-left", padding);
  }

  centerContent(".slider-wrapper", ".products-slider .container");
  centerContent(".ga-vimeo-block", ".vimeo-main .container");

  //resize and center content
  $(window).resize(function () {
    centerContent(".slider-wrapper", ".products-slider .container");
    centerContent(".ga-vimeo-block", ".vimeo-main .container");
  });

  // Change text in button

  $(".wc-block-grid__product-add-to-cart .add_to_cart_button").each(
    function () {
      $(this).text(function (i, text) {
        return "Shop Now";
      });
    }
  );

  // When the add to cart button is clicked
  $("form.cart").on("submit", function () {
    var crossSellIds = [];

    // Get checked cross-sell checkboxes
    $(".cross-sell-checkbox:checked").each(function () {
      var gaProId = $(this).data("ga-pro-id"); // Get the data-ga-pro-id attribute
      if (gaProId) {
        crossSellIds.push(gaProId); // Add to array if not empty
      }
    });

    // Join the array to a comma-separated string
    $("#ga_cross_sell_product").val(crossSellIds.join(","));
  });

  const checkboxes = $(".cross-sell-checkbox");
  checkboxes.on("click", function (e) {
    e.stopPropagation();
  });
  checkboxes.on("change", function () {
    const $this = $(this);
    checkboxes.each(function () {
      if (this === $this[0]) {
        $(this).prop("checked", $this.prop("checked"));
      }
    });

    // Check the input field whose data-ga-pro-id is the same
    const gaProId = $this.data("ga-pro-id");
    if (gaProId) {
      const inputField = $(`input[data-ga-pro-id="${gaProId}"]`);
      if (inputField.length) {
        inputField.prop("checked", $this.prop("checked"));
      }
    }
  });

  //add place holders in input field of .woocommerce-form-login input[type="text"] #username and #password
  $(".woocommerce-form-login input[type='text']#username").attr(
    "placeholder",
    "Username*"
  );
  $(".woocommerce-form-login input[type='password']#password").attr(
    "placeholder",
    "Password*"
  );

  // add slick slider js
  // Slick slider initialization
  $(".ga-cart-upsell-products-wrapper").slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: 2000,
    responsive: [
      {
        breakpoint: 1199,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
    prevArrow:
      '<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/10/left-arrow.png" class="slick-prev" alt="Previous">',
    nextArrow:
      '<img src="https://www.guardianangeldevices.com/wp-content/uploads/2024/10/right-arrow.png" class="slick-next" alt="Next">',
  });

  $(".arrow-up").on("click", function () {
    $('.woocommerce-cart-form button[name="update_cart"]').removeAttr(
      "disabled"
    );
    const input = $(this).parent().find('input[type="number"]');
    input[0].stepUp(); // Increase the number input
  });

  $(".arrow-down").on("click", function () {
    $('.woocommerce-cart-form button[name="update_cart"]').removeAttr(
      "disabled"
    );
    const input = $(this).parent().find('input[type="number"]');
    input[0].stepDown(); // Decrease the number input
  });

  $(".ga-search-page-tabs__tab-link").on("click", function (e) {
    e.preventDefault();
    $(".ga-search-page-tabs__tab-link").removeClass(
      "ga-search-page-tabs__tab-link--active"
    );
    $(this).addClass("ga-search-page-tabs__tab-link--active");
    if ($(this).text() === "Products") {
      $(".ga-all-products-tab").show();
      $(".ga-blogs-tab").hide();
    } else {
      $(".ga-all-products-tab").hide();
      $(".ga-blogs-tab").show();
    }
  });

  //documnet on load if url has /page/2/?s=a page where page number will be dynamic and s value also then show blogs tab
  if (window.location.href.indexOf("/page/") > -1) {
    $(".ga-search-page-tabs__tab-link").removeClass(
      "ga-search-page-tabs__tab-link--active"
    );
    $(".ga-search-page-tabs__tab-link")
      .eq(1)
      .addClass("ga-search-page-tabs__tab-link--active");
    $(".ga-all-products-tab").hide();
    $(".ga-blogs-tab").show();
  }

  // // Quick view popup
  // Function to show the popup and overlay
  function showQuickViewPopup(item) {
    if ($(event.target).hasClass("add_to_cart_button")) {
      return; // Exit if "Add to Cart" button is clicked
    }
    $(item).find(".quick-view-popup, .popup-overlay").show();
  }

  // Function to hide the popup and overlay
  function hideQuickViewPopup(item) {
    $(item).find(".quick-view-popup, .popup-overlay").hide();
  }

  // Handle click on cross-sell or product item
  $(".ga-cross-sell .cross-sell, .ga_product_item").on(
    "click",
    function (event) {
      showQuickViewPopup(this);
    }
  );

  // Handle click on the popup overlay to close the popup
  $(".popup-overlay").on("click", function (event) {
    event.stopPropagation(); // Prevents event bubbling
    hideQuickViewPopup($(this).closest(".cross-sell, .ga_product_item"));
  });

  // Handle click on the close button to close the popup
  $(".quick-view-popup__close").on("click", function (event) {
    event.stopPropagation(); // Prevents event bubbling
    hideQuickViewPopup($(this).closest(".cross-sell, .ga_product_item"));
  });

  // // Prevent propagation of clicks inside the popup except for class quickview-gallery
  // $(".quick-view-popup").on("click", function (e) {
  //   if (!$(e.target).hasClass("quickview-gallery")) {
  //     e.stopPropagation(); // Prevent click events from reaching the document
  //   }
  // });

  $(".ga-search-and-popup .search-submit, .ga-search-and-popup input").click(
    function (e) {
      e.preventDefault();
      $(".ga-search-and-popup .form-container-pop-up").addClass("active");
      $(".form-container-pop-up input.search-field").focus();
    }
  );

  $(".top-bar-search-form .search-icon").click(function () {
    $(".ga-search-and-popup .form-container-pop-up").addClass("active");
  });

  $(".ga-search-and-popup .close-icon").click(function (e) {
    e.preventDefault();
    $(".ga-search-and-popup .form-container-pop-up").removeClass("active");
    $(".form-container-pop-up input.search-field").blur(); 
  });

  $(window).on("load", function () {
    // List of text to match
    const textsToHide = [
      "{wpo_billing_email}",
      "{wpo_billing_phone}",
      "{customer_role}",
    ];

    // Target spans within the specified container
    $(".wc-block-components-address-card__address-section span").each(
      function () {
        const spanText = $(this).text().trim(); // Get the text content of the span
        if (textsToHide.includes(spanText)) {
          $(this).hide(); // Hide the span if it matches
        }
      }
    );
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const accordionHeaders = document.querySelectorAll(".accordion-item-header");
  accordionHeaders.forEach((header) => {
    header.addEventListener("click", function () {
      const isActive = header.classList.contains("active");
      accordionHeaders.forEach((h) => h.classList.remove("active"));
      if (!isActive) {
        header.classList.add("active");
      }
    });
  });
});
