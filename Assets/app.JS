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

    contactOverlay.addEventListener("click", (event) => {
        if (event.target === contactOverlay) {
            contactOverlay.close();
        }
    });
}
