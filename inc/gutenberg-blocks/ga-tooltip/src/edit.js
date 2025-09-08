import { __ } from "@wordpress/i18n";
import {
	useBlockProps,
	MediaUpload,
	MediaUploadCheck,
	InspectorControls,
} from "@wordpress/block-editor";
import { Button, PanelBody } from "@wordpress/components";
import { useState, useEffect } from "@wordpress/element";
import "./editor.scss";
import { TabPanel } from "@wordpress/components";

export default function Edit({ attributes, setAttributes }) {
	const blockProps = useBlockProps();
	const { borderData, imageUrl } = attributes;	

	const [selectedIndex, setSelectedIndex] = useState(null);
	const [titleInput, setTitleInput] = useState("");
	const [descriptionInput, setDescriptionInput] = useState("");
	const [linkTitle, setLinkTitle] = useState("");
	const [linkHref, setLinkHref] = useState("");
	const [linkTarget, setLinkTarget] = useState("_self");
	const [isEditing, setIsEditing] = useState(false);
	const [defaultOpen, setDefaultOpen] = useState(false);

	const createBorderBox = (x, y, containerWidth, containerHeight) => {
		const newBorderData = [
			...borderData,
			{
				x: (x / containerWidth) * 100,
				y: (y / containerHeight) * 100,
				title: "",
				description: "",
				link: { title: "", href: "", target: "_self" },
				defaultOpen: false,
			},
		];
		setAttributes({ borderData: newBorderData });
	};

	const handleDoubleClick = (e) => {
		if (selectedIndex !== null) {
			return;
		}

		const clickableDiv = e.currentTarget;
		const rect = clickableDiv.getBoundingClientRect();
		const x = e.clientX - rect.left - 25; // Center the box
		const y = e.clientY - rect.top - 25;
		const containerWidth = clickableDiv.offsetWidth;
		const containerHeight = clickableDiv.offsetHeight;

		createBorderBox(x, y, containerWidth, containerHeight);
	};

	const handleClick = (index) => {
		if (selectedIndex === index) {
			return;
		}
		setSelectedIndex(index);
		const selectedBorder = borderData[index];
		setTitleInput(selectedBorder.title || "");
		setDescriptionInput(selectedBorder.description || "");
		setLinkTitle(selectedBorder.link?.title || "");
		setLinkHref(selectedBorder.link?.href || "");
		setLinkTarget(selectedBorder.link?.target || "_self");
		setDefaultOpen(selectedBorder.defaultOpen || false);
		setIsEditing(false);
	};

	const handleSave = () => {
		if (selectedIndex !== null) {
			const newBorderData = [...borderData];
			newBorderData[selectedIndex] = {
				...newBorderData[selectedIndex],
				title: titleInput,
				description: descriptionInput,
				link: { title: linkTitle, href: linkHref, target: linkTarget },
				defaultOpen: defaultOpen,
			};
			setAttributes({ borderData: newBorderData });
			setSelectedIndex(null);
			setIsEditing(false);
		}
	};

	const handleEdit = () => {
		setIsEditing(true);
	};

	const handleDelete = (index) => {
		const newBorderData = borderData.filter((_, i) => i !== index);
		setAttributes({ borderData: newBorderData });
		setSelectedIndex(null);
		setIsEditing(false);
	};

	const handleClose = () => {
		setSelectedIndex(null);
		setIsEditing(false);
	};

	useEffect(() => {
		setAttributes({ borderData: borderData || [] });
	}, [borderData]);

	useEffect(() => {
		if (!attributes.blockId) {
			setAttributes({ blockId: `block-${Date.now()}` });
		}
	}, []);

	return (
		<div {...blockProps}>
			<InspectorControls>
				<PanelBody title={__("Media Upload", "ga-tooltip")}>
					<MediaUploadCheck>
						<MediaUpload
							onSelect={(media) => setAttributes({ imageUrl: media.url })}
							allowedTypes={["image"]}
							render={({ open }) => (
								<Button onClick={open} isPrimary>
									{imageUrl
										? __("Replace image", "ga-tooltip")
										: __("Upload Image", "ga-tooltip")}
								</Button>
							)}
						/>
					</MediaUploadCheck>
				</PanelBody>
			</InspectorControls>

			<InspectorControls>
				<PanelBody title={__("Image Settings", "ga-tooltip")}>
					<TabPanel
						className="my-tab-panel"
						activeClass="active-tab"
						tabs={[
							{
								name: "gaTooltipDesktop",
								title: __("Desktop", "ga-tooltip"),
								className: "ga-tab-desktop",
							},
							{
								name: "gaTooltipMobile",
								title: __("Mobile", "ga-tooltip"),
								className: "ga-tab-mobile",
							},
						]}
					>
						{(tab) => {
							const unitOptions = [
								{ label: "px", value: "px" },
								{ label: "%", value: "%" },
							];

							if (tab.name === "gaTooltipDesktop") {
								const desktopWidthValue =
									attributes["ga-tooltip-desktop-width"] || "100";
								const desktopWidthUnit =
									attributes["ga-tooltip-desktop-width-unit"] || "%";
								const desktopHeightValue =
									attributes["ga-tooltip-desktop-height"] || "";
								const desktopHeightUnit =
									attributes["ga-tooltip-desktop-height-unit"] || "px";

								return (
									<div>
										<p>{__("Enter Desktop Width & Height.", "ga-tooltip")}</p>

										<div className="ga-tooltip-width">
											<label htmlFor="ga-tooltip-desktop-width">
												{__("Width", "ga-tooltip")}
											</label>
											<input
												type="number"
												id="ga-tooltip-desktop-width"
												value={desktopWidthValue}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-desktop-width": e.target.value,
													})
												}
												min={0}
											/>
											<select
												value={desktopWidthUnit}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-desktop-width-unit": e.target.value,
													})
												}
											>
												{unitOptions.map((option) => (
													<option key={option.value} value={option.value}>
														{option.label}
													</option>
												))}
											</select>
										</div>

										<div className="ga-tooltip-height">
											<label htmlFor="ga-tooltip-desktop-height">
												{__("Height", "ga-tooltip")}
											</label>
											<input
												type="number"
												id="ga-tooltip-desktop-height"
												value={desktopHeightValue}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-desktop-height": e.target.value,
													})
												}
												min={0}
											/>
											<select
												value={desktopHeightUnit}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-desktop-height-unit": e.target.value,
													})
												}
											>
												{unitOptions.map((option) => (
													<option key={option.value} value={option.value}>
														{option.label}
													</option>
												))}
											</select>
										</div>
									</div>
								);
							} else if (tab.name === "gaTooltipMobile") {
								const mobileWidthValue =
									attributes["ga-tooltip-mobile-width"] || "100";
								const mobileWidthUnit =
									attributes["ga-tooltip-mobile-width-unit"] || "%";
								const mobileHeightValue =
									attributes["ga-tooltip-mobile-height"] || "";
								const mobileHeightUnit =
									attributes["ga-tooltip-mobile-height-unit"] || "px";

								return (
									<div>
										<p>{__("Enter Mobile Width & Height.", "ga-tooltip")}</p>

										<div className="ga-tooltip-width">
											<label htmlFor="ga-tooltip-mobile-width">
												{__("Width", "ga-tooltip")}
											</label>
											<input
												type="number"
												id="ga-tooltip-mobile-width"
												value={mobileWidthValue}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-mobile-width": e.target.value,
													})
												}
												min={0}
											/>
											<select
												value={mobileWidthUnit}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-mobile-width-unit": e.target.value,
													})
												}
											>
												{unitOptions.map((option) => (
													<option key={option.value} value={option.value}>
														{option.label}
													</option>
												))}
											</select>
										</div>

										<div className="ga-tooltip-height">
											<label htmlFor="ga-tooltip-mobile-height">
												{__("Height", "ga-tooltip")}
											</label>
											<input
												type="number"
												id="ga-tooltip-mobile-height"
												value={mobileHeightValue}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-mobile-height": e.target.value,
													})
												}
												min={0}
											/>
											<select
												value={mobileHeightUnit}
												onChange={(e) =>
													setAttributes({
														"ga-tooltip-mobile-height-unit": e.target.value,
													})
												}
											>
												{unitOptions.map((option) => (
													<option key={option.value} value={option.value}>
														{option.label}
													</option>
												))}
											</select>
										</div>
									</div>
								);
							}
						}}
					</TabPanel>
				</PanelBody>
			</InspectorControls>

			<div
				className="main-block"
				id="clickable-div"
				onDoubleClick={handleDoubleClick}
				style={{ position: "relative", width: "100%", height: "auto" }}
			>
				{imageUrl && (
					<div className="img-block">
						<img
							src={imageUrl}
							alt="Tooltip Image"
							style={{
								width:
									attributes["ga-tooltip-desktop-width"] +
									attributes["ga-tooltip-desktop-width-unit"],
								height:
									attributes["ga-tooltip-desktop-height"] +
									attributes["ga-tooltip-desktop-height-unit"],
							}}
							data-mobile-width={
								attributes["ga-tooltip-mobile-width"] +
								attributes["ga-tooltip-mobile-width-unit"]
							}
							data-mobile-height={
								attributes["ga-tooltip-mobile-height"] +
								attributes["ga-tooltip-mobile-height-unit"]
							}
						/>
					</div>
				)}

				{borderData.map((data, index) => (
					<div className="border-box-wrapper">
						<div
							key={index}
							className={`border-box ${
								selectedIndex === index ? "selected" : ""
							}`}
							style={{
								top: `${data.y}%`,
								left: `${data.x}%`,
								position: "absolute",
							}}
							onClick={() => handleClick(index)}
						></div>
						{selectedIndex === index ? (
							isEditing ? (
								<div className="input-container">
									<span className="close-btn" onClick={handleClose}>
										<svg
											width="25"
											height="25"
											viewBox="0 0 25 25"
											fill="none"
											xmlns="http://www.w3.org/2000/svg"
										>
											<line
												x1="19.0001"
												y1="6.70711"
												x2="6.97926"
												y2="18.7279"
												stroke="#231F20"
												stroke-width="2"
											/>
											<line
												x1="18.6484"
												y1="18.7071"
												x2="6.62755"
												y2="6.68629"
												stroke="#231F20"
												stroke-width="2"
											/>
										</svg>
									</span>
									<input
										type="text"
										value={titleInput}
										onChange={(e) => setTitleInput(e.target.value)}
										placeholder={__("Enter title", "ga-tooltip")}
									/>
									<input
										type="text"
										value={descriptionInput}
										onChange={(e) => setDescriptionInput(e.target.value)}
										placeholder={__("Enter description", "ga-tooltip")}
									/>
									<input
										type="text"
										value={linkTitle}
										onChange={(e) => setLinkTitle(e.target.value)}
										placeholder={__("Link Title", "ga-tooltip")}
									/>
									<input
										type="url"
										value={linkHref}
										onChange={(e) => setLinkHref(e.target.value)}
										placeholder={__("Link URL", "ga-tooltip")}
									/>
									<select
										value={linkTarget}
										onChange={(e) => setLinkTarget(e.target.value)}
									>
										<option value="_self">
											{__("Same Tab", "ga-tooltip")}
										</option>
										<option value="_blank">
											{__("New Tab", "ga-tooltip")}
										</option>
									</select>

									<div className="default-open">
										<label htmlFor="defaultOpen">
											{__("Default Selected", "ga-tooltip")}
										</label>
										<input
											type="checkbox"
											id="defaultOpen"
											name="defaultOpen"
											checked={defaultOpen}
											onChange={(e) => setDefaultOpen(e.target.checked)}
										/>
									</div>

									<button className="save-btn" onClick={handleSave}>
										{__("Save", "ga-tooltip")}
									</button>
									<button
										className="delete-btn"
										onClick={() => handleDelete(index)}
									>
										{__("Delete", "ga-tooltip")}
									</button>
								</div>
							) : (
								<div className="description-box">
									<span className="close-btn" onClick={handleClose}>
										<svg
											width="25"
											height="25"
											viewBox="0 0 25 25"
											fill="none"
											xmlns="http://www.w3.org/2000/svg"
										>
											<line
												x1="19.0001"
												y1="6.70711"
												x2="6.97926"
												y2="18.7279"
												stroke="#231F20"
												stroke-width="2"
											/>
											<line
												x1="18.6484"
												y1="18.7071"
												x2="6.62755"
												y2="6.68629"
												stroke="#231F20"
												stroke-width="2"
											/>
										</svg>
									</span>
									<p className="font-demi">
										{data.title || __("Title", "ga-tooltip")}
									</p>
									<p>{data.description || __("Description", "ga-tooltip")}</p>
									<a
										className="underline"
										href={data.link?.href || "#"}
										target={data.link?.target || "_self"}
										rel="noopener noreferrer"
									>
										{data.link?.title || __("Click here", "ga-tooltip")}
									</a>
									<button className="edit-btn" onClick={handleEdit}>
										{__("Edit", "ga-tooltip")}
									</button>
								</div>
							)
						) : null}
					</div>
				))}
			</div>
		</div>
	);
}
