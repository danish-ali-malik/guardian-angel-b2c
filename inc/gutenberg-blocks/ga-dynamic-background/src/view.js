
/* eslint-disable no-console */

//.wp-block-ga-ga-dynamic-background has a data attribute of data-mobile-image which have url of the image i want to atake that url and add that to the background image of the div with class .wp-block-ga-ga-dynamic-background

document.addEventListener("DOMContentLoaded", function () {
    function updateBackground() {
        const dynamicBackgrounds = document.querySelectorAll(".wp-block-ga-ga-dynamic-background");

        dynamicBackgrounds.forEach(function (dynamicBackground) {
            const mobileImage = dynamicBackground.getAttribute("data-mobile-image");
            const desktopImage = dynamicBackground.getAttribute("data-desktop-image");

            if(!mobileImage) {
                dynamicBackground.style.backgroundImage = `url(${desktopImage})`;
                return;
            }

            if (window.innerWidth <= 768) {
                dynamicBackground.style.backgroundImage = `url(${mobileImage})`;
            } else {
                dynamicBackground.style.backgroundImage = `url(${desktopImage})`;
            }
        });
    }

    window.addEventListener("resize", updateBackground);

    // Call the function initially to set the background based on the window size
    updateBackground();
});

/* eslint-enable no-console */
