<?php
session_start();
include 'connect.php'; 
?>
<!DOCTYPE html>
<html lang="en" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate" />
    <meta http-equiv="refresh" content="43200">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - SAR Railway</title>
    
    <df-messenger 
        chat-title="SAR" 
        agent-id="bcc2ec72-7fe6-41da-9084-ad05fd2c0ccb" 
        language-code="en"
        chat-icon="images/chat-icon.png">
    </df-messenger>
    <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="CSS/style1.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

</head>
<body class="luxury-home-body">

    <nav class="navbar">
        
        <div class="container nav-container">
            <div class="logo">
                <img src="images/Logos/TheCollageLogo.png" alt="Collage Logo" >
                <img src="images/Logos/UniversityLogo.png" alt="University Logo">
            </div>
            <button class="hamburger-btn" id="mobileHamburger" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="main-menu" id="navbarMenu" >
                <ul>
                    
                    <li><a class="active" href="Home.php">Home</a></li>
                    <li><a href="Gallery.php">Gallery</a></li>
                    
                    <?php if(isset($_SESSION['username'])): ?>
                        <li><a href="BookTicket.php"><i class="fa-solid fa-ticket"></i> Book Ticket</a></li>
                        <li><a href="profile.php"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
                        <li><a href="logout.php" style="color: #ff4d4d;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li><a href="CreateAccount.php">Create Account</a></li>
                        <li><a href="SignIn.php"><i class="fa-solid fa-user"></i> Sign In</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="nav-right">
                <div class="dropdown">
                   <button class="btn btn-dark">Contact Us</button>
                    <div class="dropdown-menu">
                        <a href="https://www.linkedin.com/company/sarsaudirailway"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="https://twitter.com/SARSaudiRailway"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="mailto:customercare@sar.com.sa"><i class="fa-solid fa-envelope"></i></a>
                        <span class="phone">8001262000</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

  <section class="ultra-hero">
    <div class="hero-video-overlay"></div>

    <div class="hero-grid">
        <div class="hero-content">
            <span class="hero-badge">SAUDI ARABIA RAILWAYS</span>
            <h1 class="hero-title">CONNECTING<br>THE KINGDOM.</h1>
            <p class="hero-description">
               A high-speed rail network designed for seamless travel across Saudi Arabia, linking major cities from Riyadh to the western region with safety and comfort.
            </p>

            <div class="hero-actions" style="display: flex; align-items: center; gap: 15px; position: relative;">
                <a href="BookTicket.php" class="luxury-btn">Book Journey</a>

                <div class="animated-search-wrapper">
                    <form id="heroTripSearchForm" style="display: flex; align-items: center; margin: 0; padding: 0;">
                        <input type="text" id="hero_trip_id" placeholder="Enter Your Trip Code..." required>
                        <button type="submit" class="search-trigger-btn" aria-label="Search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="hero-train-area">
            <img src="images/train.png" class="hero-train" alt="SAR Train">
        </div>
    </div>
</section>


<div id="tripDetailsModal" class="modal-overlay" style="z-index: 99999;">
    <div class="auth-card modal-card" style="max-width: 680px; width: 90%; text-align: center; padding: 30px; position: relative; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.4);">
        <button type="button" class="close-modal-btn" onclick="closeTripDetailsModal()">&times;</button>
        <div style="font-size: 2.5rem; color: var(--primary); margin-bottom: 10px;"><i class="fa-solid fa-ticket-split"></i></div>
        <h2 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 15px; color: var(--text-main);">Trip Details</h2>
        <div id="modal-search-results-target" style="width: 100%; text-align: left;"></div>
    </div>
