<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en-US" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate" />
    <meta http-equiv="refresh" content="43200">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - SAR Railway</title>
    
    <df-messenger chat-title="SAR" agent-id="bcc2ec72-7fe6-41da-9084-ad05fd2c0ccb" language-code="en" chat-icon="images/chat-icon.png"> </df-messenger>
    <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="CSS/style1.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                    <li><a class="active" href="CreateAccount.php">Create Account</a></li>
                    <li><a href="signin.php"><i class="fa-solid fa-user"></i> Sign In</a></li>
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

    <section class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-header">
                    <i class="fa-solid fa-user-plus"></i>
                    <h1 class="text-lg">Join Us Today</h1>
                    <p class="text-sm">Create your account to start booking</p>
                </div>

                <form class="auth-form" action="regist.php" method="post">
                    
                    <div class="input-group">
                        <label>Name</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-signature"></i>
                            <input type="text" placeholder="Enter Your Name" required name="full_name">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Username</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" placeholder="Enter username" required name="username">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>National ID / IQAMA</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-address-card"></i>
                            <input type="text" pattern="[0-9]{10}" placeholder="10 digits ID" required name="national_id">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Date of Birth</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-calendar-days"></i>
                            <input type="date" required name="dob">
                        </div>
                    </div>

                    <div class="input-group">
                        <label><i class="fa-solid fa-globe"></i> Nationality:</label>
                        <select name="nationality" required>
                            <option value="Saudi" selected>Saudi Arabia</option>
                            <option value="Bahraini">Bahrain</option>
                            <option value="Kuwaiti">Kuwait</option>
                            <option value="Omani">Oman</option>
                            <option value="Qatari">Qatar</option>
                            <option value="Emirati">United Arab Emirates</option>
                            <option value="Egyptian">Egypt</option>
                            <option value="Jordanian">Jordan</option>
                            <option value="Yemeni">Yemen</option>
                            <option value="Syrian">Syria</option>
                            <option value="Lebanese">Lebanon</option>
                            <option value="American">United States</option>
                            <option value="British">United Kingdom</option>
                            <option value="Indian">India</option>
                            <option value="Pakistani">Pakistan</option>
                            <option value="Other">Other Nationality</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Mobile Number</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-phone"></i>
                            <input type="tel" pattern="[0-9]{10}" placeholder="05xxxxxxxx" required name="mobile">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" placeholder="example@mail.com" required name="email">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="password" placeholder="Enter password" required name="password">
                        </div>

                        <div class="instructions">
                            <p id="minLen" class="text-error"><i class="fa-solid fa-circle-xmark"></i> 8 Characters minimum</p>
                            <p id="num" class="text-error"><i class="fa-solid fa-circle-xmark"></i> At least 1 number</p>
                            <p id="upperLetter" class="text-error"><i class="fa-solid fa-circle-xmark"></i> At least 1 uppercase letter</p>
                        </div>

                        <label>Re-Enter Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="re-password" placeholder="Confirm your password" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>CAPTCHA</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <span id="captcha-code" style="background: #eee; padding: 10px; font-weight: bold; letter-spacing: 5px; user-select: none;"></span>
                            <input type="text" id="captcha-input" placeholder="Enter code" required style="width: 120px;">
                        </div>
                    </div>

                    <div class="auth-terms">
                        <label class="checkbox-label">
                            <input type="checkbox" required>
                            <span>I agree to the <a href="#">Terms & Conditions</a></span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-dark signin-btn" id="chk-btn" name="CreateAccount">Create Account</button>

                    <p class="auth-footer">
                        Already have an account? <a href="signin.php">Sign In</a>
                    </p>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2025-2026 IMSIU / CCIS</p>
        <div class="footer-links" style="margin-top: 10px; text-align: center;">
            <a href="AboutUs.php">About Our Developers</a>
        </div>
    </section>

    <script src="JS/script.js"></script>
</body>
</html>