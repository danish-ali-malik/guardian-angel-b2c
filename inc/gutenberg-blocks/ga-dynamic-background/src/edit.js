import { __ } from "@wordpress/i18n";
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
	InnerBlocks,

} from "@wordpress/block-editor";
import { MediaUpload, MediaUploadCheck } from "@wordpress/block-editor";
import { Button, PanelBody, PanelRow } from "@wordpress/components";
import "./editor.scss";
import { Panel } from "@wordpress/components";

export default function Edit(props) {
	const blockProps = useBlockProps();
	const innerBlocksProps = useInnerBlocksProps();

	const { attributes, setAttributes } = props;
	const { desktopImage, mobileImage } = attributes;

	const onSelectDesktopImage = (media) => {
		setAttributes({ desktopImage: media.url });
	};

	const onSelectMobileImage = (media) => {
		setAttributes({ mobileImage: media.url });
	};

	const onRemoveDesktopImage = () => {
		setAttributes({ desktopImage: "" });
	};

	const onRemoveMobileImage = () => {
		setAttributes({ mobileImage: "" });
	};

	return (
		<div
			{...blockProps}
			style={{ backgroundImage: `url(${desktopImage})` }}
			data-mobile-image={mobileImage}
		>
			<div {...innerBlocksProps}>
				<InnerBlocks
					template={[
						["core/heading", { level: 2, placeholder: "HEADLINE LOREM IPSUM" }],
						[
							"core/paragraph",
							{
								placeholder:
									"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida.",
							},
						],
						["ga/ga-buttons-link"],
					]}
				/>
			</div>
			<InspectorControls>
				<Panel header="Background Image">
					<PanelBody title={__("Desktop Image", "guardian-angel")}>
						<PanelRow>
							<MediaUploadCheck>
								<MediaUpload
									onSelect={(media) => {
										onSelectDesktopImage(media);
									}}
									type="image"
									value={desktopImage}
									render={({ open }) => {
										if (desktopImage) {
											return (
												<>
												<div style={{display: 'block'}}>
													<img src={desktopImage} alt="Desktop Background" />
													<Button
														onClick={() => {
															onRemoveDesktopImage();
														}}
													>
														Remove Desktop Image
													</Button>
												</div>
												</>
											);
										}
										return <Button onClick={open}>Upload Desktop Image</Button>;
									}}
								/>
							</MediaUploadCheck>
						</PanelRow>
					</PanelBody>

					<PanelBody title={__("Mobile Image", "guardian-angel")}>
						<PanelRow>
							<MediaUploadCheck>
								<MediaUpload
									onSelect={(media) => {
										onSelectMobileImage(media);
									}}
									type="image"
									value={mobileImage}
									render={({ open }) => {
										if (mobileImage) {
											return (
												<>
												<div style={{display: 'block'}}>
													<img src={mobileImage} alt="Mobile Background" />
													<hr />
													<Button
														onClick={() => {
															onRemoveMobileImage();
														}}
													>
														Remove Mobile Image
													</Button>
												</div>
												</>
											);
										}
										return <Button onClick={open}>Upload Mobile Image</Button>;
									}}
								/>
							</MediaUploadCheck>
						</PanelRow>
					</PanelBody>

				</Panel>
			</InspectorControls>
		</div>
	);
}
