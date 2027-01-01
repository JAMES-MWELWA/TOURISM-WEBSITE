//changing background hero images 
const hero = document.querySelector(".hero");
const heroImages = [
    "../images/landmarksh.jpg",
    "../images/victoria%20falls.jpg",
    "../images/south-luangwa-safari.jpg",
    "../images/lower zambezi canoeing.webp",
    "../images/oip.webp"
];

if (hero) {
    let currentImage = 0;

    window.setInterval(() => {
        currentImage = (currentImage + 1) % heroImages.length;
        hero.style.backgroundImage = `url("${heroImages[currentImage]}")`;
    }, 3000);
}
// booking form popup
const openButtons = document.querySelectorAll(".booking-open");
const cancelButton = document.getElementById("booking-cancel");
const overlay = document.getElementById("booking-overlay");

if (overlay) {
    openButtons.forEach((button) => {
        button.addEventListener("click", () => {
            if (typeof overlay.showModal === "function") {
                overlay.showModal();
            } else {
                overlay.setAttribute("open", "");
            }
        });
    });

    if (cancelButton) {
        cancelButton.addEventListener("click", () => {
            overlay.close();
        });
    }

    overlay.addEventListener("click", (event) => {
        if (event.target === overlay) {
            overlay.close();
        }
    });
}

// contact form popup
const contactOpenButtons = document.querySelectorAll(".contact-open");
const contactCancelButton = document.getElementById("contact-cancel");
const contactOverlay = document.getElementById("contact-overlay");

if (contactOverlay) {
    contactOpenButtons.forEach((button) => {
        button.addEventListener("click", () => {
            if (typeof contactOverlay.showModal === "function") {
                contactOverlay.showModal();
            } else {
                contactOverlay.setAttribute("open", "");
            }
        });
    });

    if (contactCancelButton) {
        contactCancelButton.addEventListener("click", () => {
            contactOverlay.close();
        });
    }

    // card review ratings
    const reviewSummaries = document.querySelectorAll("[data-review-summary]");
    const reviewDialog = document.getElementById("review-dialog");
    const reviewForm = document.getElementById("review-form");
    const reviewStatus = document.getElementById("review-status");
    const reviewSubmit = document.getElementById("review-submit");
    const reviewApiUrl = "../api/reviews.php";

    function renderReviewSummary(summaryElement, review) {
        const average = Number(review.average_rating);
        const count = Number(review.review_count);
        const roundedRating = Math.round(average);
        const stars = summaryElement.querySelector(".review-stars");
        const countText = summaryElement.querySelector(".review-count");

        stars.textContent = `${"★".repeat(roundedRating)}${"☆".repeat(5 - roundedRating)}`;
        stars.setAttribute("aria-label", `${average.toFixed(1)} out of 5 stars`);
        countText.textContent = `${average.toFixed(1)} (${count} ${count === 1 ? "review" : "reviews"})`;
    }

    async function loadReviewSummaries() {
        try {
            const response = await fetch(reviewApiUrl, {
                headers: { Accept: "application/json" }
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || "Unable to load reviews.");
            }

            const reviews = new Map(
                result.reviews.map((review) => [`${review.item_type}:${review.item_key}`, review])
            );

            reviewSummaries.forEach((summaryElement) => {
                const key = `${summaryElement.dataset.reviewType}:${summaryElement.dataset.reviewKey}`;
                const review = reviews.get(key);
                if (review) {
                    renderReviewSummary(summaryElement, review);
                } else {
                    summaryElement.querySelector(".review-stars").textContent = "☆☆☆☆☆";
                    summaryElement.querySelector(".review-count").textContent = "No reviews yet";
                }
            });
        } catch (error) {
            console.error("Could not load card reviews.", error);
            reviewSummaries.forEach((summaryElement) => {
                summaryElement.querySelector(".review-count").textContent = "Reviews unavailable";
            });
        }
    }

    document.querySelectorAll(".review-open").forEach((button) => {
        button.addEventListener("click", () => {
            if (!reviewDialog || !reviewForm) {
                return;
            }

            reviewForm.reset();
            reviewStatus.textContent = "";
            reviewSubmit.disabled = false;
            document.getElementById("review-type").value = button.dataset.reviewType;
            document.getElementById("review-key").value = button.dataset.reviewKey;
            reviewDialog.showModal();
        });
    });

    const reviewCancel = document.getElementById("review-cancel");
    if (reviewCancel && reviewDialog) {
        reviewCancel.addEventListener("click", () => reviewDialog.close());
    }

    if (reviewForm && reviewDialog) {
        reviewForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            reviewSubmit.disabled = true;
            reviewStatus.textContent = "Submitting rating...";

            const formData = new FormData(reviewForm);
            try {
                const response = await fetch(reviewApiUrl, {
                    method: "POST",
                    headers: { "Content-Type": "application/json", Accept: "application/json" },
                    body: JSON.stringify({
                        itemType: formData.get("itemType"),
                        itemKey: formData.get("itemKey"),
                        reviewerName: formData.get("reviewerName"),
                        rating: Number(formData.get("rating"))
                    })
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.error || "Unable to submit your rating.");
                }

                const key = `${result.review.item_type}:${result.review.item_key}`;
                const summaryElement = Array.from(reviewSummaries).find(
                    (element) => `${element.dataset.reviewType}:${element.dataset.reviewKey}` === key
                );
                if (summaryElement) {
                    renderReviewSummary(summaryElement, result.review);
                }

                reviewStatus.textContent = "Thank you. Your rating has been saved.";
            } catch (error) {
                console.error("Could not submit card review.", error);
                reviewStatus.textContent = error.message;
                reviewSubmit.disabled = false;
            }
        });
    }

    if (reviewSummaries.length > 0) {
        loadReviewSummaries();
    }

    contactOverlay.addEventListener("click", (event) => {
        if (event.target === contactOverlay) {
            contactOverlay.close();
        }
    });
}
