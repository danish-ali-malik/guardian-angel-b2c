jQuery( document ).ready(function() {


  const copiedUrl = new ClipboardJS('.ms-share-link-copy');

  copiedUrl.on('success', function(e) {
    console.info('Action:', e.action);
    console.info('Text:', e.text);
    console.info('Trigger:', e.trigger);
  });
  function msUpdateShareUrl( url ){

    if( url ){
      jQuery('.composite-modern-layout #ms-share-popup .ms-share-link').html('').html(url);
      const title = jQuery('.composite-modern-layout .product_title').html();
      const fbShare = "https://www.facebook.com/sharer.php?u="+url;
      const twitterShare = "https://twitter.com/share?text="+title+"&url="+url;
      jQuery('.composite-modern-layout #ms-share-popup .ms-share-url-icons .ms-fb-icon').attr('href', fbShare );
      jQuery('.composite-modern-layout #ms-share-popup .ms-share-url-icons .ms-twitter-icon').attr('href', twitterShare );
    }

  }

  const html = jQuery('.composite-modern-layout .ms-share-button-holder').html();
  jQuery(html).insertAfter(".composite-modern-layout .product .summary").show();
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

  const counted = jQuery(".composite-modern-layout #ms-product-url").data('counted');
  // Erik modified 8/23/2022
  if(counted == 0){
    jQuery(".ms-tab-title-wrap .ms-tb-counter-no").html('').html(counted);

    // Page Inititalize to fix What's Included from not loading on page start
    setTimeout(function() {
    // Thing to do
    page_load_whats_included()
      console.log("Loading ET ...whats included ... items and count!");
    },2200);




  }else{
      console.log('running ELSE counted and counter ...' + counted);
  }

  // Erik Function to load in what's included when vanilla URL is being used
  function page_load_whats_included(){

      const element = jQuery(".ms-tab-title-wrap .ms-tb-counter-no");


      let counter = 0;
        // The .each() method is unnecessary here:
        $( ".single-modern-layout .component_options_select" ).each(function() {

        let imgSrc = jQuery(this).find(':selected').data('img');
        let defaultImg = jQuery("#cml-default-img").val();
        let componentID = jQuery(this).find(':selected').data('component-id');
        //åconsole.log(this);

        console.log('component-ID --->' + componentID + jQuery(this).val());
        console.log(jQuery(this).find(':selected').data());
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
            jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html(html).addClass('active');
            counter ++;
          }


        });
        console.log('count-->' + counter);
  }


  /**
   * Make add product images to selectbox options
   * @param state
   * @return {*|jQuery|HTMLElement}
   */
  function formatState (state) {
    if (!state.id) {

      let $state = $(
          '<div class="ms-empty-option" style="display:none;">'+state.text+'</div>'
      );
      return $state;

    }
    let imgURL = jQuery(state.element).data('img');

    if( !imgURL ){
      return state.text;
    }

    let shorDesc = jQuery(state.element).data('shortDesc');

    // let price = jQuery(state.element).data('price');

    let $state = $(
        '<div class="ms-option-holder"><div class="ms-img-icon-wrap"> <div class="ms-img-icon-overlay"><span class="dashicons dashicons-saved"></span></div> <img class="ms-select-icon" src="'+imgURL+'" /></div><div class="ms-select-content-wrap"> <div class="ms-title"> <span class="ms-title-wrap"> ' + state.text + '</span></div><div class="ms-desc"><p>'+shorDesc+'</p></div></div></div>'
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

    let $state = $(
        '<div class="ms-option-holder"><img class="ms-select-icon" src="'+imgURL+'" /><div class="ms-select-content-wrap"> <div class="ms-title"> ' + state.text + '</div></div></div>'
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

    let $state = $(
        '<div class="ms-option-holder"><div class="ms-img-icon-wrap"> <div class="ms-img-icon-overlay"><span class="dashicons dashicons-saved"></span></div> <img class="ms-select-icon" src="'+imgURL+'" /></div><div class="ms-select-content-wrap"> <div class="ms-title"> <span class="ms-title-wrap"> ' + state.text + '</span></div><div class="ms-desc"><p>'+shorDesc+'</p></div></div></div>'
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

    let $state = $(
        '<div class="ms-option-holder"><div class="ms-img-icon-wrap"> <div class="ms-img-icon-overlay"><span class="dashicons dashicons-saved"></span></div> <img class="ms-select-icon" src="'+imgURL+'" /></div><div class="ms-select-content-wrap"> <div class="ms-title"> <span class="ms-title-wrap"> ' + state.text + '</span><span class="ms-price">' + price + '</span></div><div class="ms-desc"><p>'+shorDesc+'</p></div></div></div>'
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

    let $state = $(
        '<div class="ms-option-holder"><img class="ms-select-icon" src="'+imgURL+'" /><div class="ms-select-content-wrap"> <div class="ms-title"> ' + state.text + '</div></div></div>'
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
      element.html('').html(counter);
    }

    if( type && type === 'decrement' ){
      let counter = element.html();
      if( counter !== '0' ){
        counter --;
        element.html('').html(counter);
      }
    }

  }


  jQuery('.single-modern-layout .component_options_select').on('change', function() {

    let defaultImg = jQuery("#cml-default-img").val();
    let imgSrc = jQuery(this).find(':selected').data('img');
    let componentID = jQuery(this).find(':selected').data('component-id');
    //åconsole.log(this);
    console.log('component-ID --->' + componentID);
    console.log(jQuery(this).find(':selected').data());
    //console.log(jQuery(this).find(':selected'));
    let componentType = jQuery(this).find(':selected').data('component-type');
    let description = jQuery(this).find(':selected').data('short-desc');
    let optionalBundle = jQuery(this).find(':selected').data('optional-bundle');
    const id = jQuery(this).val();
    let title = jQuery(this).find(':selected').text();

    if( optionalBundle == '0' ) {
      var formData = jQuery('form.single.modern-layout').serialize();
      const product_url = jQuery("#ms-product-url").val();
      const data = {
        action: 'ms_build_product_url',
        product_url : product_url,
        form_data : formData
      }

      buildURL(data);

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
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
      jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").removeAttr('srcset').attr('src', defaultImg);
      jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").attr('href', defaultImg);
    }

  });

  // select2:select
    jQuery(document).on('select2:select', '.single-modern-layout .ms-custom-variation', function( event ) {
      let defaultImg = jQuery("#cml-default-img").val();
      let componentID = jQuery(this).
          parents('.component_content').
          data('product_id');
      let description = jQuery(this).find(':selected').data('short-desc');
      let imgSrc = jQuery(this).find(':selected').data('img');
      let componentType = jQuery(this).find(':selected').data('component-type');
      let title = jQuery(this).find(':selected').text();

      var formData = jQuery('form.single.modern-layout').serialize();
      const product_url = jQuery("#ms-product-url").val();
      const data = {
        action: 'ms_build_product_url',
        product_url: product_url,
        form_data: formData
      }

      buildURL(data);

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
            ".composite-modern-layout .variations_form .reset_variations_wrapper_fixed").
            slideDown();
        jQuery(
            ".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").
            removeAttr('srcset').
            attr('src', imgSrc);
        jQuery(
            ".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").
            attr('href', imgSrc);
        jQuery(
            ".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide").
            data('thumb', imgSrc);
      }

    });

  jQuery(document).on('click','.composite-modern-layout .reset_variations', function(){

    let componentID = jQuery(this).parents('.component_content').data('product_id');

    if( componentID ){
      updateCounter('decrement');
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
    }

    jQuery(".composite-modern-layout .variations_form .reset_variations_wrapper_fixed").slideUp();
    let defaultImg = jQuery("#cml-default-img").val();
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide img").removeAttr('srcset').attr('src', defaultImg);
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .flex-active-slide a").attr('href', defaultImg);
  });

  jQuery('#ms_optional_bundle').on("select2:unselecting", function(e){

    let componentID = e.params.args.data.id;

    if( componentID ){
      jQuery("#tab-ms_whats_included_tab .ms-wi-tab-wrap .ms-wi-tab-"+componentID).html('').removeClass('active');
    }

    return true;
  });


  jQuery(document).on('click','.ms-ac-label', function(){
    jQuery(this).toggleClass('active').next('.ms-acc-content').slideToggle();
  });

  jQuery(document).on('click','.composite-modern-layout li.wts_control_nav__item', function(){
    let defaultImg = jQuery("#cml-default-img").val();
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child img").removeAttr('srcset').attr('src', defaultImg);
    jQuery(".composite-modern-layout .woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child a").attr('href', defaultImg);
  });

});
