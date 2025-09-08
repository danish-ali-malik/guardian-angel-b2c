// This is the JS file for the All Products block.
// It handles the filtering, sorting, search, and load more functionality.
// commented code is notmal code, minified code is at the bottom
// https://www.toptal.com/developers/javascript-minifier

// jQuery(document).ready(function ($) {
//   let ga_no_of_pro_shop = gaAllProducts.ga_no_of_pro_shop;

//   $("#ga-custom-filter-trigger").click(function () {
//     $("#ga-custom-filter").slideToggle();
//   });

//   $(".ga-sort-filter-dropdown .dropdown").on("click", function () {
//     $(this).toggleClass("active");

//     if ($(this).hasClass("active")) {
//       $(this).find(".dropdown-menu").slideDown();
//       $("#ga-custom-filter").slideUp();
//     } else {
//       $(this).find(".dropdown-menu").slideUp();
//     }

//     $(document).on("click", function (e) {
//       if (!$(e.target).closest(".ga-sort-filter-dropdown .dropdown").length) {
//         $(".ga-sort-filter-dropdown .dropdown").removeClass("active");
//         $(".ga-sort-filter-dropdown .dropdown-menu").slideUp();
//       }
//     });

//     $(".ga-sort-filter-dropdown .dropdown-menu a").on("click", function () {
//       $(".ga-sort-filter-dropdown .dropdown-menu a").removeClass("active");
//       $(this).addClass("active");
//       $(".ga-sort-filter-dropdown .dropdown-toggle").html(
//         $(this).text() +
//           '<span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1_209_2182" fill="white"><path d="M12 6L6.34315 11.6569L0.686292 6L6.34315 0.343146L12 6Z" /></mask><path d="M6.34315 11.6569L4.92893 13.0711L6.34315 14.4853L7.75736 13.0711L6.34315 11.6569ZM10.5858 4.58579L4.92893 10.2426L7.75736 13.0711L13.4142 7.41421L10.5858 4.58579ZM7.75736 10.2426L2.10051 4.58579L-0.727922 7.41421L4.92893 13.0711L7.75736 10.2426Z" fill="#231F20" mask="url(#path-1-inside-1_209_2182)" /></svg></span>'
//       );
//     });
//   });

//   $(".product-block .close-icon").click(function () {
//     $(this).closest(".product-block").slideUp();
//   });

//   var page = 1;
//   var loading = false;
//   var totalProducts = $(".ga-all-products-block").data("total-products");
//   var productsPerPage = ga_no_of_pro_shop;

//   if (totalProducts <= productsPerPage) {
//     $("#ga-all-products-load-more").hide();
//   }

//   $('.ga-all-products-filters input[type="checkbox"]').change(function () {
//     page = 1;
//     updateURL();
//     filterProducts();
//   });

//   $(".ga-sort-filter-dropdown .dropdown-item").click(function (e) {
//     e.preventDefault();
//     $(".ga-sort-filter-dropdown .dropdown-item").removeClass("active");
//     $(this).addClass("active");
//     page = 1;
//     updateURL();
//     filterProducts();
//   });

//   $('.ga-product-search input[name="productsearch"]').on(
//     "focusout keypress",
//     function (e) {
//       if (e.type === "focusout" || (e.type === "keypress" && e.which === 13)) {
//         page = 1;
//         updateURL();
//         filterProducts();
//       }
//     }
//   );

//   $("#ga-all-products-load-more").click(function (e) {
//     e.preventDefault();
//     if (!loading) {
//       page++;
//       updateURL();
//       filterProducts(true);
//     }
//   });

//   function applyFiltersFromURL() {
//     var urlParams = new URLSearchParams(window.location.search);

//     if (urlParams.has("colors")) {
//       var colors = urlParams.get("colors").split("-");
//       colors.forEach(function (color) {
//         $(`input[name="colors[]"][value="${color}"]`).prop("checked", true);
//       });
//     }
//     if (urlParams.has("device")) {
//       var devices = urlParams.get("device").split("-");
//       devices.forEach(function (device) {
//         $(`input[name="device[]"][value="${device}"]`).prop("checked", true);
//       });
//     }
//     if (urlParams.has("category")) {
//       var categories = urlParams.get("category").split("-");
//       categories.forEach(function (category) {
//         $(`input[name="category[]"][value="${category}"]`).prop(
//           "checked",
//           true
//         );
//       });
//     }
//     if (urlParams.has("sort")) {
//       var sort = urlParams.get("sort");
//       $(".ga-sort-filter-dropdown .dropdown-item").removeClass("active");
//       $(`#${sort}`).addClass("active");
//     }
//     if (urlParams.has("search")) {
//       var search = urlParams.get("search");
//       $('.ga-product-search input[name="productsearch"]').val(search);
//     }
//     if (urlParams.has("page")) {
//       page = parseInt(urlParams.get("page"), 10) || 1;
//     }
//     if (
//       urlParams.has("colors") ||
//       urlParams.has("device") ||
//       urlParams.has("category") ||
//       urlParams.has("sort") ||
//       urlParams.has("search")
//     ) {
//     $(".ga-all-product-clear-filters").show();
//     }
//   }

