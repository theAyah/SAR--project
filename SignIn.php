<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en-US" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="43200">
    <title>Sign In - SAR Railway</title>
    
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
                    <li><a href="CreateAccount.php">Create Account</a></li>
                    <li><a class="active" href="signin.php"><i class="fa-solid fa-user"></i> Sign In</a></li>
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
                    <i class="fa-solid fa-circle-user"></i>
                    <h1 class="text-lg">Welcome Back</h1>
                    <p class="text-sm">Please enter your details to sign in</p>
                </div>

                <form class="auth-form" action="regist.php" method="POST">
                    <div class="input-group">
                        <label>Username</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" placeholder="Enter your username" required id="user-name" name="username">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" placeholder="••••••••" required name="password">
                        </div>
                    </div>

                    <div class="auth-options">
                        <label class="checkbox-label">
                            <input type="checkbox"> Remember me
                        </label>
                        <a href="#" class="forgot-pass">Forgot Password?</a>
                    </div>

                    <button type="submit" name="SignIn" class="btn btn-dark signin-btn" id="signin-btn">Sign In & Book Ticket</button>
                    
                    <p class="auth-footer">
                        Don't have an account? <a href="CreateAccount.php">Create Account</a>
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
    </footer>

    <script src="JS/script.js"></script>
</body>
</html>