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

    // Cycles the hero background through the available images.
    window.setInterval(() => {
        currentImage = (currentImage + 1) % heroImages.length;
        hero.style.backgroundImage = `url("${heroImages[currentImage]}")`;
    }, 3000);
}

// Connects a dialog to its open buttons, cancel button, and backdrop.
function setupDialog(dialogId, triggerSelector, cancelButtonId, onOpen) {
    const dialog = document.getElementById(dialogId);
    if (!dialog) {
        return null;
    }

    // Closes the dialog with native behavior or removes its open attribute.
    function closeDialog() {
        if (typeof dialog.close === "function") {
            dialog.close();
        } else {
            dialog.removeAttribute("open");
        }
    }

    document.querySelectorAll(triggerSelector).forEach((button) => {
        // Runs optional setup, then opens the dialog.
        button.addEventListener("click", () => {
            if (onOpen) {
                onOpen(button);
            }

            if (typeof dialog.showModal === "function") {
                dialog.showModal();
            } else {
                dialog.setAttribute("open", "");
            }
        });
    });

    const cancelButton = document.getElementById(cancelButtonId);
    if (cancelButton) {
        cancelButton.addEventListener("click", closeDialog);
    }

    // Closes the dialog when the user clicks its backdrop.
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) {
            closeDialog();
        }
    });

    return dialog;
}

setupDialog("booking-overlay", ".booking-open", "booking-cancel");
setupDialog("contact-overlay", ".contact-open", "contact-cancel");

const reviewSummaries = document.querySelectorAll("[data-review-summary]");
const reviewForm = document.getElementById("review-form");
const reviewStatus = document.getElementById("review-status");
const reviewSubmit = document.getElementById("review-submit");
const reviewApiUrl = "../api/reviews.php";

// Displays a card's average rating, stars, and review count.
function renderReviewSummary(summaryElement, review) {
    const average = Number(review.average_rating);
    const count = Number(review.review_count);
    const stars = summaryElement.querySelector(".review-stars");
    const countText = summaryElement.querySelector(".review-count");

    stars.textContent = `${"★".repeat(Math.round(average))}${"☆".repeat(5 - Math.round(average))}`;
    stars.setAttribute("aria-label", count ? `${average.toFixed(1)} out of 5 stars` : "No ratings yet");
    countText.textContent = count
        ? `${average.toFixed(1)} (${count} ${count === 1 ? "review" : "reviews"})`
        : "No reviews yet";
}

// Finds the review summary belonging to a card.
function findReviewSummary(itemType, itemKey) {
    return Array.from(reviewSummaries).find(
        (element) => element.dataset.reviewType === itemType && element.dataset.reviewKey === itemKey
    );
}

// Fetches review summaries and updates all reviewable cards.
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
            renderReviewSummary(summaryElement, reviews.get(key) || {
                average_rating: 0,
                review_count: 0
            });
        });
    } catch (error) {
        console.error("Could not load card reviews.", error);
        reviewSummaries.forEach((summaryElement) => {
            summaryElement.querySelector(".review-count").textContent = "Reviews unavailable";
        });
    }
}

// Resets the rating form and associates it with the selected card.
const reviewDialog = setupDialog("review-dialog", ".review-open", "review-cancel", (button) => {
    if (!reviewForm || !reviewStatus || !reviewSubmit) {
        return;
    }

    reviewForm.reset();
    reviewStatus.textContent = "";
    reviewSubmit.disabled = false;
    document.getElementById("review-type").value = button.dataset.reviewType;
    document.getElementById("review-key").value = button.dataset.reviewKey;
});

if (reviewForm && reviewDialog && reviewStatus && reviewSubmit) {
    // Saves the submitted rating and updates the corresponding card.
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

            const summaryElement = findReviewSummary(
                result.review.item_type,
                result.review.item_key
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
