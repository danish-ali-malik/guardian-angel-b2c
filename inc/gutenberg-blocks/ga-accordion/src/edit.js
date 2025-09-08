import {
	useBlockProps,
	InspectorControls,
	InnerBlocks,
} from "@wordpress/block-editor";
import { MediaUpload, MediaUploadCheck } from "@wordpress/block-editor";
import { Button, PanelBody, PanelRow } from "@wordpress/components";
import "./editor.scss";
import { Panel } from "@wordpress/components";
import { __ } from "@wordpress/i18n";



export default function Edit(props) {
	const blockProps = useBlockProps();
	const {
		attributes: { openIcon, closeIcon },
		setAttributes,
	} = props;

    const TEMPLATE = [
        ["ga/ga-innerblocks", { title: "Accordion Item 1", isOpen: false }],
        ["ga/ga-innerblocks", { title: "Accordion Item 2", isOpen: false }],
    ];

    const onSelectopenIcon = (media) => {
        setAttributes({ openIcon: media.url });
    }

    const onRemoveopenIcon = () => {
        setAttributes({ openIcon: null });
    }

    const onSelectcloseIcon = (media) => {
        setAttributes({ closeIcon: media.url });
    }

    const onRemovecloseIcon = () => {
        setAttributes({ closeIcon: null });
    }

	return (
		<>
			<InspectorControls>
				<Panel header="Accordion Icons">
					<PanelBody title={__("Open Icon", "guardian-angel")}>
						<PanelRow>
							<MediaUploadCheck>
								<MediaUpload
									onSelect={(media) => {
										onSelectopenIcon(media);
									}}
									type="image"
									value={openIcon}
									render={({ open }) => {
										if (openIcon) {
											return (
												<>
													<div style={{ display: "block" }}>
														<img src={openIcon} alt="Open Icon" />
														<Button
															onClick={() => {
																onRemoveopenIcon();
															}}
														>
															Remove Open Icon
														</Button>
													</div>
												</>
											);
										}
										return <Button onClick={open}>Upload Open Icon</Button>;
									}}
								/>
							</MediaUploadCheck>
						</PanelRow>
					</PanelBody>

					<PanelBody title={__("Close Icon", "guardian-angel")}>
						<PanelRow>
							<MediaUploadCheck>
								<MediaUpload
									onSelect={(media) => {
										onSelectcloseIcon(media);
									}}
									type="image"
									value={closeIcon}
									render={({ open }) => {
										if (closeIcon) {
											return (
												<>
													<div style={{ display: "block" }}>
														<img src={closeIcon} alt="Close Icon" />
														<hr />
														<Button
															onClick={() => {
																onRemovecloseIcon();
															}}
														>
															Remove Close Icon
														</Button>
													</div>
												</>
											);
										}
										return <Button onClick={open}>Upload Close Icon</Button>;
									}}
								/>
							</MediaUploadCheck>
						</PanelRow>
					</PanelBody>
				</Panel>
			</InspectorControls>
			<div {...blockProps}>
				<InnerBlocks
					template={TEMPLATE}
					allowedBlocks={["ga/ga-innerblocks"]}
					renderAppender={InnerBlocks.ButtonBlockAppender}
				/>
			</div>
		</>
	);
}