</div>

    <main class="main-scrollable-content">

        <section id="about" class="about container">
            <h2 class="text-center">About SAR</h2>
            <p class="text-md text-center">
                Saudi Arabia Railways (SAR) is a state-owned rail network and a key part of Saudi Vision 2030.
                It connects major cities and regions across the Kingdom and manages passenger and freight operations.
            </p>
        </section>

        <div class="container text-center">
            <a href="#networks">Networks</a> |
            <a href="#destinations">Destinations</a> |
            <a href="#classes">Classes</a> |
            <a href="#fares">Fares</a> |
            <a href="#services">Services</a>
        </div>

        <section class="card" id="destinations">
            <h2 class="text-center">Our Destinations</h2>
            <div class="card-blur"></div>
            <div class="card-container container">
                
                <article class="card-article"> 
                    <img src="images/DammamEthraa.jpeg" alt="Dammam Train" class="card-img">
                    <div class="card-shadow"></div>
                    <div class="card-data">
                        <h2 class="card-name">Riyadh to Dammam</h2>
                    </div>
                    <div class="card-clip"> <i class="ri-menu-5-line"></i> </div>
                    <div class="card-info">
                        <div class="data">
                            <h2 class="info-name">Riyadh to Dammam</h2>
                            <p class="details">Fare: 90 SAR Time: 4h 10m </p>
                            <div class="map-box">
                                <p class="map-title">Route Map</p>
                                <a href="https://www.google.com/maps/dir/Riyadh/Dammam" target="_blank" class="map-link">Open Full Route in Google Maps</a>
                            </div>
                            <a href="BookTicket.php" class="btn card-book">Book</a>
                        </div>
                    </div>
                </article>

                <article class="card-article"> 
                    <img src="images/Qassim1.jpg" alt="Qassim Train" class="card-img">
                    <div class="card-shadow"></div>
                    <div class="card-data">
                        <h2 class="card-name">Riyadh to AlQassim</h2>
                    </div>
                    <div class="card-clip"> <i class="ri-menu-5-line"></i> </div>
                    <div class="card-info">
                        <div class="data">
                            <h2 class="info-name">Riyadh to AlQassim</h2>
                            <p class="details">Fare: 80 SAR Time: 2h 27m </p>
                            <div class="map-box">
                                <p class="map-title">Route Map</p>
                                <a href="https://www.google.com/maps/dir/Riyadh/Al+Qassim" target="_blank" class="map-link">Open Full Route in Google Maps</a>
                            </div>
                            <a href="BookTicket.php" class="btn card-book">Book</a>
                        </div>
                    </div>
                </article>

                <article class="card-article"> 
                    <img src="images/Hail1.jpg" alt="Hail Train" class="card-img">
                    <div class="card-shadow"></div>
                    <div class="card-data">
                        <h2 class="card-name">Riyadh to Hail</h2>
                    </div>
                    <div class="card-clip"> <i class="ri-menu-5-line"></i> </div>
                    <div class="card-info">
                        <div class="data">
                            <h2 class="info-name">Riyadh to Hail</h2>
                            <p class="details">Fare: 155 SAR Time: 4h 25m</p>
                            <div class="map-box">
                                <p class="map-title">Route Map</p>
                                <a href="https://www.google.com/maps/dir/Riyadh/Hail" target="_blank" class="map-link">Open Full Route in Google Maps</a>
                            </div>
                            <a href="BookTicket.php" class="btn card-book">Book</a>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section id="networks" class="container">
            <h2>Railway Networks</h2>
            <p><strong>North Train:</strong> Riyadh → Al-Qurayyat</p>
            <p><strong>East Train:</strong> Riyadh → Dammam</p>
            <p><strong>Haramain:</strong> Makkah ↔ Madinah</p>
            <img src="images/SAR map.jpg" alt="SAR Network Map" height="400px" width="400px">
        </section>

        <section id="classes" class="container">
            <h2>Travel Classes</h2>
            <p>Business Class<br>Economy Class <br>Private Cabins<br></p>
        </section>

        <section id="fares" class="container">
            <h2>Fares & Time</h2>
            <p>Riyadh → Dammam: 85–135 SAR</p>
            <p>Riyadh → Qassim: ~80 SAR</p>
        </section>

        <section id="services" class="container">
            <h2>Services</h2>
            <p>WiFi<br>Food<br>Car Transport<br>Loyalty Program</p>
        </section>

        <section class="reviews-slider-section">
            <div class="container">
                <h2 class="section-title reviews-main-title">What Our Passengers Say</h2>
                <p class="reviews-credibility-note">Note: All reviews below are from verified passengers who have successfully completed their train journeys.</p>
                
                <div class="reviews-slider-container">
                    <?php
                    $fetchReviews = "SELECT * FROM feedback ORDER BY id DESC"; 
                    $result = $conn->query($fetchReviews);
                    
                    if ($result && $result->num_rows > 0) {
                        $isFirst = true;
                        while ($row = $result->fetch_assoc()) {
                            $activeClass = $isFirst ? 'active-review' : '';
                            $displayStyle = $isFirst ? 'block' : 'none';
                            $isFirst = false;
                            ?>
                            <div class="review-slide <?php echo $activeClass; ?>" style="display: <?php echo $displayStyle; ?>;">
                                <div class="review-box">
                                    <div class="review-user"><?php echo htmlspecialchars($row['username']); ?></div>
                                    <div class="review-stars">
                                        <?php 
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo ($i <= $row['rating']) ? '<i class="fa-solid fa-star"></i> ' : '<i class="fa-regular fa-star"></i> ';
                                        }
                                        ?>
                                    </div>
                                    <div class="review-text">"<?php echo htmlspecialchars($row['comment']); ?>"</div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                        <div class="review-buttons">
                            <button type="button" onclick="prevReview()" class="btn-review-slider"><i class="fas fa-arrow-left"></i> Prev</button>
                            <button type="button" onclick="nextReview()" class="btn-review-slider">Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    <?php
                    } else {
                        echo '<p class="no-reviews-msg">No feedback submitted yet. Be the first!</p>';
                    }
                    ?>
                </div>
            </div>
        </section>

        <section class="website-feedback-section">
            <div class="container">
                <div class="feedback-card">
                    <h2 class="text-lg text-center">Rate Our Website & Design</h2>
                    <p class="text-sm text-center">Help us improve our SAR website redesign project by sharing your feedback!</p>
                    
                    <form id="homeWebsiteFeedbackForm" class="feedback-form">
                        <input type="hidden" name="username" value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?>">
                        
                        <div class="rating-stars">
                            <input type="radio" id="webstar5" name="rating" value="5" required><label for="webstar5"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="webstar4" name="rating" value="4"><label for="webstar4"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="webstar3" name="rating" value="3"><label for="webstar3"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="webstar2" name="rating" value="2"><label for="webstar2"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="webstar1" name="rating" value="1"><label for="webstar1"><i class="fa-solid fa-star"></i></label>
                        </div>
                        
                        <textarea name="comment" class="feedback-input" placeholder="What do you think about the interface, colors, and features?" required></textarea>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-dark" style="background-color: var(--primary);">Submit Website Feedback</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </main>

    <div id="toastPopup" class="toast-popup">
        <i class="fa-solid fa-circle-check"></i>
        <span>Thank you for your feedback!</span>
    </div>


    <footer class="footer">
        <p>© 2025-2026 IMSIU / CCIS</p>
        <div class="footer-links" style="margin-top: 10px; text-align: center;">
            <a href="AboutUs.php" style="color: var(--primary);">About Our Developers</a>
        </div>
    </footer>

    <a href="#" class="back-to-top">↑</a>


    <script src="JS/script.js"></script>
</body>
</html>