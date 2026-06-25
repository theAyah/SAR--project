<?php
session_start();
$fullName = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : '';
?>
<!DOCTYPE html>
<html lang="en-US" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate" />
    <meta http-equiv="refresh" content="43200">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SAR Railway</title>
    <df-messenger chat-title="SAR" agent-id="bcc2ec72-7fe6-41da-9084-ad05fd2c0ccb" language-code="en" chat-icon="images/chat-icon.png"> </df-messenger>
    <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="CSS/style1.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <img src="images/Logos/TheCollageLogo.png" alt="The Collage Logo">
                <img src="images/Logos/UniversityLogo.png" alt="University Logo">
            </div>
              <button class="hamburger-btn" id="mobileHamburger" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="main-menu" id="navbarMenu" >
                <ul>
                    <li><a href="Home.php">Home</a></li>
                    <li><a href="Gallery.php">Gallery</a></li> 
                    <?php if(isset($_SESSION['username'])): ?>
                        <li><a href="BookTicket.php"><i class="fa-solid fa-ticket"></i> Book Ticket</a></li>
                        <li><a href="profile.php"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
                        <li><a href="logout.php" style="color: #ff4d4d;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li><a href="CreateAccount.php">Create Account</a></li>
                        <li><a href="SignIn.html"><i class="fa-solid fa-user"></i> Sign In</a></li>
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

    <section class="about-team">
        <div class="container">
            <div>
                <h1 class="text-center titles">Meet Our Developers</h1>
            </div>

            <div class="about-slider">
                 <!-- Slide 1: Ayah -->
                <div class="developer-slide" style="display: none;">
                    <div class="developer-card">
                        <div class="developer-image">
                            <img src="images/Ayah.30" alt="Ayah">
                        </div>
                        <div class="developer-info">
                            <h2>Ayah</h2>
                            <div class="info-box">
                                <h3><i class="fas fa-graduation-cap"></i> Degrees</h3>
                                <p>Bachelor of Information Systems – Imam Mohammad Ibn Saud Islamic University</p>
                            </div>
                            <div class="info-box">
                                <h3><i class="fas fa-heart"></i> Interests</h3>
                                <ul class="interests-tags">
                                    <li>Data Analysis 📊</li>
                                    <li>Graphic Design 🎨</li>
                                </ul>
                            </div>
                            <div class="quote-box">
                                <p>"Transforming information systems into structured architectural blueprints and digital solutions."</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2: Rema -->
                <div class="developer-slide active-slide" style="display: block;">
                    <div class="developer-card">
                        <div class="developer-image">
                            <img src="images/Rema.54" alt="Rema">
                        </div>
                        <div class="developer-info">
                            <h2>Rema Abalkhail</h2>
                            <div class="info-box">
                                <h3><i class="fas fa-graduation-cap"></i> Degrees</h3>
                                <p>Diploma in Programming – Princess Nourah University</p>
                                <p>Information Systems – Imam Mohammad Ibn Saud University</p>
                            </div>
                            <div class="info-box">
                                <h3><i class="fas fa-heart"></i> Interests</h3>
                                <ul class="interests-tags">
                                    <li>Web Development</li>
                                    <li>Data Analysis</li>
                                    <li>UI/UX Design</li>
                                </ul>
                            </div>
                            <div class="quote-box">
                                <p>"Building modern technical solutions that align with Saudi Vision 2030."</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Lamia -->
                <div class="developer-slide" style="display: none;">
                    <div class="developer-card">
                        <div class="developer-image">
                            <img src="images/lamia.03" alt="Lamia">
                        </div>
                        <div class="developer-info">
                            <h2>Lamia</h2>
                            <div class="info-box">
                                <h3><i class="fas fa-graduation-cap"></i> Degrees</h3>
                                <p>Information Systems – Imam Mohammad Ibn Saud Islamic University</p>
                            </div>
                            <div class="info-box">
                                <h3><i class="fas fa-heart"></i> Interests</h3>
                                <ul class="interests-tags">
                                    <li>Systems Analysis</li>
                                    <li>Database Management</li>
                                    <li>Web Technologies</li>
                                </ul>
                            </div>
                            <div class="quote-box">
                                <p>"Designing efficient systems to elevate digital experiences."</p>
                            </div>
                        </div>
                    </div>
                </div>

               

                
                <div class="slider-buttons">
                    <button type="button" class="slider-btn prev-btn" onclick="moveAboutSlide(-1)"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="slider-btn next-btn" onclick="moveAboutSlide(1)"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2025-2026 IMSIU / CCIS</p>
        <div class="footer-links" style="margin-top: 10px; text-align: center;">
            <a href="AboutUs.php">About Our Developers</a>
        </div>
    </footer>

    <script src="JS/script.js"></script>
</body>
</html>