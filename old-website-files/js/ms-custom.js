jQuery( document ).ready(function() {


  const copiedUrl = new ClipboardJS('.ms-share-link-copy');

  copiedUrl.on('success', function(e) {
    console.info('Action:', e.action);
    console.info('Text:', e.text);
    console.info('Trigger:', e.trigger);
  });
  function msUpdateShareUrl( url ){

    if( url ){
      jQuery('.composite-modern-layout #ms-share-popup .ms-share-link, .composite-grouped-layout #ms-share-popup .ms-share-link').html('').html(url);
      const title = jQuery('.composite-modern-layout .product_title, .composite-grouped-layout .product_title').html();
      const fbShare = "https://www.facebook.com/sharer.php?u="+url;
      const twitterShare = "https://twitter.com/share?text="+title+"&url="+url;
      jQuery('.composite-modern-layout #ms-share-popup .ms-share-url-icons .ms-fb-icon, .composite-grouped-layout #ms-share-popup .ms-share-url-icons .ms-fb-icon').attr('href', fbShare );
      jQuery('.composite-modern-layout #ms-share-popup .ms-share-url-icons .ms-twitter-icon, .composite-grouped-layout #ms-share-popup .ms-share-url-icons .ms-twitter-icon').attr('href', twitterShare );
    }

  }

  /**
   * Update the floating section
   */
  function msUpdateFloatingSection() {
    setTimeout(function(){
    const compositePrice = jQuery('body.composite-grouped-layout .composite_wrap .composite_price').html();
    if( compositePrice ){
      jQuery('body.composite-grouped-layout .ms-floating-add-to-cart .composite_price').html('').html(compositePrice);
      const priceText = jQuery('body.composite-grouped-layout .composite_wrap .composite_price .woocommerce-Price-amount.amount:last').text();
      // Remove the dollar symbol and decimal point
      const cleanPrice = priceText.replace('$', '').replace('.', '');
      // Convert the cleanPrice to an integer
      const cleanPriceInt = parseInt(cleanPrice, 10);

      // Check if cleanPriceInt is greater than zero
      if (cleanPriceInt > 0) {
        jQuery('body.composite-grouped-layout .ms-floating-add-to-cart .ms-add-to-cart').removeClass('disabled');
        const klarnaPrice = '<klarna-placement data-key="credit-promotion-auto-size" data-locale="en-US" data-purchase-amount="'+cleanPrice+'"></klarna-placement>';
        jQuery('body.composite-grouped-layout .ms-floating-klarna p').html('').html(klarnaPrice);
        // Refresh Klarna placements
        if (window.Klarna && window.Klarna.OnsiteMessaging) {
          window.Klarna.OnsiteMessaging.refresh();
        }
      } else {
        jQuery('body.composite-grouped-layout .ms-floating-add-to-cart .ms-add-to-cart').addClass('disabled');
      }


    }
    }, 2000);
  }

  // Update floating selected items
  msUpdateFloatingSection();

  // create the hidden field to store the component selection order
  jQuery('.single.grouped-layout').append('<input type="hidden" id="ms-component-selection-order" value="" />');
  /**
   * Init the gallery for the product page
   */
  function initGallery(){
    // var nquery = jQuery;
    var slideWrapper = nquery('.nickx-slider-for');
    var slider_autoplay = (wc_prd_vid_slider_setting.nickx_sliderautoplay == 'yes') ? true : false;
    var infinitescroll = (wc_prd_vid_slider_setting.nickx_arrowinfinite =='yes') ? true : false;
    var slider_arrow = (wc_prd_vid_slider_setting.nickx_arrowdisable =='yes') ? true : false;
    var thumb_arrow = (wc_prd_vid_slider_setting.nickx_arrow_thumb =='yes') ? true : false;
    var sliderfade = (wc_prd_vid_slider_setting.nickx_sliderfade =='yes') ? true : false;
    var nickx_rtl = (wc_prd_vid_slider_setting.nickx_rtl =='1') ? true : false;
    var nickx_swipe = (wc_prd_vid_slider_setting.nickx_swipe == 'yes') ? true : false;
    var adaptiveHeight = (wc_prd_vid_slider_setting.nickx_adaptive_height == 'yes') ? true : false;
    if(wc_prd_vid_slider_setting.nickx_show_lightbox != 'yes'){
      nquery('a.nickx-popup').remove();
    }
    var slide_count = nquery('.images.nickx_product_images_with_video .zoom, .images.nickx_product_images_with_video .tc_video_slide').length;
    var sliderlayout = (slide_count > 1 || wc_prd_vid_slider_setting.nickx_hide_thumbnail != 'yes') ? wc_prd_vid_slider_setting.nickx_slider_layout : 'horizontal';
    var verticalslider = (sliderlayout != 'horizontal' && sliderlayout!='') ? true : false;
    var isMobile = true;
    var mobilevertical = false;
    if(verticalslider && wc_prd_vid_slider_setting.nickx_slider_responsive != 'yes'){
      mobilevertical = true;
      isMobile = false;
    }
    slideWrapper.nslick({
      fade: sliderfade,
      dots : false,
      autoplay : slider_autoplay,
      arrows: slider_arrow,
      slidesToScroll:1,
      slidesToShow:1,
      adaptiveHeight:adaptiveHeight,
      infinite:infinitescroll,
      rtl: nickx_rtl,
      swipe: nickx_swipe,
      asNavFor: (wc_prd_vid_slider_setting.nickx_hide_thumbnails != 'yes') ? '.nickx-slider-nav': false,
      prevArrow: '<i class="btn-prev dashicons dashicons-arrow-left-alt2"></i>',
      nextArrow: '<i class="btn-next dashicons dashicons-arrow-right-alt2"></i>',
      // verticalSwiping: true,
    }).init(function(e){
      nquery('.images.nickx_product_images_with_video').removeClass('loading');
      nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-o_zoom-image',nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-zoom-image'));
      nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-o_src',nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('src'));
      nquery('.nslick-slide.wp-post-image-thumb img').attr( 'data-o_src', nquery('.nslick-slide.wp-post-image-thumb img').attr('src'));
      if(nquery('.nslick-slide.wp-post-image-thumb img').attr('srcset')){
        nquery('.nslick-slide.wp-post-image-thumb img').attr( 'data-o_srcset', nquery('.nslick-slide.wp-post-image-thumb img').attr('srcset'));
      }
      if(nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('srcset')){
        nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr( 'data-o_srcset', nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('srcset'));
      }
      setIframeHeight();
      set_nickx_popup_trigger();
    });
    if(wc_prd_vid_slider_setting.nickx_hide_thumbnails != 'yes'){
      nquery('.nickx-slider-nav').nslick({
        dots: false,
        arrows: thumb_arrow,lazyLoad: 'ondemand',
        centerMode: false,
        focusOnSelect: true,
        rtl: nickx_rtl,
        vertical:verticalslider,
        infinite:infinitescroll,
        slidesToShow: parseInt(wc_prd_vid_slider_setting.nickx_thumbnails_to_show),
        slidesToScroll: 1,
        prevArrow: '<i class="btn-prev thumb_arrow dashicons dashicons-arrow-left-alt2"></i>',
        nextArrow: '<i class="btn-next thumb_arrow dashicons dashicons-arrow-right-alt2"></i>',
        asNavFor: '.nickx-slider-for',
        responsive: [{
          breakpoint: 767,
          settings: {
            vertical: mobilevertical,
            isMobile: isMobile
          }
        }]
      }).init(function(e){
        nquery('.product_video_img').css({'height':nquery('.product_thumbnail_item').height(),'width':nquery('.product_thumbnail_item').width()});
        if(nquery('#nickx-gallery .nslick-list.draggable .nslick-track > li').length <= wc_prd_vid_slider_setting.nickx_thumbnails_to_show) {
          nquery('#nickx-gallery .nslick-list.draggable .nslick-track').addClass('techno_stop_slide');
        }
      });
    }
    const post_thumb_index = nquery('.nslick-slide .wp-post-image').parent('.nslick-slide').attr('data-nslick-index');
    nquery(".nickx-slider-for").on("beforeChange", function (event, nslick, currentSlide, nextSlide){
      set_nickx_popup_trigger();
      if(wc_prd_vid_slider_setting.nickx_show_zoom != 'off'){
        if(wc_prd_vid_slider_setting.nickx_show_zoom == 'yes' || nquery(window).width() < 768){
          nquery('.nickx-slider-for .nslick-slide').zoom({magnify:wc_prd_vid_slider_setting.nickx_zoomlevel});
        } else {
          var img = nquery(nslick.$slides[nextSlide]).find("img");
          nquery('.zoomWindowContainer,.zoomContainer').remove();
          nquery(img).elevateZoom({zoomType:wc_prd_vid_slider_setting.nickx_show_zoom, cursor:"crosshair", borderSize:1, scrollZoom:1,zoomLevel:wc_prd_vid_slider_setting.nickx_zoomlevel, zoomWindowHeight: 550, zoomWindowWidth:550, zoomWindowOffetx: 10});
        }
      }
      if(nquery(nslick.$slides[currentSlide]).find('.product_video_iframe').length > 0){
        nquery('.product_video_iframe').show();
        playPauseVideo('pause');
      }
    });
    if( nquery('.product_video_iframe').length > 0 && nquery(window).width() < 768 ){
      var overlayDiv = '<div class="overlay-div" style="position:absolute; background-color:transparent">';
      var iframe = nquery('.product_video_iframe');
      iframe.parent().append(nquery(overlayDiv).css({
        'top':iframe.offset().top,
        'left':iframe.offset().left,
        "width":iframe.width()+"px",
        "height":iframe.height()+"px"
      }));
      nquery('.overlay-div').on('click touchstart', function(){ nquery(this).hide(); });
      nquery(document).on('click touchstart', function(event){
        if(nquery(event.target).attr("class") != 'overlay-div' && nquery(event.target).attr("class") != 'product_video_iframe')nquery('.overlay-div').css({display:''});
      });
      nquery('.overlay-div').touchwipe({
        wipeLeft: function() { slideWrapper.nslick('nslickNext'); },
        wipeRight: function() { slideWrapper.nslick('nslickPrev'); },
        min_move_x: 30,
        min_move_y: 30,
        preventDefaultEvents: true
      });
    }
    nquery(".nickx-slider-for").on("afterChange", function (slide, index){
      set_nickx_popup_trigger();
      if(wc_prd_vid_slider_setting.nickx_show_zoom == 'lens'){
        nquery('.zoomContainer').css({'overflow': 'hidden'});
      }
      if(wc_prd_vid_slider_setting.nickx_lic && wc_prd_vid_slider_setting.nickx_videoloop == 'yes'){
        if(nquery('.tc_video_slide.nslick-current.nslick-active').length > 0){
          nquery('.product_video_iframe').show();
          playPauseVideo('play');
        }
      }
    });
    if(sliderlayout=='left'){
      nquery(".slider.nickx-slider-for").addClass("vertical-img-left");
    } else if(sliderlayout=='right'){
      nquery(".slider.nickx-slider-for").addClass("vertical-img-right");
    } else {
      nquery(".slider.nickx-slider-for").removeClass('vertical-img-left').removeClass('vertical-img-right');
    }
    if(wc_prd_vid_slider_setting.nickx_arrowcolor!=''){
      nquery(".btn-prev, .btn-next").css("color",wc_prd_vid_slider_setting.nickx_arrowcolor);
    }
    if(wc_prd_vid_slider_setting.nickx_arrowbgcolor!=''){
      nquery(".btn-prev, .btn-next").css("background",wc_prd_vid_slider_setting.nickx_arrowbgcolor);
    }
    if(wc_prd_vid_slider_setting.nickx_show_zoom != 'off')
    {
      if(wc_prd_vid_slider_setting.nickx_show_zoom == 'yes' || nquery(window).width() < 768) {
        nquery('.nickx-slider-for .nslick-slide').zoom({magnify:wc_prd_vid_slider_setting.nickx_zoomlevel});
      } else {
        nquery('.nickx-slider-for .btn-prev, .nickx-slider-for .btn-next').css({ opacity: 1, margin: '0px' });
        nquery(".slider.nickx-slider-for .nslick-current img").elevateZoom({zoomType:wc_prd_vid_slider_setting.nickx_show_zoom,cursor: "crosshair",borderSize: 1, scrollZoom:1,zoomLevel:wc_prd_vid_slider_setting.nickx_zoomlevel, zoomWindowHeight: 550, zoomWindowWidth:550, zoomWindowOffetx: 10});
      }
    }
    nquery(document).on('reset_image',function(e){
      if( slide_count > 1 && nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-o_src') != nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('src')){
        nquery('.nickx-slider-for').nslick('nslickGoTo', post_thumb_index);
      }
      nickx_variations_image_reset();
      window.setTimeout(function() {
        if(wc_prd_vid_slider_setting.nickx_show_zoom != 'off') {
          if(wc_prd_vid_slider_setting.nickx_show_zoom == 'yes' || nquery(window).width() < 768){
            nquery('.nickx-slider-for .nslick-track .nslick-current').zoom({magnify:wc_prd_vid_slider_setting.nickx_zoomlevel});
          } else {
            nquery('.nickx-slider-for .btn-prev, .nickx-slider-for .btn-next').css({ opacity: 1, margin: '0px' });
            nquery(".slider.nickx-slider-for .nslick-current img").elevateZoom({zoomType:wc_prd_vid_slider_setting.nickx_show_zoom,cursor: "crosshair",borderSize: 1, scrollZoom:1,zoomLevel:wc_prd_vid_slider_setting.nickx_zoomlevel, zoomWindowHeight: 550, zoomWindowWidth:550, zoomWindowOffetx: 10});
          }
        }
      },20);
    });
    nquery(document).on('found_variation', function(event,variation) {
      if ( variation && variation.image && variation.image.src && variation.image.src.length > 1 && variation.image.full_src != nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-o_zoom-image')) {
        nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('src',variation.image.src);
        nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-zoom-image',variation.image.full_src);
        nquery('.zoom.nslick-slide.woocommerce-product-gallery__image:not(.nslick-cloned) span.nickx-popup').attr('href',variation.image.full_src);
        nquery('.nslick-slide.wp-post-image-thumb img').attr( 'src', variation.image.gallery_thumbnail_src );
        if(variation.image.srcset){
          nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr( 'srcset', variation.image.srcset );
          nquery('.nslick-slide.wp-post-image-thumb img').removeAttr( 'srcset' );
        }
      } else {
        nickx_variations_image_reset();
      }
      if ( ( slide_count > 1 || wc_prd_vid_slider_setting.nickx_hide_thumbnail != 'yes' ) && variation.image.full_src != nquery('.zoom.nslick-slide:not(.nslick-cloned) .wp-post-image').attr('data-o_zoom-image')) {
        nquery('.nickx-slider-for').nslick('nslickGoTo', post_thumb_index);
      }
      window.setTimeout(function() {
        if(wc_prd_vid_slider_setting.nickx_show_zoom != 'off') {
          if(wc_prd_vid_slider_setting.nickx_show_zoom == 'yes' || nquery(window).width() < 768) {
            nquery('.nickx-slider-for .nslick-track .nslick-current').zoom({magnify:wc_prd_vid_slider_setting.nickx_zoomlevel});
          } else {
            nquery('.nickx-slider-for .btn-prev, .nickx-slider-for .btn-next').css({ opacity: 1, margin: '0px' });
            nquery(".slider.nickx-slider-for .nslick-current img").elevateZoom({zoomType:wc_prd_vid_slider_setting.nickx_show_zoom,cursor: "crosshair",borderSize: 1, scrollZoom:1,zoomLevel:wc_prd_vid_slider_setting.nickx_zoomlevel, zoomWindowHeight: 550, zoomWindowWidth:550, zoomWindowOffetx: 10});
          }
        }
      },20);
    });
    if(wc_prd_vid_slider_setting.nickx_show_lightbox == 'yes'){
      if(nquery('.nslick-cloned .nickx-popup').remove()){
        nquery('[data-nfancybox="product-gallery"]').nfancybox({slideShow  : true,fullScreen : true,transitionEffect: "slide",arrows: true,thumbs : false,infobar : true});
      }
    }

      nquery('.nickx-slider-nav').nslick({
        dots: false,
        arrows: thumb_arrow,lazyLoad: 'ondemand',
        centerMode: false,
        focusOnSelect: true,
        rtl: nickx_rtl,
        vertical:verticalslider,
        infinite:infinitescroll,
        slidesToShow: parseInt(wc_prd_vid_slider_setting.nickx_thumbnails_to_show),
        slidesToScroll: 1,
        prevArrow: '<i class="btn-prev thumb_arrow dashicons dashicons-arrow-left-alt2"></i>',
        nextArrow: '<i class="btn-next thumb_arrow dashicons dashicons-arrow-right-alt2"></i>',
        asNavFor: '.nickx-slider-for',
        responsive: [{
          breakpoint: 767,
          settings: {
            vertical: mobilevertical,
            isMobile: isMobile
          }
        }]
      }).init(function(e){
        nquery('.product_video_img').css({'height':nquery('.product_thumbnail_item').height(),'width':nquery('.product_thumbnail_item').width()});
        if(nquery('#nickx-gallery .nslick-list.draggable .nslick-track > li').length <= wc_prd_vid_slider_setting.nickx_thumbnails_to_show) {
          nquery('#nickx-gallery .nslick-list.draggable .nslick-track').addClass('techno_stop_slide');
        }
      });

  }

  /**
   * Update gallery for grouped layout
   *
   * @param data
   */
  function updateGallery( data ){

    if( data ){
      const productId = data.product_id;
      const componentID = data.component_id;
      jQuery(".composite_form").unblock();
      jQuery(".product.type-product:first").block({
        message: null,
        overlayCSS: {
          background: "#fff",
          opacity: 0.6
        }
      });
      jQuery.ajax({
        url: custom_ob.ajaxurl,
        type: 'post',
        data: data,
        success: function(response) {
          jQuery(".product.type-product:first").unblock();

          if (response.success) {
            const mainslider = response.data[0];
            const carousel = response.data[1];
            const html = jQuery(mainslider).find('.nickx-slider-for').html();
            let full_html = '<div id="ms-gallery-'+productId+'" class="images nickx_product_images_with_video loading show_lightbox"><div class="slider nickx-slider-for">' + html + '</div>' + carousel + '</div>';
            jQuery('.product.type-product:first .nickx_product_images_with_video').remove();
            jQuery('.product.type-product:first').prepend(full_html);

            if( componentID ) {
              // Get the current value of the hidden input field and parse it to an object
              const currentData = jQuery('#ms-component-selection-order').val();
              let currentObj = currentData ? JSON.parse(currentData) : {};

              // Update the object with the new componentID and productId
              currentObj[componentID] = productId;

              // Update the hidden input field with the new JSON string
              jQuery('#ms-component-selection-order').val(JSON.stringify(currentObj));
            }

            initGallery();
          }
          else {
            console.log(response.data);
          }

        }
      });
    }
  }

  /**
   * Ge the latest added product ID to component selection order hidden field
   *
   * @return {*}
   */
  function getLatestProductId() {
    // Get the current value of the hidden input field and parse it to an object
    const currentData = jQuery('#ms-component-selection-order').val();
    const currentObj = currentData ? JSON.parse(currentData) : {};

    // Get the latest added component ID (assuming it's the last added to the object)
    const latestComponentID = Object.keys(currentObj).pop();

    // Get the latest added product ID
    const latestProductId = currentObj[latestComponentID];

    return latestProductId;
  }

  /**
   * Remove a component ID from the component selection order hidden field
   *
   * @param componentIDToRemove
   */
  function removeComponentFromSelection(componentIDToRemove) {
    // Get the current value of the hidden input field and parse it to an object
    const currentData = jQuery('#ms-component-selection-order').val();
    let currentObj = currentData ? JSON.parse(currentData) : {};

    // Remove the component ID from the object
    delete currentObj[componentIDToRemove];

    // Update the hidden input field with the new JSON string
    jQuery('#ms-component-selection-order').val(JSON.stringify(currentObj));
  }


  const html = jQuery('.composite-modern-layout .ms-share-button-holder, .composite-grouped-layout .ms-share-button-holder').html();
  jQuery(html).insertAfter(".composite-modern-layout .product .summary, .composite-grouped-layout .product .summary").show();
  let url = window.location.href;
  msUpdateShareUrl(url);

  function buildURL( data ){

    if( data ){
      jQuery.ajax({
        url: custom_ob.ajaxurl,
        type: 'post',
        data: data,
        dataType: 'json',
        success: function(response) {
          if (response.success) {
              if( response.data ){
                let encodedURI = encodeURIComponent(response.data)
                msUpdateShareUrl(encodedURI);
                window.history.pushState("", "", response.data);
              }
          }
          else {
            console.log(response.data);
          }

        }
      });
    }
  }

  const counted = jQuery(".composite-modern-layout #ms-product-url, .composite-grouped-layout #ms-product-url").data('counted');
  // Erik modified 8/23/2022
  if(counted == 0){
    jQuery(".ms-tab-title-wrap .ms-tb-counter-no").html('').html(counted);

    // Page Inititalize to fix What's Included from not loading on page start
    setTimeout(function() {
    // Thing to do
    page_load_whats_included()
      /console.log("Loading ET ...whats included ... items and count!");
    },1500);




  }else{
      //console.log('running ELSE counted and counter ...' + counted);
  }

  // Erik Function to load in what's included when vanilla URL is being used
  function page_load_whats_included(){

      const element = jQuery(".ms-tab-title-wrap .ms-tb-counter-no");


      let counter = 0;
        // The .each() method is unnecessary here:
        jQuery( ".single-modern-layout .component_options_select" ).each(function() {

        let imgSrc = jQuery(this).find(':selected').data('img');
        let defaultImg = jQuery("#cml-default-img").val();
        let componentID = jQuery(this).find(':selected').data('component-id');
        //åconsole.log(this);

        //console.log('component-ID --->' + componentID + jQuery(this).val());
        //console.log(jQuery(this).find(':selected').data());
        //console.log(jQuery(this).find(':selected'));
        let componentType = jQuery(this).find(':selected').data('component-type');
        let description = jQuery(this).find(':selected').data('short-desc');
        let optionalBundle = jQuery(this).find(':selected').data('optional-bundle');
        const id = jQuery(this).val();
        let title = jQuery(this).find(':selected').text();

        let html = '<div class="ms-accordion" id="ms-accordion">\n' +
              '                        <div class="ms-ac-label"><div class="ms-ac-title-content">\n' +
              '                                <img src="'+imgSrc+'" />\n' +
              '                                <div class="ms-acc-title">\n' +
              '                                    <span class="ms-acc-comp-title">'+componentType+'</span>\n' +
              '                                    <span class="ms-acc-comp-label">'+title+'</span>\n' +
              '                                </div>\n' +
              '                                <span class="ms-acc-arrow"></span>\n' +
              '                            </div>\n' +
              '                        </div>\n' +
              '                        <div class="ms-acc-content">\n' +
              '                            '+description+'' +
              '                        </div>\n' +
              '                    </div>';

              //updateCounter('increment');




          if(imgSrc != ''){
            element.html('').html(counter);
            //console.log('imgSrc !=.  count_length = ');
            jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html(html).addClass('active');
            counter ++;
          }


        });
        //console.log('count-->' + counter);
        jQuery(".ms-tab-title-wrap .ms-tb-counter-no").html('').html(counter);
  }


  /**
   * Make add product images to selectbox options
   * @param state
   * @return {*|jQuery|HTMLElement}
   */
  function formatState (state) {
    if (!state.id) {

      let $state = jQuery(
          '<div class="ms-empty-option" style="display:none;">'+state.text+'</div>'
      );
      return $state;

    }
    let imgURL = jQuery(state.element).data('img');

    if( !imgURL ){
      return state.text;
    }

    let shorDesc = jQuery(state.element).data('shortDesc');

    let inStock = jQuery(state.element).data('in-stock');
    let instockClass = inStock == 'yes' ? 'ms-in-stock' : 'ms-out-stock';

    let $state = jQuery(
        '<div class="ms-option-holder '+instockClass+'"><div class="ms-img-icon-wrap"> <div class="ms-img-icon-overlay"><span class="dashicons dashicons-saved"></span></div> <img class="ms-select-icon" src="'+imgURL+'" /></div><div class="ms-select-content-wrap"> <div class="ms-title"> <span class="ms-title-wrap"> ' + state.text + '</span></div><div class="ms-desc">'+shorDesc+'</div></div></div>'
    );
    return $state;
  }

  /**
   * Make add product images to selectbox options
   * @param state
   * @return {*|jQuery|HTMLElement}
   */
  function formatSelectionState (state) {

    if (!state.id) {
      return state.text;
    }
    let imgURL = jQuery(state.element).data('img');

    if( !imgURL ){
      return state.text;
    }
    let inStock = jQuery(state.element).data('in-stock');
    let instockClass = inStock == 'yes' ? 'ms-in-stock' : 'ms-out-stock';

    let $state = jQuery(
        '<div class="ms-option-holder '+instockClass+'"><img class="ms-select-icon" src="'+imgURL+'" /><div class="ms-select-content-wrap"> <div class="ms-title"> ' + state.text + '</div></div></div>'
    );
    return $state;
  }

  /**
   * Initialize Select2 for modern layout Selectbox
   */
  jQuery(".single-modern-layout .component_options_select").select2({
    dropdownCssClass : 'ms-modern-option-container',
    minimumResultsForSearch: -1,
    templateResult: formatState,
    templateSelection: formatSelectionState
  });

  /**
   * Make add product images to selectbox options
   * @param state
   * @return {*|jQuery|HTMLElement}
   */
  function formatStateBundle (state) {
    if (!state.id) {
      return state.text;
    }
    let imgURL = jQuery(state.element).data('img');

    if( !imgURL ){
      return state.text;
    }

    let shorDesc = jQuery(state.element).data('shortDesc');

    // let price = jQuery(state.element).data('price');
    let inStock = jQuery(state.element).data('in-stock');
    let instockClass = inStock == 'yes' ? 'ms-in-stock' : 'ms-out-stock';
    let $state = jQuery(
        '<div class="ms-option-holder '+instockClass+'"><div class="ms-img-icon-wrap"> <div class="ms-img-icon-overlay"><span class="dashicons dashicons-saved"></span></div> <img class="ms-select-icon" src="'+imgURL+'" /></div><div class="ms-select-content-wrap"> <div class="ms-title"> <span class="ms-title-wrap"> ' + state.text + '</span></div><div class="ms-desc">'+shorDesc+'</div></div></div>'
    );
    return $state;
  }

  /**
   * Make add product images to selectbox options
   * @param state
   * @return {*|jQuery|HTMLElement}
   */
  function formatOptionalStateBundle (state) {
    if (!state.id) {
      return state.text;
    }
    let imgURL = jQuery(state.element).data('img');

    if( !imgURL ){
      return state.text;
    }

    let shorDesc = jQuery(state.element).data('shortDesc');

    let price = jQuery(state.element).data('price');
    let inStock = jQuery(state.element).data('in-stock');
    let instockClass = inStock == 'yes' ? 'ms-in-stock' : 'ms-out-stock';
    let $state = jQuery(
        '<div class="ms-option-holder '+instockClass+'"><div class="ms-img-icon-wrap"> <div class="ms-img-icon-overlay"><span class="dashicons dashicons-saved"></span></div> <img class="ms-select-icon" src="'+imgURL+'" /></div><div class="ms-select-content-wrap"> <div class="ms-title"> <span class="ms-title-wrap"> ' + state.text + '</span><span class="ms-price">' + price + '</span></div><div class="ms-desc">'+shorDesc+'</div></div></div>'
    );
    return $state;
  }

  /**
   * Make add product images to selectbox options
   * @param state
   * @return {*|jQuery|HTMLElement}
   */
  function formatSelectionStateBundle (state) {
    if (!state.id) {
      return state.text;
    }
    let imgURL = jQuery(state.element).data('img');

    if( !imgURL ){
      return state.text;
    }
    let inStock = jQuery(state.element).data('in-stock');
    let instockClass = inStock == 'yes' ? 'ms-in-stock' : 'ms-out-stock';
    let $state = jQuery(
        '<div class="ms-option-holder '+instockClass+'"><img class="ms-select-icon" src="'+imgURL+'" /><div class="ms-select-content-wrap"> <div class="ms-title"> ' + state.text + '</div></div></div>'
    );
    return $state;
  }

  /**
   * Initialize Select2 for modern layout Selectbox
   */
  jQuery("#ms_optional_bundle").select2({
    placeholder: "Choose an option",
    dropdownCssClass : 'ms-modern-option-container',
    minimumResultsForSearch: -1,
    templateResult: formatOptionalStateBundle,
    // templateSelection: formatSelectionStateBundle
  });

  setTimeout(function(){
    jQuery(".single-modern-layout .ms-custom-variation").select2({
      dropdownCssClass : 'ms-modern-option-container',
      minimumResultsForSearch: -1,
      templateResult: formatState,
      templateSelection: formatSelectionState
    });
  },1000);

  /**
   * Update What's included counter on selection
   *
   * @param type
   */
  function updateCounter( type ){
    console.log('UpdateCounter - > Running');
    const element = jQuery(".ms-tab-title-wrap .ms-tb-counter-no");

    if( type && type === 'increment' ){
      let counter = element.html();
      counter ++;
      //element.html('').html(counter); // Commented out because counter was wrong 10/4/24
      element.html('').html('🛒');

    }

    if( type && type === 'decrement' ){
      let counter = element.html();
      if( counter !== '0' ){
        counter --;
        //element.html('').html(counter);
        element.html('').html('🛒');
      }
    }

  }


  jQuery('.single-modern-layout .component_options_select').on('change', function(event) {

    let defaultImg = jQuery("#cml-default-img").val();
    let imgSrc = jQuery(this).find(':selected').data('img');
    let componentID = jQuery(this).find(':selected').data('component-id');

    // Make sure we are on the composite-grouped-layout page
    if ( jQuery('body').hasClass('composite-grouped-layout') ) {

      if ( jQuery('.ms-floating-wrapper').css('display') === 'none' ) {
        jQuery('.ms-floating-section .ms-acc-arrow').trigger('click');
      }

      // If the componentID is not set, it means the clear selection is triggered
      if ( !componentID ) {
        const eventID = event.target.id;
        if (eventID) {
          let splitString = eventID.split("_"); // Split the string by the underscore character
          let component_id = splitString.pop(); // Get the last element of the array
          removeComponentFromSelection( component_id );
          let latestProductId = getLatestProductId();
          if( ! latestProductId ){
             latestProductId = jQuery('input[name="add-to-cart"]').val();
          }
          const galleryData = {
            action: 'ms_update_gallery',
            'product_id': latestProductId,
          };
          updateGallery( galleryData );
        }
      }
    }

    // console.log('component-ID --->' + componentID);
    // console.log(jQuery(this).find(':selected').data());
    //console.log(jQuery(this).find(':selected'));
    let componentType = jQuery(this).find(':selected').data('component-type');
    let description = jQuery(this).find(':selected').data('short-desc');
    let optionalBundle = jQuery(this).find(':selected').data('optional-bundle');
    const id = jQuery(this).val();
    const loadGallery = jQuery(this).find(':selected').data('load-gallery');
    let title = jQuery(this).find(':selected').text();

    if( optionalBundle == '0' ) {
      var formData = jQuery('form.single.modern-layout, form.single.grouped-layout').serialize();
      const product_url = jQuery("#ms-product-url").val();
      const data = {
        action: 'ms_build_product_url',
        product_url : product_url,
        form_data : formData
      }

      buildURL(data);

      selectedItemsMini( imgSrc, componentID );
      msUpdateFloatingSection();

      // Display the selected product gallery
      if( loadGallery === 'yes') {
        const galleryData = {
          action: 'ms_update_gallery',
          'product_id': id,
          'component_id': componentID,
        }
        updateGallery( galleryData );
      }


    }

    let html = '<div class="ms-accordion" id="ms-accordion">\n' +
          '                        <div class="ms-ac-label"><div class="ms-ac-title-content">\n' +
          '                                <img src="'+imgSrc+'" />\n' +
          '                                <div class="ms-acc-title">\n' +
          '                                    <span class="ms-acc-comp-title">'+componentType+'</span>\n' +
          '                                    <span class="ms-acc-comp-label">'+title+'</span>\n' +
          '                                </div>\n' +
          '                                <span class="ms-acc-arrow"></span>\n' +
          '                            </div>\n' +
          '                        </div>\n' +
          '                        <div class="ms-acc-content">\n' +
          '                            '+description+'' +
          '                        </div>\n' +
          '                    </div>';


    if( optionalBundle === '1' ){
       componentID = jQuery(this).val();
    }

    if( !id ){
      updateCounter('decrement');
    }

    if( componentID ){
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
      if( description ){
        updateCounter('increment');
        jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html(html).addClass('active');
      }

    }

    if( imgSrc ){
      jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").removeAttr('srcset').attr('src', imgSrc);
      jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").attr('href', imgSrc);
    }else{
      let componentID = jQuery(this).parents('.options-style-dropdowns').data('item_id');
      jQuery('.ms-floating-section .ms-images .ms-image[data-componentid="'+componentID+'"]').remove();
      counter = jQuery('.ms-images').find('img').length;

      jQuery('.sitems_number').attr('data-counter', counter);
      jQuery('.sitems_number').text(counter);
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
      jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").removeAttr('srcset').attr('src', defaultImg);
      jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").attr('href', defaultImg);
    }

  });

  /**
   * Mini selected items
   *
   * @param imgSrc
   * @param componentID
   */
 function selectedItemsMini ( imgSrc, componentID ) {

    var counter = "";
    var imgExists = jQuery(".ms-images img[data-componentid='" + componentID + "']").length > 0;

    if (!imgSrc || imgSrc.trim() === "") {

      jQuery( ".ms-images img[src='" + imgSrc + "']" ).remove();

    }else if (imgExists){
      jQuery( ".ms-images img[data-componentid='" + componentID + "']" ).attr('src', imgSrc );

    }else{
      jQuery('.ms-images').append('<img data-componentID="' + componentID + '" src="' + imgSrc + '" class="ms-image">');
    }

    counter = jQuery('.ms-images').find('img').length;

    jQuery('.sitems_number').attr('data-counter', counter);
    jQuery('.sitems_number').text(counter);

  }



  // select2:select
    jQuery(document).on('select2:select', '.single-modern-layout .ms-custom-variation', function( event ) {
      let defaultImg = jQuery("#cml-default-img").val();
      let componentID = jQuery(this).
          parents('.component_content').
          data('product_id');

      // Make sure we are on the composite-grouped-layout page
      if ( jQuery('body').hasClass('composite-grouped-layout') ) {
        if ( jQuery('.ms-floating-wrapper').css('display') === 'none' ) {
          jQuery('.ms-floating-section .ms-acc-arrow').trigger('click');
        }
        // If the componentID is not set, it means the clear selection is triggered
        if ( !componentID ) {
          const eventID = event.target.id;
          if (eventID) {
            let splitString = eventID.split("_"); // Split the string by the underscore character
            let component_id = splitString.pop(); // Get the last element of the array
            removeComponentFromSelection( component_id );
            let latestProductId = getLatestProductId();
            if( ! latestProductId ){
              latestProductId = jQuery('input[name="add-to-cart"]').val();
            }
            const galleryData = {
              action: 'ms_update_gallery',
              'product_id': latestProductId,
            };
            updateGallery( galleryData );
          }
        }
      }

      let description = jQuery(this).find(':selected').data('short-desc');
      let imgSrc = jQuery(this).find(':selected').data('img');
      let componentType = jQuery(this).find(':selected').data('component-type');
      let title = jQuery(this).find(':selected').text();
      const loadGallery = jQuery(this).find(':selected').data('load-gallery');

      var formData = jQuery('form.single.modern-layout, form.single.grouped-layout').serialize();
      const product_url = jQuery("#ms-product-url").val();
      const data = {
        action: 'ms_build_product_url',
        product_url: product_url,
        form_data: formData
      }

      buildURL(data);

      selectedItemsMini( imgSrc, componentID );
      msUpdateFloatingSection();

      // Display the selected product gallery
      if( loadGallery === 'yes') {
        const galleryData = {
          action: 'ms_update_gallery',
          'product_id': id,
          'component_id': componentID,
        }
        updateGallery( galleryData );
      }

      let html = '<div class="ms-accordion" id="ms-accordion-">\n' +
          '                        <div class="ms-ac-label"><div class="ms-ac-title-content">\n' +
          '                                <img src="' + imgSrc + '" />\n' +
          '                                <div class="ms-acc-title">\n' +
          '                                    <span class="ms-acc-comp-title">' +
          componentType + '</span>\n' +
          '                                    <span class="ms-acc-comp-label">' +
          title + '</span>\n' +
          '                                </div>\n' +
          '                                <span class="ms-acc-arrow"></span>\n' +
          '                            </div>\n' +
          '                        </div>\n' +
          '                        <div class="ms-acc-content">\n' +
          '                            ' + description + '' +
          '                        </div>\n' +
          '                    </div>';

      if (componentID) {
        jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-" +
            componentID).html('').removeClass('active');
        if (description) {
          updateCounter('increment');
          jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-" +
              componentID).html(html).addClass('active');
        }
      }

      if (imgSrc) {
        jQuery(
            ".composite-modern-layout .variations_form .reset_variations_wrapper_fixed, .composite-grouped-layout .variations_form .reset_variations_wrapper_fixed").
            slideDown();
        jQuery(
            ".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img, .composite-grouped-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").
            removeAttr('srcset').
            attr('src', imgSrc);
        jQuery(
            ".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a, .composite-grouped-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").
            attr('href', imgSrc);
        jQuery(
            ".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide, .composite-grouped-layout .woocommerce-product-gallery__wrapper .flex-active-slide").
            data('thumb', imgSrc);
      }

    });

  /**
   * Trigger add to cart button on floating add-to-cart button to make it work
   * with composite products
   */
  jQuery(document).on('click','.ms-floating-add-to-cart .ms-add-to-cart', function(){
    jQuery('.composite_form.single.grouped-layout .single_add_to_cart_button').trigger('click');
  });

  jQuery(document).on('click','.composite-modern-layout .reset_variations, .composite-grouped-layout .reset_variations', function(){

    let componentID = jQuery(this).parents('.component_content').data('product_id');

    if( componentID ){
      updateCounter('decrement');
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
      jQuery('.ms-floating-section .ms-images .ms-image[data-componentid="'+componentID+'"]').remove();
    }

    jQuery(".composite-modern-layout .variations_form .reset_variations_wrapper_fixed, .composite-grouped-layout .variations_form .reset_variations_wrapper_fixed").slideUp();
    let defaultImg = jQuery("#cml-default-img").val();
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img, .composite-grouped-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").removeAttr('srcset').attr('src', defaultImg);
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a, .composite-grouped-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").attr('href', defaultImg);
  });

  jQuery('#ms_optional_bundle').on("select2:unselecting", function(e){

    let componentID = e.params.args.data.id;

    if( componentID ){
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
      jQuery('.ms-floating-section .ms-images .ms-image[data-componentid="'+componentID+'"]').remove();
    }

    return true;
  });

  /**
   * Scroll to the selected component
   */
  jQuery(document).on('click','.ms-floating-section .ms-images .ms-image', function(){
    const componentID = jQuery(this).data('componentid');
    jQuery(".ms-floating-section .ms-images .ms-image").removeClass('active');
    jQuery(this).addClass('active');
    jQuery(".woocommerce-tabs .wc-tabs li").removeClass('active');
    jQuery(".woocommerce-tabs .wc-tabs li.ms_whats_included_tab_tab").addClass('active');
    jQuery(".woocommerce-Tabs-panel").hide();
    jQuery("#tab-ms_whats_included_tab").show();
    jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab .ms-ac-label").removeClass('active');
    jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab .ms-acc-content").hide();
    jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab").removeClass('active');
    jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID+" .ms-ac-label").addClass('active');
    jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID+" .ms-acc-content").show();
    jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).addClass('active');

    jQuery('html, body').animate({
      scrollTop: jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).offset().top - 150
    }, 2000);


  });

  jQuery(document).on('click','.ms-ac-label', function(){
    jQuery(this).toggleClass('active').next('.ms-acc-content').slideToggle();
  });

  jQuery(document).on('click','.ms-floating-section .ms-acc-arrow', function(){
    jQuery(this).toggleClass('active').next('.ms-floating-wrapper').slideToggle();
  });


  jQuery(document).on('click','.composite-modern-layout li.wts_control_nav__item, .composite-grouped-layout li.wts_control_nav__item', function(){
    let defaultImg = jQuery("#cml-default-img").val();
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child img, .composite-grouped-layout .woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child img").removeAttr('srcset').attr('src', defaultImg);
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child a, .composite-grouped-layout .woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child a").attr('href', defaultImg);
  });

});
