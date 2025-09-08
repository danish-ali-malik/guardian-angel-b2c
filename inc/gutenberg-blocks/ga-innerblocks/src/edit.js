import { __ } from "@wordpress/i18n";
import {
	useBlockProps,
	RichText,
	InspectorControls,
	InnerBlocks,
} from "@wordpress/block-editor";
import { PanelBody, PanelRow } from "@wordpress/components";
import { useEffect } from "@wordpress/element";
import "./editor.scss";


export default function Edit(props) {

	const parentBlockID = wp.data.select( 'core/block-editor' ).getBlockParentsByBlockName(props.clientId, ['create-block/ga-accordion']);

	const parentBlockAttributes = wp.data.select( 'core/block-editor' ).getBlockAttributes(parentBlockID[0]) //returns array of openIcon and closeIcon

	const openIconUrl = parentBlockAttributes.openIcon;
	const closeIconUrl = parentBlockAttributes.closeIcon;

	const { attributes, setAttributes } = props;
	
	const { title, isOpen, defaultOpenOnFirstLoad } = attributes;
	const blockProps = useBlockProps();

	// Set the default value of isOpen on first load based on the defaultOpenOnFirstLoad attribute
	setAttributes({ openIconUrl, closeIconUrl });
	useEffect(() => {
		if (defaultOpenOnFirstLoad) {
			setAttributes({ isOpen: true });
		} else {
			setAttributes({ isOpen: false });
		}
	}, []);

	const toggleOpen = () => {
		setAttributes({ isOpen: !isOpen });
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={__("Accordion Settings", "text-domain")}>
					<PanelRow>
						<label>{__("Default Open", "text-domain")}</label>
						<input
							type="checkbox"
							checked={defaultOpenOnFirstLoad}
							onChange={() =>
								setAttributes({
									defaultOpenOnFirstLoad: !defaultOpenOnFirstLoad,
								})
							}
						/>
					</PanelRow>
				</PanelBody>
			</InspectorControls>

			<div {...blockProps}>
				<div
					className="accordion-item-header"
					onClick={toggleOpen}
					style={{
						cursor: "pointer",
						display: "flex",
						justifyContent: "space-between",
					}}
				>
					<RichText
						tagName="h3"
						value={title}
						onChange={(newTitle) => setAttributes({ title: newTitle })}
						placeholder={__("Accordion Title", "text-domain")}
					/>
					<span>
						{isOpen ? (
							openIconUrl ? (
								<img src={openIconUrl} alt="Open Icon"  width="24" height="24" />
							) : (
							<svg
								xmlns="http://www.w3.org/2000/svg"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								strokeWidth="2"
								strokeLinecap="round"
								strokeLinejoin="round"
								width="24"
								height="24"
								className="feather feather-chevron-up"
							>
								<polyline points="18 15 12 9 6 15"></polyline>
							</svg>
							)
						) : (
							closeIconUrl ? (
								<img src={closeIconUrl} alt="Close Icon" width="24" height="24" />
							) : (
							<svg
								xmlns="http://www.w3.org/2000/svg"
								viewBox="0 0 24 24"
								fill="none"
								width="24"
								height="24"
								stroke="currentColor"
								strokeWidth="2"
								strokeLinecap="round"
								strokeLinejoin="round"
								className="feather feather-chevron-down"
							>
								<polyline points="6 9 12 15 18 9"></polyline>
							</svg>
							)
							
						)}
					</span>
				</div>

				{/* Always render InnerBlocks */}
				<div
					className={`accordion-item-content ${
						isOpen ? "is-open" : "is-closed"
					}`}
				>
					<InnerBlocks templateLock={false} />
				</div>
			</div>
		</>
	);
}
