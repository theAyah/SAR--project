<?php
session_start();
include 'connect.php'; 

if(!isset($_SESSION['username'])){
    header("Location: signin.php");
    exit();
}

$currentUser = $_SESSION['username'];

$fetchUser = "SELECT * FROM users WHERE username = '$currentUser'";
$userResult = $conn->query($fetchUser);

if ($userResult && $userResult->num_rows > 0) {
    $userData = $userResult->fetch_assoc();
    $currentFullName = $userData['full_name'];
    $currentEmail = $userData['email'];
    $currentPhone = isset($userData['mobile']) ? $userData['mobile'] : ''; 
} else {
    $currentFullName = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Passenger';
    $currentEmail = '';
    $currentPhone = '';
}
?>
<!DOCTYPE html>
<html lang="en-US" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate" />
    <meta http-equiv="refresh" content="43200">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <df-messenger chat-title="SAR" agent-id="bcc2ec72-7fe6-41da-9084-ad05fd2c0ccb" language-code="en" chat-icon="images/chat-icon.png"> </df-messenger>
    <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="CSS/style1.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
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
                    <li><a href="BookTicket.php"><i class="fa-solid fa-ticket"></i> Book Ticket</a></li>
                    <li><a class="active" href="profile.php"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
                    <li><a href="logout.php" style="color: #ff4d4d;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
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
            <div class="auth-card" style="max-width: 600px;">
                <div class="auth-header">
                    <i class="fa-solid fa-circle-user"></i>
                    <h1 class="text-lg">Account Settings</h1>
                    <p class="text-sm">View or update your personal details</p>
                </div>

                <form action="update_profile.php" method="POST" class="auth-form">
                    <div class="input-group">
                        <label>Full Name</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-signature"></i>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($currentFullName); ?>" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Username</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" value="<?php echo htmlspecialchars($currentUser); ?>" readonly style="background: #f0f0f0; color: var(--text-muted); cursor: not-allowed;">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($currentEmail); ?>" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Mobile Number</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-phone"></i>
                            <input type="text" name="mobile" value="<?php echo htmlspecialchars($currentPhone); ?>" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>National ID / IQAMA</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-address-card"></i>
                            <input type="text" value="<?php echo isset($userData['national_id']) ? htmlspecialchars($userData['national_id']) : ''; ?>" readonly style="background: #f0f0f0; color: var(--text-muted); cursor: not-allowed;">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>New Password (Leave blank to keep current)</label>
                        <div class="input-wrapper" style="position: relative; padding-right: 45px !important;">
                           
                            <input type="password" name="new_password" id="profilePasswordInput" placeholder="••••••••" style="width: 100%; padding-left: 40px; padding-right: 40px;">
                            <i class="fa-solid fa-eye toggle-password-eye" onclick="toggleProfilePassword()"></i>
                        </div>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-dark">Save Changes</button>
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