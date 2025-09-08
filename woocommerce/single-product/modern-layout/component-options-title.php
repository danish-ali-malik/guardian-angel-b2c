<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if( isset( $component['title'] ) && !empty( $component['title'] ) ){

?>
    <p class="component_section_title">
        <label class="select_label">
            <span><?php esc_html_e($component['title']); ?></span>
        </label>
        <?php if( isset( $component['custom_title'] ) && !empty( $component['custom_title'] ) ){ ?>
            <span class="component-popup-title">
	             <a data-fancybox class="component-popup-icon" href="#ms-custom-popup<?php esc_attr_e($component['component_id']); ?>"> <?php esc_html_e($component['custom_title']); ?></a>
                <span class="component-popup-holder">
                    <?php if( isset( $component['custom_popup_content'] ) && !empty( $component['custom_popup_content'] ) ){ ?>
                        <a data-fancybox class="component-popup-icon" href="#ms-custom-popup<?php esc_attr_e($component['component_id']); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-2.033 16.01c.564-1.789 1.632-3.932 1.821-4.474.273-.787-.211-1.136-1.74.209l-.34-.64c1.744-1.897 5.335-2.326 4.113.613-.763 1.835-1.309 3.074-1.621 4.03-.455 1.393.694.828 1.819-.211.153.25.203.331.356.619-2.498 2.378-5.271 2.588-4.408-.146zm4.742-8.169c-.532.453-1.32.443-1.761-.022-.441-.465-.367-1.208.164-1.661.532-.453 1.32-.442 1.761.022.439.466.367 1.209-.164 1.661z"></path></svg></a>
                    <?php } ?>
                </span>
            </span>
        <?php } ?>
    </p>
	<?php if( isset( $component['custom_popup_content'] ) && !empty( $component['custom_popup_content'] ) ){ ?>
        <div class="ms-custom-popup" id="ms-custom-popup<?php esc_attr_e($component['component_id']); ?>">
	        <?php echo $component['custom_popup_content']; ?>
        </div>
    <?php
	}
}
