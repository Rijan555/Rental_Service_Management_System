<?php
require_once 'config/db.php';
require_once 'includes/functions.php';


$pageTitle = 'Home - Rental Vehicle Management System';
include 'includes/header.php';

?>

<!-- Hero Section -->
<header id="hero">
    <video autoplay loop muted id="video-background">
        <source src="../assets/vedio/car.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="hero-content">
        <h1>Car Rentals</h1>
        <p>Online Car Rental Services</p>
        <a href="vehicles.php" class="cta-button">Browse Vehicles</a>
    </div>
</header>

<!-- About Section -->
<section id="home">
    <h2>About Our Service</h2>
    <div class="home-content">
        <div>
            <p>Welcome to our premier rental vehicle management system! We specialize in providing high-quality vehicles for all your transportation needs. With over 3+ years of experience in the rental industry, we pride ourselves on excellent customer service and well-maintained vehicles.</p>
        </div>
        <div>
            <p>Whether you need a compact car for city driving, an SUV for a family trip, or a van for moving, we have the perfect vehicle for you. Our online system makes it easy to browse, search, and book your ideal vehicle with just a few clicks.</p>
        </div>
    </div>
</section>

<!-- Featured Vehicles Section -->
<section id="skills">
    <h2>Our Vehicle Categories</h2>
    <div class="skills-container">
        <div class="skill-item">
            <div class="skill-icon">🚗</div>
            <p>Compact Cars</p>
        </div>
        <div class="skill-item">
            <div class="skill-icon">🚙</div>
            <p>SUVs</p>
        </div>
        <div class="skill-item">
            <div class="skill-icon">🚐</div>
            <p>Vans</p>
        </div>
        <div class="skill-item">
            <div class="skill-icon">🏍️</div>
            <p>Motorcycles</p>
        </div>
        <div class="skill-item">
            <div class="skill-icon">🚚</div>
            <p>Trucks</p>
        </div>
        <div class="skill-item">
            <div class="skill-icon">⚡</div>
            <p>Electric Vehicles</p>
        </div>
    </div>
</section>

<!-- Explore Car Fleet Section -->
<section id="projects" class="fleet-section">
    <div class="fleet-header">
        <h2>Explore the Rental Services</h2>
        <p class="fleet-subtitle">Where your journey begins with an exquisite fleet of vehicles for an unforgettable experience.</p>
    </div>
    <div class="fleet-grid">
        <!-- Pick and Drop inside Ringroad -->
        <div class="fleet-card">
            <div class="fleet-card-image">
            <img src="../assets/img/ring.jpg" alt="Pick and Drop inside Ringroad" width="100%" height="100%">
                <div class="fleet-image-overlay">
                    <span class="fleet-overlay-text">Swift Pick-ups, Smooth Drop-offs</span>
                    <span class="fleet-overlay-location">Inside Ringroad</span>
                    <span class="fleet-overlay-title">Pick and Drop</span>
                </div>
                <div class="fleet-image-placeholder">
                    <span class="fleet-arrow">←</span>
                </div>
            </div>
            <div class="fleet-card-content">
                <div class="fleet-details">
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">
                            <img src="../assets/img/suspect.png" alt="Seater Icon" width="20" height="20">
                        </span>
                        <span>4</span>
                    </div>
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">🧳</span>
                        <span>0</span>
                    </div>
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">🚪</span>
                        <span>4</span>
                    </div>
                </div>
                <div class="fleet-feature">
                    <p>Pick and Drop inside ringroad</p>
                </div>
                <div class="fleet-pricing">
                    <span class="fleet-price-label">Starting rate from</span>
                    <span class="fleet-price">1700</span>
                </div>
                <a href="vehicles.php" class="fleet-rent-btn">Rent Now</a>
            </div>
        </div>

        <!-- Airport Pickup and Drop off -->
        <div class="fleet-card">
            <div class="fleet-card-image">
            <img src="../assets/img/airport.jpeg" alt="Airport Pickup and Drop off" width="100%" height="100%">
                <div class="fleet-image-overlay">
                    <span class="fleet-overlay-text">Seamless Airport Transfers</span>
                    <span class="fleet-overlay-location">To/From Airport</span>
                    <span class="fleet-overlay-title">Airport Pickup & Drop-off</span>
                </div>
                <div class="fleet-image-placeholder">
                    <span class="fleet-arrow">→</span>
                </div>
            </div>
            <div class="fleet-card-content">
                <div class="fleet-details">
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">
                            <img src="../assets/img/suspect.png" alt="People Icon" width="20" height="20">
                        </span>
                        <span>4</span>
                    </div>
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">🧳</span>
                        <span>0</span>
                    </div>
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">🚪</span>
                        <span>4</span>
                    </div>
                </div>
                <div class="fleet-feature">
                    <p>Airport-Pickup-and-Drop-car-service</p>
                </div>
                <div class="fleet-pricing">
                    <span class="fleet-price-label">Starting rate from</span>
                    <span class="fleet-price">1700</span>
                </div>
                <a href="vehicles.php" class="fleet-rent-btn">Rent Now</a>
            </div>
        </div>

        <!-- Domestic Tour Cars -->
        <div class="fleet-card">
            <div class="fleet-card-image">
            <img src="../assets/img/taxi.jpg" alt="Domestic Tour Cars" width="100%" height="100%">
                <div class="fleet-image-overlay">
                    <span class="fleet-overlay-text">Explore with Comfort & Style</span>
                    <span class="fleet-overlay-location">Domestic Tours</span>
                    <span class="fleet-overlay-title">Domestic Tour Cars</span>
                </div>
                <div class="fleet-image-placeholder">
                    <span class="fleet-arrow">→</span>
                </div>
            </div>
            <div class="fleet-card-content">
                <div class="fleet-details">
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">
                            <img src="../assets/img/suspect.png" alt="People Icon" width="20" height="20">
                        </span>
                        <span>4</span>
                    </div>
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">🧳</span>
                        <span>0</span>
                    </div>
                    <div class="fleet-detail-item">
                        <span class="fleet-icon">🚪</span>
                        <span>0</span>
                    </div>
                </div>
                <div class="fleet-feature">
                    <p>Domestic-Tour-Car-Service</p>
                </div>
                <div class="fleet-pricing">
                    <span class="fleet-price-label">Starting rate from</span>
                    <span class="fleet-price">6000</span>
                </div>
                <a href="vehicles.php" class="fleet-rent-btn">Rent Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact">
    <h2>Send Message</h2>
    <div class="contact-container">
        <form id="contact-form" method="POST" action="process-contact.php">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" required aria-required="true">
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required aria-required="true">
            </div>
            
            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" required aria-required="true"></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
        <div id="form-message"></div>
        <<a href="https://www.facebook.com/share/1AqQVhavxd/?mibextid=wwXIfr" target="_blank">
    <i class="fab fa-facebook"></i></a>
    </div>
    

</section>

<?php include 'includes/footer.php'; ?>