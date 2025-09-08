import { registerBlockType } from "@wordpress/blocks";
import { useBlockProps, InnerBlocks } from "@wordpress/block-editor";
import { __ } from "@wordpress/i18n";
import metadata from "./block.json";
import "./editor.scss";
import "./style.scss";

registerBlockType(metadata.name, {
	edit: () => {
		const blockProps = useBlockProps();

		return (
			<div {...blockProps}>
				<h3>{__("GA Slider", "ga-slider-tooltip")}</h3>
				<InnerBlocks
					allowedBlocks={["ga/ga-slider-slide"]} // Restrict to slide block
					template={[
						["ga/ga-slider-slide", {}],
						["ga/ga-slider-slide", {}],
					]} // Default structure with 2 slides
				/>
			</div>
		);
	},

	save: () => {
		const blockProps = useBlockProps.save({
			className: "f-carousel",
			id: "gaTooltipslider",
		});

		return (
			<div {...blockProps}>
				<InnerBlocks.Content />
			</div>
		);
	},
});
