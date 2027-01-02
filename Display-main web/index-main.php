<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiyende Travel & Tours | Explore Zambia & Beyond</title>
    <link rel="stylesheet" href="../Assets/style-main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="../Assets/app.JS" defer></script>
</head>
<body>

    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="#" class="logo">Tiyende<span>Tours</span></a>
            <nav class="nav-links">
                <a href="#home">Home</a>
                <a href="#packages">Packages</a>                
                <a href="#accommodation">Accommodation</a>
                <a href="#about">About</a>
                <a href="#contact" class="contact-open">Contact</a>
                <a href="../Auth/login-page.html"><span>Login</span></a>
            </nav>
        </div>
    </header>
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1>Discover the Wild Beauty of Zambia</h1>
            <p>Experience unforgettable safaris, breathtaking waterfalls, and rich cultural heritage with Tiyende Travel & Tours.</p>
            <a href="#packages" class="btn btn-primary">Explore Packages</a>
        </div>
    </section>

    <!-- Featured Packages Section -->
    <section id="packages" class="packages-section">
        <div class="container">
            <h2 class="section-title">Our Featured Packages</h2>
            <div class="packages-grid">
                
                <!-- Package 1 -->
                <div class="package-card">
                    <div class="package-img img-victoria-falls">
                        <!-- Standard placeholder image -->
                        <img src="../images/victoria falls.jpg" alt="Victoria Falls">
                    </div>
                    <div class="package-info">
                        <h3>Mosi-oa-Tunya Getaway</h3>
                        <p>Experience the smoke that thunders with a guided tour of Victoria Falls, a sunset cruise, and helicopter flights.</p>
                        <div class="review-row">
                            <div class="review-summary" data-review-summary data-review-type="package" data-review-key="mosi-oa-tunya-getaway">
                                <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
                                <span class="review-count">Loading reviews...</span>
                            </div>
                            <button type="button" class="btn btn-secondary review-open" data-review-type="package" data-review-key="mosi-oa-tunya-getaway">Rate</button>
                        </div>
                        <div class="package-meta">
                            <span class="price">$350</span>
                            <button type="button" class="btn btn-secondary booking-open">Book Now</button>
                        </div>
                    </div>
                </div>

                <!-- Package 2 -->
                <div class="package-card">
                    <div class="package-img">
                        <img src="../images/south-luangwa-safari.jpg" alt="South Luangwa Safari">
                    </div>
                    <div class="package-info">
                        <h3>South Luangwa Safari</h3>
                        <p>Get up close with Zambia's incredible wildlife on world-renowned walking safaris and night game drives.</p>
                        <div class="review-row">
                            <div class="review-summary" data-review-summary data-review-type="package" data-review-key="south-luangwa-safari">
                                <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
                                <span class="review-count">Loading reviews...</span>
                            </div>
                            <button type="button" class="btn btn-secondary review-open" data-review-type="package" data-review-key="south-luangwa-safari">Rate</button>
                        </div>
                        <div class="package-meta">
                            <span class="price">$580</span>
                            <button type="button" class="btn btn-secondary booking-open">Book Now</button>
                        </div>
                    </div>
                </div>

                <!-- Package 3 -->
                <div class="package-card">
                    <div class="package-img">
                        <img src="../images/lower zambezi canoeing.webp" alt="Lower Zambezi Canoeing">
                    </div>
                    <div class="package-info">
                        <h3>Lower Zambezi Adventure</h3>
                        <p>A perfect mix of luxury lodging, tiger fishing, and peaceful canoeing along the majestic Zambezi River.</p>
                        <div class="review-row">
                            <div class="review-summary" data-review-summary data-review-type="package" data-review-key="lower-zambezi-adventure">
                                <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
                                <span class="review-count">Loading reviews...</span>
                            </div>
                            <button type="button" class="btn btn-secondary review-open" data-review-type="package" data-review-key="lower-zambezi-adventure">Rate</button>
                        </div>
                        <div class="package-meta">
                            <span class="price">$420</span>
                            <button type="button" class="btn btn-secondary booking-open">Book Now</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Accommodation Section -->
    <section id="accommodation" class="accommodation-section">
        <div class="container">
            <h2 class="section-title">Our Accommodation Options</h2>
            <div class="accommodation-grid">
                <!-- Accommodation 1 -->
                <div class="accommodation">
                   <div class="accommodation-img">
                        <img src="../images/lodges.webp" alt="Luxury Lodges">
                    </div>
                   <div class="accommodation-info">
                        <h3>Luxury Lodges</h3>
                        <p>Experience the ultimate in comfort and style at our handpicked luxury lodges, nestled in the heart of nature.</p>
                        <div class="review-row">
                            <div class="review-summary" data-review-summary data-review-type="accommodation" data-review-key="luxury-lodges">
                                <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
                                <span class="review-count">Loading reviews...</span>
                            </div>
                            <button type="button" class="btn btn-secondary review-open" data-review-type="accommodation" data-review-key="luxury-lodges">Rate</button>
                        </div>
                        <span class="price">From $20/night</span>
                        <button type="button" class="btn btn-secondary booking-open">Book Now</button>
                    </div>
                </div>
                <!-- Accommodation 2 -->
                <div class="accommodation">
                    <div class="accommodation-img">
                        <img src="../images/campsite's.webp" alt="Campsites">
                    </div>
                    <div class="accommodation-info">
                        <h3>Campsites</h3>
                        <p>For the adventurous spirit, our campsites provide a close-to-nature experience with all necessary facilities.</p>
                        <div class="review-row">
                            <div class="review-summary" data-review-summary data-review-type="accommodation" data-review-key="campsites">
                                <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
                                <span class="review-count">Loading reviews...</span>
                            </div>
                            <button type="button" class="btn btn-secondary review-open" data-review-type="accommodation" data-review-key="campsites">Rate</button>
                        </div>
                        <span class="price">From $10/night</span>
                        <button type="button" class="btn btn-secondary booking-open">Book Now</button>
                    </div>
                </div>
                <!-- Accommodation 3 -->
                <div class="accommodation">
                    <div class="accommodation-img">
                        <img src="../images/hotel 2.webp" alt="Hotels">
                    </div>
                    <div class="accommodation-info">
                        <h3>Hotels</h3>
                        <p>Stay in comfort at our partner hotels, conveniently located near major attractions and city centers.</p>
                        <div class="review-row">
                            <div class="review-summary" data-review-summary data-review-type="accommodation" data-review-key="hotels">
                                <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
                                <span class="review-count">Loading reviews...</span>
                            </div>
                            <button type="button" class="btn btn-secondary review-open" data-review-type="accommodation" data-review-key="hotels">Rate</button>
                        </div>
                        <span class="price">From $15/night</span>
                        <button type="button" class="btn btn-secondary booking-open">Book Now</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- About Us Section -->
    <section id="about" class="about-section">
        <div class="container about-container">
            <div class="about-content">
                <h2>Why Travel With Us?</h2>
                <p>At Tiyende Travel & Tours, we believe that traveling is about creating unforgettable stories. "Tiyende" means *Let's Go*—and that is exactly our invitation to you.</p>
                <p>Based in Zambia, we specialize in crafting tailored safari experiences, local excursions, and seamless travel logistics for both corporate groups and solo adventurers.</p>
            </div>
            <div class="about-stats">
                <div class="stat-box">
                    <h3>500+</h3>
                    <p>Happy Clients</p>
                </div>
                <div class="stat-box">
                    <h3>15+</h3>
                    <p>Destinations</p>
                </div>
            </div>
        </div>
    </section>
   
    <!--booking form-->
    <dialog id="booking-overlay" class="booking-form">
        <h2>Book Your Trip</h2>
        <form>
            <div class="form-fields">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>

                <label for="destination">Destination:</label>
                <select id="destination" name="destination" required>
                    <option value="">Select a destination</option>
                    <option value="cape-town">Cape Town</option>
                    <option value="joburg">Johannesburg</option>
                    <option value="durban">Durban</option>
                </select>

                <label for="check-in">Check-in Date:</label>
                <input type="date" id="check-in" name="check-in" required>

                <label for="check-out">Check-out Date:</label>
                <input type="date" id="check-out" name="check-out" required>
            </div>
            <div class="form-actions">
               <button type="button" class="btn btn-secondary" id="booking-cancel">Cancel</button>
               <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </dialog>

    <dialog id="review-dialog" class="review-dialog">
        <h2>Rate this option</h2>
        <form id="review-form">
            <input type="hidden" id="review-type" name="itemType">
            <input type="hidden" id="review-key" name="itemKey">
            <label for="reviewer-name">Your name:</label>
            <input type="text" id="reviewer-name" name="reviewerName" maxlength="100" required>
            <label for="review-rating">Your rating:</label>
            <select id="review-rating" name="rating" required>
                <option value="">Choose a rating</option>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Fair</option>
                <option value="1">1 - Poor</option>
            </select>
            <p id="review-status" role="status" aria-live="polite"></p>
            <div class="review-actions">
                <button type="button" class="btn btn-secondary" id="review-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="review-submit">Submit rating</button>
            </div>
        </form>
    </dialog>

        <!--contact popup -->
        <dialog id="contact-overlay" class="contact-form">
            <h2>Contact Us</h2>
            <form>
                <div class="form-fields">
                    <label for="contact-name">Full Name:</label>
                    <input type="text" id="contact-name" name="name" required>

                    <label for="contact-email">Email:</label>
                    <input type="email" id="contact-email" name="email" required>

                    <label for="contact-message">Message:</label>
                    <textarea id="contact-message" name="message" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="contact-cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary">SEND</button>
                </div>
            </form>
        </dialog>

        <!-- Fixed Social Buttons (Facebook, WhatsApp, Email) -->
        <div class="social-fixed" aria-label="Quick links and contact">
            <a href="../Auth/create-account.html" class="social-btn create-account" aria-label="Create Account"><i class="fa-solid fa-user-plus"></i></a>
            <a href="https://facebook.com/yourpage" class="social-btn fb" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://wa.me/260761442678" class="social-btn wa" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="#contact" class="contact-open"><i class="fa-solid fa-envelope"></i></a>
        </div>

         <!-- Footer-->
    <footer class="main-footer">
        <div class="container footer-grid">
            <div class="footer-info">
                <h3>Tiyende Tours</h3>
                <p>Your reliable travel companion across Southern Africa.</p>
                <p class="contact-detail">📍 Lusaka, Zambia</p>
                <p class="contact-detail">📞 +260 761442678</p>
                <p class="contact-detail">✉️ jamesmwelwa483@gmail.com</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#packages">Tour Packages</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="../Auth/login-page.html">Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Tiyende Travel & Tours version [1.1]. Designed by James Mwelwa.</p>
        </div>
    </footer>

</body>
</html>