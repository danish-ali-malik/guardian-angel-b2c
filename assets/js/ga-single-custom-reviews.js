jQuery(document).ready(function ($) {
 
  let loadedReviews = false;
  // Get the number of reviews per page from the server
  let reviewsPerPage = ga_cr_ajax.reviews_per_page || 10; // Default to 10 if not set

  // Function to activate the reviews tab
  function activateReviewsTab() {
    $('.ga_cr_reviews_tab a[href="#tab-ga_cr_reviews"]').trigger("click");
    // also scroll to the reviews tab
    $('.ga-cr-reviews-content-wrapper')[0].scrollIntoView({ behavior: 'smooth' });
  }

  // Function to load reviews and set the flag
  function loadReviewsAndSetFlag(offset) {
    if (!loadedReviews) {
      loadReviews(offset || 0);
      loadedReviews = true;
      return true; // Reviews were loaded
    }
    return false; // Reviews were already loaded
  }

  // Check if we should load reviews immediately
  function checkAndLoadInitialReviews() {
    // If reviews tab is active or URL has the reviews hash
    if ($('.ga_cr_reviews_tab').hasClass('active') || 
        window.location.hash === "#tab-ga_cr_reviews" || 
        window.location.hash === "#leave-a-review") {
      
      // Load reviews if not already loaded
      loadReviewsAndSetFlag(0);
      
      // If hash is #tab-ga_cr_reviews, also make sure the tab is active
      if (window.location.hash === "#tab-ga_cr_reviews") {
        activateReviewsTab();
      }
      
      // If hash is #leave-a-review, open the review popup
      if (window.location.hash === "#leave-a-review") {
        activateReviewsTab();
        $(".ga-review-popup-wrapper").show().addClass("active");
      }
    }
  }

  // Run on page load with a slight delay to ensure DOM is fully processed
  setTimeout(checkAndLoadInitialReviews, 100);
  
  // Also check for hash changes
  $(window).on('hashchange', function() {
    checkAndLoadInitialReviews();
  });

  // Load initial reviews on the first click of the Reviews tab
  $('a[href="#tab-ga_cr_reviews"]').on("click", function () {
    loadReviewsAndSetFlag(0);
  });

  // Handle "leave a review" links - updated to work with multiple elements
  $('.ga-toggle-review-popup-wrapper').each(function() {
    $(this).on("click", function (e) {
      e.preventDefault(); // Prevent default anchor behavior
      activateReviewsTab();
      $(".ga-review-popup-wrapper").show().addClass("active");
    });
  });

  // Remove this conflicting handler or update it to use addClass instead of toggleClass
  $(".ga-review-this-product .ga-toggle-review-popup-wrapper").off("click");

  // Wait for the document to fully load
  $(window).on("load", function () {
    // Check again after window load
    checkAndLoadInitialReviews();
  });

  // Handle woocommerce review link
  $(".woocommerce-review-link").on("click", function (e) {
    $('.ga_cr_reviews_tab a[href="#tab-ga_cr_reviews"]').trigger("click");
  });

  let selectedMentions = [];

  // Function to load reviews with AJAX
  function loadReviews(offset) {
    // Ensure offset is an integer
    offset = parseInt(offset, 10) || 0;
    
    $.ajax({
      url: ga_cr_ajax.ajax_url,
      type: "POST",
      data: {
        action: "ga_cr_load_more_reviews",
        product_id: ga_cr_ajax.product_id,
        nonce: ga_cr_ajax.nonce,
        offset: offset,
        mentions: selectedMentions,
      },
      success: function (response) {
        if (response.success && response.data.html) {
          if (offset === 0) {
            // Reset the reviews content for new filters
            $("#ga_cr_reviews_content").html(response.data.html);
          } else {
            // Append the HTML for subsequent loads
            $("#ga_cr_reviews_content").append(response.data.html);
          }

          // Manage the filters display
          const filtersContainer = $(".mentioned-filter");
          const countContainer = $(".count-matched-reviews .count");
          filtersContainer.empty(); // Clear previous filters
          if (selectedMentions.length > 0) {
            $(".clear-mention-filter").show();
            selectedMentions.forEach((mention) => {
              filtersContainer.append(`<span>${mention}</span>`);
            });

            countContainer.text(`${response.data.count} Matching Reviews`);
          } else {
            $(".clear-mention-filter").hide();
          }

          // Show or hide Load More button based on if more reviews are available
          if (response.data.has_more) {
            // Get the next offset from the server response
            const nextOffset = response.data.next_offset || (offset + parseInt(reviewsPerPage, 10));
            
            // Make sure the button exists and is visible
            if ($("#ga_cr_load_more_reviews").length === 0) {
              // If button doesn't exist, create it
              const loadMoreBtn = `
                <button id="ga_cr_load_more_reviews" class="load-more" data-offset="${nextOffset}">
                  Read More Reviews
                  <span class="right-icon">
                    <svg width="16" height="16" viewBox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <mask id="path-1-inside-1_2102_9684" fill="white">
                      <path d="M11.6865 0.506836L23.0002 11.8205L11.6865 23.1343L0.372815 11.8205L11.6865 0.506836Z"/>
                      </mask>
                      <path d="M23.0002 11.8205L24.4144 13.2348L25.8287 11.8205L24.4144 10.4063L23.0002 11.8205ZM10.2723 1.92105L21.586 13.2348L24.4144 10.4063L13.1007 -0.907378L10.2723 1.92105ZM21.586 10.4063L10.2723 21.72L13.1007 24.5485L24.4144 13.2348L21.586 10.4063Z" fill="#231F20" mask="url(#path-1-inside-1_2102_9684)"/>
                    </svg>
                  </span>
                  <span class="load-more-loader" style="display: none;">
                    <svg viewBox="-25 -25 50 50" width="18"><circle r="20" fill="none" stroke="#000" stroke-width="5" stroke-dasharray="31 31"><animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform></circle></svg>
                  </span>
                </button>
              `;
              $(".btn-block").html(loadMoreBtn);
            } else {
              // If button exists, update its data-offset and show it
              $("#ga_cr_load_more_reviews")
                .show()
                .data("offset", nextOffset)
                .attr("data-offset", nextOffset); // Also update the attribute for consistency
            }
            
            $(".load-more-loader").hide(); // Hide loader
            $(".right-icon").show(); // Show the right arrow
          } else {
            $("#ga_cr_load_more_reviews").hide();
          }
        } else {
          $("#ga_cr_load_more_reviews").hide(); // No more reviews to load
          $(".load-more-loader").hide(); // Hide loader
          $(".right-icon").show(); // Show the right arrow
        }
      },
      error: function() {
        // Handle AJAX errors
        $("#ga_cr_load_more_reviews").hide();
        $(".load-more-loader").hide();
        $(".right-icon").show();
        console.error("Error loading reviews");
      }
    });
  }

  // Load more reviews on button click - using event delegation
  $(document).on("click", "#ga_cr_load_more_reviews", function () {
    let offset = parseInt($(this).data("offset"), 10) || 0;
    loadReviews(offset); // Load next set of reviews
    $(".load-more-loader").show(); // Show loader
    $(".right-icon").hide(); // Hide the right arrow icon
  });

  // Handle mention clicks
  $(".reviews-mention").on("click", function () {
    const mention = $(this).text();
    const mentionsLoader = `Loading Reviews <svg viewBox="-25 -25 50 50" width="18">
												<circle r="20" fill="none" stroke="#000" stroke-width="5" stroke-dasharray="31 31">
													<animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform>
												</circle></svg>`;

    // Toggle mention selection
    if ($(this).hasClass("active")) {
      $(this).removeClass("active");
      selectedMentions = selectedMentions.filter((item) => item !== mention);
    } else {
      $(this).addClass("active");
      selectedMentions.push(mention);
    }

    // load mentionsLoader into the mentions-loader
    $("#ga_cr_reviews_content").html(mentionsLoader);

    // Reload reviews with selected mentions
    loadReviews(0); // Reset offset to 0
  });

  // Clear mention filters
  $(".clear-mention-filter").on("click", function () {
    // Reset mentions and reload reviews
    selectedMentions = [];
    $(".reviews-mention").removeClass("active");
    $(".mentioned-filter").empty(); // Clear filter display
    $(this).hide(); // Hide the clear button
    //clear the count of matched reviews
    $(".count-matched-reviews .count").text("");

    loadReviews(0); // Reload all reviews without filters
  });

  //on click of ga-toggle-review-by-feature" show the ga-review-by-feature
  $(".ga-toggle-review-by-feature .toggle-link").on("click", function () {
    //hide the this
    $(this).hide();
    $(".ga-review-by-feature").show();
  });

  //on click of ga-toggle-review-by-feature-item show the ga-review-by-feature-item
  $(".ga-toggle-review-by-feature-item").on("click", function () {
    $(this).hide();
    $(".ga-review-by-feature-item").show();
  });

  //on click of ga-review-popup-tab-question show the ga-review-popup-question-form
  $(".ga-review-popup-tab-question").on("click", function () {
    $(".ga-review-popup-question-wrapper").show();
    $(".ga-review-popup-form-wrapper").hide();
    $(".ga-review-popup-tab-question").addClass("active");
    $(".ga-review-popup-tab").removeClass("active");
  });

  //on click of ga-review-popup-tab-review show the ga-review-popup-review-form
  $(".ga-review-popup-tab").on("click", function () {
    $(".ga-review-popup-form-wrapper").show();
    $(".ga-review-popup-question-wrapper").hide();
    $(".ga-review-popup-tab").addClass("active");
    $(".ga-review-popup-tab-question").removeClass("active");
  });


  $(".ga-review-this-product .ga-toggle-review-popup-wrapper").on(
    "click",
    function () {
      $(".ga-review-popup-wrapper").show().toggleClass("active");
    }
  );

  $(".ga-review-this-product .ga-review-popup-close").on("click", function () {
    $(".ga-review-popup-wrapper").hide().removeClass("active");
  });

  // Star click logic remains the same
  $(".ga-review-popup-wrapper .ga-review-popup-stars .star").on(
    "click",
    function () {
      const $this = $(this);
      const ratingValue = $this.data("value");
      const $starsContainer = $this.closest(".ga-review-popup-stars");

      // Set selected state
      $starsContainer.find(".star").each(function () {
        const currentStarValue = $(this).data("value");
        if (currentStarValue <= ratingValue) {
          $(this).addClass("star-selected");
        } else {
          $(this).removeClass("star-selected");
        }
      });
    }
  );

  // Add event listeners for all .ga-review-popup-stars containers
  document
    .querySelectorAll(".ga-review-popup-stars")
    .forEach((starContainer) => {
      const stars = starContainer.querySelectorAll("svg path"); // Select stars within the container

      stars.forEach((star, index) => {
        star.addEventListener("mouseenter", () => {
          // Fill all stars up to the hovered one in the same container
          for (let i = 0; i <= index; i++) {
            stars[i].style.fill = "#CC2027";
            stars[i].style.stroke = "#CC2027";
          }
        });

        star.addEventListener("mouseleave", () => {
          // Revert all stars in the same container to default
          stars.forEach((s) => {
            s.style.fill = ""; // Revert to default
            s.style.stroke = ""; // Revert to default
          });
        });
      });
    });

  // File upload logic
  $(".ga-review-popup-wrapper #ga_review_photos").on("change", function (e) {
    const files = e.target.files;
    const maxFiles = 5;
    const maxFileSize = 5 * 1024 * 1024; // 5MB in bytes
    const allowedExtensions = ["png", "jpg", "jpeg", "gif", "webp"];
    const $previewContainer = $(
      ".ga-review-popup-wrapper .image-preview-container"
    );
    const $errorContainer = $(".ga-review-popup-wrapper .file-upload-error");

    $previewContainer.empty(); // Clear any previous thumbnails
    $errorContainer.text(""); // Clear previous error messages

    if (files.length > maxFiles) {
      $errorContainer.text(`You can only upload up to ${maxFiles} images.`);
      $(this).val(""); // Reset the input field
      return;
    }

    Array.from(files).forEach((file, index) => {
      const fileExtension = file.name.split(".").pop().toLowerCase();
      if (!allowedExtensions.includes(fileExtension)) {
        $errorContainer.text(
          `Invalid file type. Only ${allowedExtensions.join(", ")} are allowed.`
        );
        $(this).val(""); // Reset the input field
        return;
      }

      // if (file.size > maxFileSize) {
      //   $errorContainer.text(`File size should not exceed 5MB.`);
      //   $(this).val(""); // Reset the input field
      //   return;
      // }

      if (index < maxFiles) {
        const reader = new FileReader();
        reader.onload = function (e) {
          const imgElement = $(
            `<img src="${e.target.result}" class="uploaded-image-thumbnail" width="100" height="100" alt="Uploaded Image"/>`
          );
          $previewContainer.append(imgElement);
        };
        reader.readAsDataURL(file);
      }
    });
  });

  $('input[name="upload_type"]').on("change", function () {
    if ($(this).val() === "photo") {
      $(".photo-upload").show();
      $(".video-upload").hide();
    } else if ($(this).val() === "video") {
      $(".photo-upload").hide();
      $(".video-upload").show();
    }
  });

  // Modified form submission handler
  $(".ga-review-popup-wrapper .ga-review-popup-form").on(
    "submit",
    async function (e) {
      e.preventDefault();

      // Reset error messages and progress bars
      $(".file-upload-error").text("");
      $(".progress-bar").css("width", "0%");
      $(".video-progress-bar-fill").css("width", "0%");
      $(".progress-status").text("");
      $(".video-progress-status").text("");

      // Show main progress bar and loader
      $(".ga-review-popup-wrapper .progress-bar-wrapper").show();
      $(".ga-review-popup-wrapper .ga-review-loader").show();

      // Get selected upload type
      const uploadType = $('input[name="upload_type"]:checked').val();

      try {
        // Initial submission to get submission key
        const initialData = new FormData(this);
        initialData.append("action", "ga_cr_submit_review");
        initialData.append("nonce", ga_cr_ajax.nonce);
        initialData.append("product_id", ga_cr_ajax.product_id);
        initialData.append("submission_stage", "initial");

        // Gather ratings
        const ratings = {};
        $(".ga-review-popup-wrapper .ga-review-popup-rating").each(function () {
          const category = $(this).find(".star").first().data("category");
          const ratingValue = $(this).find(".star.star-selected").length;
          ratings[category] = ratingValue;
        });
        initialData.append("ratings", JSON.stringify(ratings));

        const initialResponse = await $.ajax({
          url: ga_cr_ajax.ajax_url,
          type: "POST",
          data: initialData,
          dataType: "json",
          cache: false,
          processData: false,
          contentType: false,
        });

        if (!initialResponse.success) {
          throw new Error(initialResponse.data.message);
        }

        const submissionKey = initialResponse.data.submission_key;

        // Handle file upload based on selected type
        if (uploadType === "video") {
          const videoFile = $("#ga_video_review")[0]?.files[0];
          if (videoFile) {
            await handleVideoUpload(videoFile, submissionKey);
          }
        } else {
          const photoFiles = $("#ga_review_photos")[0]?.files;
          if (photoFiles.length) {
            await handlePhotoUpload(photoFiles, submissionKey);
          }
        }

        // Final submission
        await finalSubmit(submissionKey);
      } catch (error) {
        $(".file-upload-error").text(error.message);
        $(".ga-review-popup-wrapper .progress-bar-wrapper").hide();
        $(".ga-review-popup-wrapper .ga-review-loader").hide();
      }
    }
  );

  // Handle video upload
  async function handleVideoUpload(videoFile, submissionKey) {
    // Validate video
    const maxSize = 256 * 1024 * 1024; // 256MB
    const allowedTypes = [
      "video/mp4",
      "video/quicktime",
      "video/x-msvideo",
      "video/avi",
      "video/mpeg",
      "video/webm",
      "video/ogg",
      "video/3gpp",
      "video/3gpp2",
      "video/x-flv",
      "video/x-matroska",
    ];

    if (videoFile.size > maxSize) {
      throw new Error("Video file is too large. Maximum size is 100MB.");
    }

    if (!allowedTypes.includes(videoFile.type)) {
      throw new Error(
        "Invalid video format. Please upload MP4, MOV, AVI, MPEG, WebM, OGG, 3GPP, FLV or MKV files."
      );
    }

    // Show video progress bar
    $(".video-progress-bar-container").show();
    $(".video-progress-status").text("Uploading video...");

    const videoData = new FormData();
    videoData.append("action", "ga_cr_submit_review");
    videoData.append("nonce", ga_cr_ajax.nonce);
    videoData.append("submission_stage", "upload_video");
    videoData.append("submission_key", submissionKey);
    videoData.append("ga_video_review", videoFile);

    const response = await $.ajax({
      url: ga_cr_ajax.ajax_url,
      type: "POST",
      data: videoData,
      dataType: "json",
      cache: false,
      processData: false,
      contentType: false,
      xhr: function () {
        const xhr = new window.XMLHttpRequest();
        xhr.upload.addEventListener(
          "progress",
          function (evt) {
            if (evt.lengthComputable) {
              const percentComplete = (evt.loaded / evt.total) * 100;
              updateProgress(percentComplete, "video");
            }
          },
          false
        );
        return xhr;
      },
    });

    if (!response.success) {
      throw new Error(response.data.message);
    }

    $(".video-progress-status").text("Video upload complete!");
  }

  // Handle photo upload
  async function handlePhotoUpload(photoFiles, submissionKey) {
    if (photoFiles.length > 5) {
      throw new Error("Maximum 5 photos allowed");
    }

    const photoData = new FormData();
    photoData.append("action", "ga_cr_submit_review");
    photoData.append("nonce", ga_cr_ajax.nonce);
    photoData.append("submission_stage", "upload_photos");
    photoData.append("submission_key", submissionKey);

    const compressedFiles = await Promise.all(
      Array.from(photoFiles).map((file) => compressImage(file))
    );

    // Add compressed photo files
    compressedFiles.forEach((file) => {
      photoData.append("ga_review_photos[]", file);
    });

    const response = await $.ajax({
      url: ga_cr_ajax.ajax_url,
      type: "POST",
      data: photoData,
      dataType: "json",
      cache: false,
      processData: false,
      contentType: false,
      xhr: function () {
        const xhr = new window.XMLHttpRequest();
        xhr.upload.addEventListener(
          "progress",
          function (evt) {
            if (evt.lengthComputable) {
              const percentComplete = (evt.loaded / evt.total) * 100;
              updateProgress(percentComplete, "photo");
            }
          },
          false
        );
        return xhr;
      },
    });

    if (!response.success) {
      throw new Error(response.data.message);
    }
  }

  // Update progress bars
  function updateProgress(percent, type) {
    const roundedPercent = Math.round(percent);

    if (type === "video") {
      $(".video-progress-bar-fill").css("width", roundedPercent + "%");
      // $(".video-progress-status").text(`Uploading video: ${roundedPercent}%`);
      $(".video-progress-status").text(`Uploading video...`);
      // Update main progress bar to reflect video progress as 80% of total
      $(".progress-bar").css("width", roundedPercent * 0.8 + "%");
      $(".progress-status").text("Uploading video...");
    } else {
      $(".progress-bar").css("width", roundedPercent + "%");
      // $(".progress-status").text(`Uploading photos: ${roundedPercent}%`);
      $(".progress-status").text(`Uploading photos...`);
    }
  }

  // Final submission
  async function finalSubmit(submissionKey) {
    const finalData = new FormData();
    finalData.append("action", "ga_cr_submit_review");
    finalData.append("nonce", ga_cr_ajax.nonce);
    finalData.append("submission_stage", "final_submit");
    finalData.append("submission_key", submissionKey);

    const response = await $.ajax({
      url: ga_cr_ajax.ajax_url,
      type: "POST",
      data: finalData,
      dataType: "json",
      cache: false,
      processData: false,
      contentType: false,
    });

    if (response.success) {
      // Reset form and show success message
      $(".ga-review-popup-wrapper .ga-review-popup-form")[0].reset();
      $(".ga-review-popup-wrapper .progress-bar-wrapper").hide();
      $(".ga-review-popup-wrapper .image-preview-container").empty();
      $(".ga-review-popup-wrapper .star").removeClass("star-selected");
      $(".ga-review-popup-wrapper .review-form-notices").html(
        '<p class="review-form-success">Review submitted successfully!</p>'
      );
      $(".ga-review-popup-form-wrapper form").hide();
      $(".ga-review-popup-form .ga-review-loader").hide();
    } else {
      throw new Error(response.data.message);
    }
  }

  /* Questions review submission */
  $(".ga-review-popup-question-form").on("submit", function (e) {
    e.preventDefault();

    $(this).find(".ga-question-loader").show();

    // Clear previous notices.
    $(".review-question-form-notices").html("");

    // Collect form data.
    var formData = {
      action: "guardian_angel_submit_question",
      nonce: ga_cr_ajax.nonce,
      product_id: ga_cr_ajax.product_id,
      question: $('textarea[name="question"]').val(),
      name: $('input[name="question_name"]').val(),
      email: $('input[name="question_email"]').val(),
    };

    // Simple validation.
    if (!formData.question || !formData.name || !formData.email) {
      $(".review-question-form-notices").html(
        '<p class="error-message">All fields are required.</p>'
      );
      $(".ga-review-popup-question-form .ga-question-loader").hide();
      return;
    }

    // Submit AJAX request.
    $.ajax({
      type: "POST",
      url: ga_cr_ajax.ajax_url,
      data: formData,
      success: function (response) {
        if (response.success) {
          $(".review-question-form-notices").html(
            '<p class="success-message">' + response.data.message + "</p>"
          );
          $(".ga-review-popup-question-form")[0].reset();
          //hide the form
          $(".ga-review-popup-question-wrapper form").hide();

          //hide the loader
          $(".ga-review-popup-question-form .ga-question-loader").hide();
        } else {
          $(".review-question-form-notices").html(
            '<p class="error-message">' + response.data.message + "</p>"
          );
          //hide the loader
          $(".ga-review-popup-question-form .ga-question-loader").hide();
        }
      },
      error: function () {
        $(".review-question-form-notices").html(
          '<p class="error-message">An unexpected error occurred. Please try again.</p>'
        );
      },
    });
  });

  // Handle button click
  $(".question-search-button").on("click", function() {
    performQuestionSearch();
    let loaderhtml = '<div class="ga-review-loader" style="margin-top: 32px;display: flex;align-items: center;justify-content: center;">\
											<svg viewBox="-25 -25 50 50" width="18">\
												<circle r="20" fill="none" stroke="#000" stroke-width="5" stroke-dasharray="31 31">\
													<animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform>\
												</circle>\
											</svg></div>';
    $(".ga-questions").html(loaderhtml);
  });

  // Handle Enter key press on input
  $(".question-search-input").on("keypress", function(e) {
    if (e.which === 13) { // Enter key code
      e.preventDefault(); // Prevent form submission if within a form
      performQuestionSearch();
      let loaderhtml = '<div class="ga-review-loader" style="margin-top: 32px;display: flex;align-items: center;justify-content: center;">\
											<svg viewBox="-25 -25 50 50" width="18">\
												<circle r="20" fill="none" stroke="#000" stroke-width="5" stroke-dasharray="31 31">\
													<animateTransform attributeName="transform" type="rotate" by="360" dur=".8s" repeatCount="indefinite"></animateTransform>\
												</circle>\
											</svg></div>';
    $(".ga-questions").html(loaderhtml);
    }
  });

  function performQuestionSearch() {
    var searchTerm = $(".question-search-input").val().trim();

    $.ajax({
      url: ga_cr_ajax.ajax_url,
      type: "POST",
      data: {
        action: "ga_search_questions",
        search_term: searchTerm,
        product_id: ga_cr_ajax.product_id,
        nonce: ga_cr_ajax.nonce,
      },
      success: function (response) {
        if (response.success) {
          // Replace questions with search results
          $(".ga-questions").html(response.data);

          // If no results, show a message
          if (response.data.trim() === "") {
            $(".ga-questions").html("<p>No matching questions found.</p>");
          }
        } else {
          $(".ga-questions").html("<p>Error searching questions.</p>");
        }
      },
      error: function () {
        $(".ga-questions").html("<p>Error searching questions.</p>");
      },
    });
  }

  function compressImage(
    file,
    maxWidth = 1200,
    maxHeight = 1200,
    quality = 0.85
  ) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onload = (event) => {
        const img = new Image();
        img.src = event.target.result;
        img.onload = () => {
          const canvas = document.createElement("canvas");
          let width = img.width;
          let height = img.height;

          // Calculate new dimensions
          if (width > height) {
            if (width > maxWidth) {
              height *= maxWidth / width;
              width = maxWidth;
            }
          } else {
            if (height > maxHeight) {
              width *= maxHeight / height;
              height = maxHeight;
            }
          }

          canvas.width = width;
          canvas.height = height;

          const ctx = canvas.getContext("2d");
          ctx.drawImage(img, 0, 0, width, height);

          canvas.toBlob(
            (blob) => {
              resolve(
                new File([blob], file.name, {
                  type: "image/webp",
                  lastModified: Date.now(),
                })
              );
            },
            "image/webp",
            quality
          );
        };
      };
      reader.onerror = (error) => reject(error);
    });
  }

  // Handle upload type toggle
  $('input[name="upload_type"]').on("change", function () {
    const selectedType = $(this).val();
    if (selectedType === "photo") {
      $(".photo-upload").show();
      $(".video-upload").hide();
      // Clear video input when switching to photo
      $("#ga_video_review").val("");
    } else {
      $(".photo-upload").hide();
      $(".video-upload").show();
      // Clear photo input when switching to video
      $("#ga_review_photos").val("");
      $(".image-preview-container").empty();
    }
  });
});