//   function updateURL() {
//     var colors = $('input[name="colors[]"]:checked')
//       .map(function () {
//         return this.value;
//       })
//       .get()
//       .join("-");
//     var device = $('input[name="device[]"]:checked')
//       .map(function () {
//         return this.value;
//       })
//       .get()
//       .join("-");
//     var category = $('input[name="category[]"]:checked')
//       .map(function () {
//         return this.value;
//       })
//       .get()
//       .join("-");
//     var sort = $(".ga-sort-filter-dropdown .dropdown-item.active").attr("id");
//     var search = $('.ga-product-search input[name="productsearch"]').val();

//     var urlParams = new URLSearchParams();
//     if (colors) urlParams.set("colors", colors);
//     if (device) urlParams.set("device", device);
//     if (category) urlParams.set("category", category);
//     if (sort) urlParams.set("sort", sort);
//     if (search) urlParams.set("search", search);
//     urlParams.set("page", page);

//     var newUrl = window.location.pathname + "?" + urlParams.toString();
//     window.history.replaceState(null, "", newUrl);
//   }

//   function filterProducts(loadMore = false) {
//     var colors = [];
//     var device = [];
//     var category = [];
//     var sort = $(".ga-sort-filter-dropdown .dropdown-item.active").attr("id");
//     var search = $('.ga-product-search input[name="productsearch"]').val();

//     var urlParams = new URLSearchParams(window.location.search);
//     var s = urlParams.get("s");
//     if (s) {
//       search = s;
//     }

//     $(".ga-all-product-clear-filters").show();

//     $('input[name="colors[]"]:checked').each(function () {
//       colors.push($(this).val());
//     });

//     $('input[name="device[]"]:checked').each(function () {
//       device.push($(this).val());
//     });

//     $('input[name="category[]"]:checked').each(function () {
//       category.push($(this).val());
//     });

//     var filterKey = generateFilterKey(
//       colors,
//       device,
//       category,
//       sort,
//       search,
//       page
//     );

//     if (sessionStorage.getItem(filterKey)) {
//       var cachedData = JSON.parse(sessionStorage.getItem(filterKey));
//       renderProducts(cachedData, loadMore);
//     } else {
//       loading = true;

//       $.ajax({
//         url: gaAllProducts.ajax_url,
//         type: "POST",
//         data: {
//           action: "ga_all_products_filter",
//           colors: colors,
//           device: device,
//           category: category,
//           sort: sort,
//           search: search,
//           page: page,
//         },
//         success: function (response) {
//           var data = JSON.parse(response);
//           sessionStorage.setItem(filterKey, JSON.stringify(data));
//           renderProducts(data, loadMore);
//         },
//         error: function (xhr, status, error) {
//           console.log("AJAX Error: " + status + error);
//           loading = false;
//         },
//       });
//     }
//   }
//   function generateFilterKey(colors, device, category, sort, search, page) {
//     return (
//       "filter_" +
//       colors.join(",") +
//       "_" +
//       device.join(",") +
//       "_" +
//       category.join(",") +
//       "_" +
//       sort +
//       "_" +
//       search +
//       "_page_" +
//       page
//     );
//   }
//   function renderProducts(data, loadMore) {
//     if (loadMore) {
//       $(".product-wrapper").append(data.html);
//     } else {
//       $(".product-wrapper").html(data.html);
//     }
//     loading = false;
//     totalProducts = data.total;
//     var displayedProducts = $(".product-item").length;
//     if (displayedProducts >= totalProducts) {
//       $("#ga-all-products-load-more").hide();
//     } else {
//       $("#ga-all-products-load-more").show();
//     }
//   }

//   $(".ga-all-product-clear-filters").click(function () {
//     $('.ga-all-products-filters input[type="checkbox"]').prop("checked", false);
//     $(".ga-sort-filter-dropdown .dropdown-item").removeClass("active");
//     $('.ga-product-search input[name="productsearch"]').val("");
//     page = 1;
//     updateURL();
//     filterProducts();
//     $(".ga-all-product-clear-filters").hide();
//   });
//   applyFiltersFromURL();
// });

