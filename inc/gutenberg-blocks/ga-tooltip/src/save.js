import { useBlockProps } from "@wordpress/block-editor";

export default function Save({ attributes }) {
	const { borderData, imageUrl } = attributes;
	const gaTooltipDesktopWidth = attributes["ga-tooltip-desktop-width"];
	const gaTooltipDesktopHeight = attributes["ga-tooltip-desktop-height"];

	const gaTooltipDesktopWidthUnit = attributes["ga-tooltip-desktop-width-unit"];
	const gaTooltipDesktopHeightUnit = attributes["ga-tooltip-desktop-height-unit"];

	return (
		<div {...useBlockProps.save()} className="wp-block-ga-ga-tooltip">
			{imageUrl && (
				<div className="img-block">
					<img
						src={imageUrl}
						alt="Tooltip Image"
						width={gaTooltipDesktopWidth + gaTooltipDesktopWidthUnit}
						height={gaTooltipDesktopHeight + gaTooltipDesktopHeightUnit}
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
				<div
					key={index}
					className={`border-box ${data.defaultOpen ? "selected" : ""}`}
					data-x={data.x}
					data-y={data.y}
					style={{
						top: `${data.y}%`,
						left: `${data.x}%`,
						position: "absolute",
					}}
				>
					{data.description && (
						<div className="description-box" style={{ display: data.defaultOpen ? "block" : "none" }}>
							<span className="close-btn">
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
							<p className="font-demi">{data.title || "Title"}</p>
							<p className="copy-sm">{data.description || "Description"}</p>
							<a
								className="underline"
								href={data.link?.href || "#"}
								target={data.link?.target || "_self"}
								rel="noopener noreferrer"
							>
								{data.link?.title || "Click here"}
							</a>
						</div>
					)}
				</div>
			))}
		</div>
	);
}
