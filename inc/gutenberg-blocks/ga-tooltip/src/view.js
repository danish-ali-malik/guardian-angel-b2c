document.addEventListener("DOMContentLoaded", () => {
	document.querySelectorAll(".wp-block-ga-ga-tooltip").forEach((block) => {
		const borderBoxes = block.querySelectorAll(".border-box");

		borderBoxes.forEach((box) => {
			box.addEventListener("click", (e) => {
				e.stopPropagation();

				if (box.classList.contains("selected")) {
					box.classList.remove("selected");
					const descriptionBox = box.querySelector(".description-box");
					if (descriptionBox) {
						descriptionBox.style.display = "none";
					}
					return;
				}

				const descriptionBox = box.querySelector(".description-box");
				if (descriptionBox) {
					block.querySelectorAll(".description-box").forEach((descBox) => {
						if (descBox !== descriptionBox) {
							descBox.style.display = "none";
						}
					});

					descriptionBox.style.display =
						descriptionBox.style.display === "none" ? "block" : "none";

					const selectedBox = block.querySelector(".border-box.selected");
					if (selectedBox) {
						selectedBox.classList.remove("selected");
					}
					box.classList.add("selected");

					const mainContainer = block.querySelector(".img-block");

					const descBoxRect = descriptionBox.getBoundingClientRect();

					const mainContainerRect = mainContainer.getBoundingClientRect();

					if (descBoxRect.right > mainContainerRect.right) {
						descriptionBox.style.position = "absolute";
						descriptionBox.style.left = `-${descBoxRect.width}px`;
					}

					if (descBoxRect.bottom > mainContainerRect.bottom) {
						descriptionBox.style.position = "absolute";
						descriptionBox.style.top = `-${descBoxRect.height + 20}px`;
					}
				}
			});
		});

		block.querySelectorAll(".description-box .close-btn").forEach((btn) => {
			btn.addEventListener("click", (e) => {
				e.stopPropagation();
				const descriptionBox = btn.closest(".description-box");
				if (descriptionBox) {
					descriptionBox.style.display = "none";
				}

				const selectedBox = btn.closest(".border-box.selected");
				if (selectedBox) {
					selectedBox.classList.remove("selected");
				}
			});
		});

		block.querySelectorAll(".description-box").forEach((descBox) => {
			descBox.addEventListener("click", (e) => {
				e.stopPropagation();
			});
		});
	});

	document.addEventListener("click", (e) => {
		document.querySelectorAll(".description-box").forEach((descBox) => {
			descBox.style.display = "none";
		});

		document.querySelectorAll(".border-box.selected").forEach((selectedBox) => {
			selectedBox.classList.remove("selected");
		});
	});

	const setImageDimensions = () => {
		if (window.innerWidth < 768) {
			document.querySelectorAll(".wp-block-ga-ga-tooltip").forEach((block) => {
				const img = block.querySelector(".img-block img");
				if (img) {
					const width = img.getAttribute("data-mobile-width");
					const height = img.getAttribute("data-mobile-height");
					img.style.width = width;
					img.style.height = height;
				}
			});
		} else {
			document
				.querySelectorAll(".wp-block-ga-ga-tooltip .img-block img")
				.forEach((img) => {
					img.style.width = "";
					img.style.height = "";
				});
		}
	};

	window.addEventListener("resize", setImageDimensions);

	window.addEventListener("load", setImageDimensions);
});