jQuery(document).ready(function(t){let e=gaAllProducts.ga_no_of_pro_shop;t("#ga-custom-filter-trigger").click(function(){t("#ga-custom-filter").slideToggle()}),t(".ga-sort-filter-dropdown .dropdown").on("click",function(){t(this).toggleClass("active"),t(this).hasClass("active")?(t(this).find(".dropdown-menu").slideDown(),t("#ga-custom-filter").slideUp()):t(this).find(".dropdown-menu").slideUp(),t(document).on("click",function(e){t(e.target).closest(".ga-sort-filter-dropdown .dropdown").length||(t(".ga-sort-filter-dropdown .dropdown").removeClass("active"),t(".ga-sort-filter-dropdown .dropdown-menu").slideUp())}),t(".ga-sort-filter-dropdown .dropdown-menu a").on("click",function(){t(".ga-sort-filter-dropdown .dropdown-menu a").removeClass("active"),t(this).addClass("active"),t(".ga-sort-filter-dropdown .dropdown-toggle").html(t(this).text()+'<span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1_209_2182" fill="white"><path d="M12 6L6.34315 11.6569L0.686292 6L6.34315 0.343146L12 6Z" /></mask><path d="M6.34315 11.6569L4.92893 13.0711L6.34315 14.4853L7.75736 13.0711L6.34315 11.6569ZM10.5858 4.58579L4.92893 10.2426L7.75736 13.0711L13.4142 7.41421L10.5858 4.58579ZM7.75736 10.2426L2.10051 4.58579L-0.727922 7.41421L4.92893 13.0711L7.75736 10.2426Z" fill="#231F20" mask="url(#path-1-inside-1_209_2182)" /></svg></span>')})}),t(".product-block .close-icon").click(function(){t(this).closest(".product-block").slideUp()});var o=1,a=!1,r=t(".ga-all-products-block").data("total-products");function c(){var e=t('input[name="colors[]"]:checked').map(function(){return this.value}).get().join("-"),a=t('input[name="device[]"]:checked').map(function(){return this.value}).get().join("-"),r=t('input[name="category[]"]:checked').map(function(){return this.value}).get().join("-"),c=t(".ga-sort-filter-dropdown .dropdown-item.active").attr("id"),i=t('.ga-product-search input[name="productsearch"]').val(),s=new URLSearchParams;e&&s.set("colors",e),a&&s.set("device",a),r&&s.set("category",r),c&&s.set("sort",c),i&&s.set("search",i),s.set("page",o);var n=window.location.pathname+"?"+s.toString();window.history.replaceState(null,"",n)}function i(e=!1){var r,c,i,n,l,d,p=[],u=[],h=[],g=t(".ga-sort-filter-dropdown .dropdown-item.active").attr("id"),f=t('.ga-product-search input[name="productsearch"]').val(),_=new URLSearchParams(window.location.search).get("s");_&&(f=_),t(".ga-all-product-clear-filters").show(),t('input[name="colors[]"]:checked').each(function(){p.push(t(this).val())}),t('input[name="device[]"]:checked').each(function(){u.push(t(this).val())}),t('input[name="category[]"]:checked').each(function(){h.push(t(this).val())});var m=(r=p,c=u,i=h,n=g,l=f,d=o,"filter_"+r.join(",")+"_"+c.join(",")+"_"+i.join(",")+"_"+n+"_"+l+"_page_"+d);sessionStorage.getItem(m)?s(JSON.parse(sessionStorage.getItem(m)),e):(a=!0,t.ajax({url:gaAllProducts.ajax_url,type:"POST",data:{action:"ga_all_products_filter",colors:p,device:u,category:h,sort:g,search:f,page:o},success:function(t){var o=JSON.parse(t);sessionStorage.setItem(m,JSON.stringify(o)),s(o,e)},error:function(t,e,o){console.log("AJAX Error: "+e+o),a=!1}}))}function s(e,o){o?t(".product-wrapper").append(e.html):t(".product-wrapper").html(e.html),a=!1,r=e.total,t(".product-item").length>=r?t("#ga-all-products-load-more").hide():t("#ga-all-products-load-more").show()}r<=e&&t("#ga-all-products-load-more").hide(),t('.ga-all-products-filters input[type="checkbox"]').change(function(){o=1,c(),i()}),t(".ga-sort-filter-dropdown .dropdown-item").click(function(e){e.preventDefault(),t(".ga-sort-filter-dropdown .dropdown-item").removeClass("active"),t(this).addClass("active"),o=1,c(),i()}),t('.ga-product-search input[name="productsearch"]').on("focusout keypress",function(t){("focusout"===t.type||"keypress"===t.type&&13===t.which)&&(o=1,c(),i())}),t("#ga-all-products-load-more").click(function(t){t.preventDefault(),a||(o++,c(),i(!0))}),t(".ga-all-product-clear-filters").click(function(){t('.ga-all-products-filters input[type="checkbox"]').prop("checked",!1),t(".ga-sort-filter-dropdown .dropdown-item").removeClass("active"),t('.ga-product-search input[name="productsearch"]').val(""),o=1,c(),i(),t(".ga-all-product-clear-filters").hide()}),function e(){var a=new URLSearchParams(window.location.search);if(a.has("colors")&&a.get("colors").split("-").forEach(function(e){t(`input[name="colors[]"][value="${e}"]`).prop("checked",!0)}),a.has("device")&&a.get("device").split("-").forEach(function(e){t(`input[name="device[]"][value="${e}"]`).prop("checked",!0)}),a.has("category")&&a.get("category").split("-").forEach(function(e){t(`input[name="category[]"][value="${e}"]`).prop("checked",!0)}),a.has("sort")){var r=a.get("sort");t(".ga-sort-filter-dropdown .dropdown-item").removeClass("active"),t(`#${r}`).addClass("active")}if(a.has("search")){var c=a.get("search");t('.ga-product-search input[name="productsearch"]').val(c)}a.has("page")&&(o=parseInt(a.get("page"),10)||1),(a.has("colors")||a.has("device")||a.has("category")||a.has("sort")||a.has("search"))&&t(".ga-all-product-clear-filters").show()}()});