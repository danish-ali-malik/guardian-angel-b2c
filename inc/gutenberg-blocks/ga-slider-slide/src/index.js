import { registerBlockType } from "@wordpress/blocks";
import { useBlockProps, InnerBlocks } from "@wordpress/block-editor";
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import "./editor.scss";
import "./style.scss";

registerBlockType("ga/ga-slider-slide", {
  edit: ({ clientId }) => {
    const blockProps = useBlockProps();

    const slideIndex = useSelect(
      (select) => {
        const { getBlockIndex, getBlockParents } = select("core/block-editor");
        const parentId = getBlockParents(clientId)[0];
        return getBlockIndex(clientId, parentId) + 1;
      },
      [clientId]
    );

    return (
      <div {...blockProps}>
        <h4>{__("Slide Content", "ga-slider-tooltip")} {slideIndex}</h4>
        <InnerBlocks 
          templateLock={false}
        />
      </div>
    );
  },

  save: () => {
    const blockProps = useBlockProps.save({ className: "f-carousel__slide" });
    return (
      <div {...blockProps}>
        <InnerBlocks.Content />
      </div>
    );
  },
});