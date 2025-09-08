import { __ } from "@wordpress/i18n";

import { useBlockProps, BlockControls } from "@wordpress/block-editor";
import { ToolbarGroup, ToolbarDropdownMenu } from "@wordpress/components";


import { RichText } from "@wordpress/block-editor";
import "./editor.scss";

export default function Edit({ attributes, setAttributes }) {
	const { richTextValue, buttonVariation } = attributes;

	const onChangeButtonVariation = (newVariation) => {
		setAttributes({ buttonVariation: newVariation });
	};


	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarDropdownMenu
						label="Select a Variation"
						icon="admin-appearance"
						controls={[
							{
								title: "Black Border",
								onClick: () => onChangeButtonVariation("btn-black-border"),
							},
							{
								title: "White Border",
								onClick: () => onChangeButtonVariation("btn-white-border"),
							},
							{
								title: "Black Fill",
								onClick: () => onChangeButtonVariation("btn-bg"),
							},
						]}
					/>
				</ToolbarGroup>
				
			</BlockControls>
			<div
				{...useBlockProps({
					className: `ga-button-link variation-parent-${buttonVariation}`,
				})}
			>
				<RichText
					tagName="span"
					placeholder={__("Enter Button Text")}
					value={richTextValue}
					onChange={(value) => setAttributes({ richTextValue: value })}
					className={`btn ${buttonVariation}`}
					allowedFormats={"core/link"}
				/>
			</div>
		</>
	);
}
