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