jQuery(document).ready(function ($) {

  const ga_cr_reviews_carousel = document.querySelector(
    "#ga_cr_reviews_carousel"
  );
  if (ga_cr_reviews_carousel) {
    new Carousel(ga_cr_reviews_carousel, {
      slidesPerPage: 3,
      Dots: false,
      arrows: true,
    });
  }

  const ga_cr_video_reviews_carousel = document.querySelector(
    "#ga_cr_video_reviews_carousel"
  );
  if (ga_cr_video_reviews_carousel) {
    new Carousel(ga_cr_video_reviews_carousel, {
      slidesPerPage: 3,
      Dots: false,
      arrows: true,
    });
  }


});

// document.addEventListener('DOMContentLoaded', function() {
//   // Wait a bit to ensure WooCommerce tabs are initialized
//   setTimeout(function() {
//     const tabsUl = document.querySelector('.wc-tabs');
//     if (tabsUl && !window.location.hash) {  // Only proceed if no hash in URL
//       // First remove active class and aria-selected from all li elements
//       const allTabs = tabsUl.querySelectorAll('li');
//       allTabs.forEach(function(tab) {
//         tab.classList.remove('active');
//         tab.setAttribute('aria-selected', 'false');
//         // Also remove active from any nested elements
//         const tabLink = tab.querySelector('a');
//         if (tabLink) {
//           tabLink.classList.remove('active');
//         }
//       });

//       // Then set active class and aria-selected on the description tab
//       const msDescriptionTab = tabsUl.querySelector('.ms_description_tab_tab');
//       if (msDescriptionTab) {
//         msDescriptionTab.classList.add('active');
//         msDescriptionTab.setAttribute('aria-selected', 'true');
//         // Also activate the link inside the tab
//         const tabLink = msDescriptionTab.querySelector('a');
//         if (tabLink) {
//           tabLink.classList.add('active');
//         }
//       }
//     }
//   }, 100);  // Small delay to ensure WooCommerce tabs are ready
// });

