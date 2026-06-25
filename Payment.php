<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username']) || !isset($_SESSION['pending_booking'])){
    header("Location: BookTicket.php");
    exit();
}
$booking = $_SESSION['pending_booking'];
$currentUser = $_SESSION['username'];
$fullName = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Passenger';
$fetchUserNationality = "SELECT nationality FROM users WHERE username = '$currentUser'";
$userRes = $conn->query($fetchUserNationality);
$dbNationality = 'Saudi'; 

if ($userRes && $userRes->num_rows > 0) {
    $uData = $userRes->fetch_assoc();
    if (!empty($uData['nationality'])) {
        $dbNationality = $uData['nationality'];
    }
}

switch ($dbNationality) {
    case 'Saudi':
    case 'Bahraini':
    case 'Kuwaiti':
    case 'Omani':
    case 'Qatari':
    case 'Emirati':
    case 'Egyptian':
    case 'Jordanian':
    case 'Syrian':
    case 'Lebanese':
    case 'Yemeni':
        $wishMessage = "رحلة سعيدة ! ❤️";
        break;
    case 'American':
    case 'British':
    case 'Other':
        $wishMessage = "Have a Safe and Happy Journey! ❤️";
        break;
    case 'Indian':
        $wishMessage = "आपकी यात्रा मंगलमय हो! (Happy Journey) ❤️";
        break;
    case 'Pakistani':
        $wishMessage = "آپ کا سفر اچھا گزرے! (Happy Journey) ❤️";
        break;
    default:
        $wishMessage = "Have a Happy Journey! | رحلة سعيدة ❤️";
}

// فتح شرط المعالجة الآمنة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['process_payment'])) {
    $trip_code      = $conn->real_escape_string($booking['trip_code']);
    $from           = $conn->real_escape_string($booking['from_station']);
    $to             = $conn->real_escape_string($booking['to_station']);
    $date           = $conn->real_escape_string($booking['departure_date']);
    $class          = $conn->real_escape_string($booking['travel_class']);
    $passengers     = intval($booking['passengers']);
    
    $trip_type      = "One Way"; 
    $status         = "Confirmed";
    
    $seat_letters   = ['A', 'B', 'C', 'D'];
    $seat_number    = rand(1, 12) . $seat_letters[array_rand($seat_letters)];

    $insertBooking = "INSERT INTO bookings (
        trip_code, 
        username, 
        trip_type, 
        from_station, 
        to_station, 
        departure_date, 
        travel_class, 
        passengers, 
        seat_number, 
        status, 
        booking_date
    ) VALUES (
        '$trip_code', 
        '$currentUser', 
        '$trip_type', 
        '$from', 
        '$to', 
        '$date', 
        '$class', 
        $passengers, 
        '$seat_number', 
        '$status', 
        NOW()
    )";

   
    if ($conn->query($insertBooking) === TRUE) {
        echo "
        <div class='sar-ticket-container' id='sar-ticket-card'>
            

            <div class='sar-ticket-left'>
                <div class='sar-ticket-left-header'>
                    <span><i class='fa-solid fa-train'></i> TRAIN TICKET</span>
                    <span>BOARDING PASS</span>
                </div>
                
                <div class='sar-passenger-section'>
                    <label>Name of Passenger</label>
                    <strong>$currentUser</strong>
                </div>
                
                <div class='sar-ticket-left-body'>
                    <div class='sar-ticket-train-img'>
                        <img src='images/trainForTicket.png' alt='Train'>
                    </div>
                    
                    <div class='sar-ticket-data-grid'>
                        <div class='sar-data-item'>
                            <label>FROM</label>
                            <strong>$from</strong>
                        </div>
                        <div class='sar-data-item'>
                            <label>TRIP CODE</label>
                            <strong id='target-trip-code' class='highlight'>$trip_code</strong>
                        </div>
                        <div class='sar-data-item'>
                            <label>TO</label>
                            <strong>$to</strong>
                        </div>
                        <div class='sar-data-item'>
                            <label>DEPARTURE</label>
                            <strong>$date</strong>
                        </div>
                        <div class='sar-data-item'>
                            <label>DATE</label>
                            <strong>$date</strong>
                        </div>
                        <div class='sar-data-item'>
                            <label>SEAT</label>
                            <strong class='highlight'>$seat_number</strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class='sar-ticket-divider'></div>
            
            <div class='sar-ticket-right'>
                <div class='sar-ticket-right-header'>
                    <div class='stub-title'>BOARDING PASS</div>
                    <div class='stub-class'>$class</div>
                </div>
                
                <div class='sar-ticket-right-body'>
                    <div class='sar-stub-item'>
                        <label>PASSENGER</label>
                        <strong>$currentUser</strong>
                    </div>
                    <div class='sar-stub-item'>
                        <label>FROM</label>
                        <strong>$from</strong>
                    </div>
                    <div class='sar-stub-item'>
                        <label>TO</label>
                        <strong>$to</strong>
                    </div>
                    
                    <div class='sar-stub-meta-row'>
                        <div class='sar-stub-item'>
                            <label>CODE</label>
                            <strong style='font-size: 0.7rem;'>$trip_code</strong>
                        </div>
                        <div class='sar-stub-item'>
                            <label>SEAT</label>
                            <strong class='highlight'>$seat_number</strong>
                        </div>
                    </div>
                </div>
                
                <div class='sar-ticket-barcode-area'>
                    <div class='sar-barcode-lines'>|||||||||| ||||||</div>
                </div>
            </div>
        </div>
    
       <div class='sar-ticket-actions-row'>
            <button type='button' onclick='addToWalletSimulation()' class='sar-wallet-btn'><i class='fa-brands fa-apple-wallet'></i> Add to Wallet</button>
            <button type='button' onclick='printSarTicketArea()' class='btn btn-dark' style='background-color: var(--primary); padding: 8px 18px; font-size: 0.8rem; border-radius: 20px; font-weight: 600;'><i class='fa-solid fa-print'></i> Print Ticket</button>
        </div>";
        unset($_SESSION['pending_booking']);
        exit();
    } else {
        echo "Error: " . $conn->error;
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en-US" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment</title>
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
                <span></span><span></span><span></span>
            </button>

            <div class="main-menu" id="navbarMenu" >
                <ul>
                    <li><a href="Home.php">Home</a></li>
                    <li><a href="Gallery.php">Gallery</a></li>
                    <li><a class="active" href="BookTicket.php"><i class="fa-solid fa-ticket"></i> Book Ticket</a></li>
                    <li><a href="profile.php"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($fullName); ?></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="auth-section">
        <div class="container">
            <div class="auth-card" style="max-width: 500px; margin-top: 120px; margin-bottom: 60px;">
                
                <div class="booking-progress-container">
                    <div class="progress-step step-complete">
                        <span class="step-number"><i class="fa-solid fa-check"></i></span>
                        <span class="step-text">Select Ticket</span>
                    </div>
                    <div class="progress-line line-complete"></div>
                    <div class="progress-step step-active">
                        <span class="step-number">2</span>
                        <span class="step-text">Payment</span>
                    </div>
                </div>

                <div class="auth-header">
                    <i class="fa-solid fa-credit-card" style="font-size: 2.8rem; color: var(--primary); margin-bottom: 10px;"></i>
                    <h1 class="text-md">Secure Payment Gateway</h1>
                    <p class="text-sm">Review your trip and complete the dummy payment</p>
                </div>

                <div class="booking-summary-box">
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0 0 5px 0; font-weight: 600;">Trip Summary:</p>
                    <p style="font-size: 1rem; color: var(--text-main); margin: 0; font-weight: 500;">
                        From <span style="color: var(--primary); font-weight: 600;"><?php echo $booking['from_station']; ?></span> to <span style="color: var(--primary); font-weight: 600;"><?php echo $booking['to_station']; ?></span>
                    </p>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin: 6px 0 0 0;">
                        <i class="fa-regular fa-calendar"></i> <?php echo $booking['departure_date']; ?> | 
                        <i class="fa-solid fa-chair"></i> <?php echo $booking['travel_class']; ?> | 
                        <i class="fa-solid fa-users"></i> <?php echo $booking['passengers']; ?> Passenger(s)
                    </p>
                </div>

                <form id="paymentAjaxForm" class="auth-form">
                    <input type="hidden" name="process_payment" value="1">
                    <div class="input-group">
                        <label>Cardholder Name</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" value="<?php echo htmlspecialchars($fullName); ?>" readonly style="background: #f0f0f0; cursor: not-allowed; color: #666;">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Card Number</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-credit-card"></i>
                            <input type="text" value="4212 9384 1029 3847" readonly style="background: #f0f0f0; cursor: not-allowed; color: #666;">
                        </div>
                    </div>
                    <div style="display: flex; gap: 15px;">
                        <div class="input-group" style="flex: 1;">
                            <label>Expiry Date</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-calendar"></i>
                                <input type="text" value="12/29" readonly style="background: #f0f0f0; cursor: not-allowed; color: #666;">
                            </div>
                        </div>
                        <div class="input-group" style="flex: 1;">
                            <label>CVV</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-shield-halved"></i>
                                <input type="text" value="382" readonly style="background: #f0f0f0; cursor: not-allowed; color: #666;">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark signin-btn" style="margin-top: 15px; width: 100%;">Confirm & Pay Now</button>
                </form>
            </div>
        </div>
    </section>
    
    <div id="paymentSuccessModal" class="modal-overlay">
        <div class="auth-card modal-card" style="text-align: center; padding: 30px; max-width: 750px; width: 90%; position: relative;">
            <button type="button" class="close-modal-btn" onclick="closePaymentModal()">&times;</button>
            <div class="success-animated-icon" style="font-size: 3.5rem;"><i class="fa-solid fa-circle-check"></i></div>
            <h1 class="text-lg" style="color: var(--primary); margin-top: 10px; font-weight: 700; margin-bottom: 5px;">Payment Successful!</h1>
            
            <div id="dynamicTicketContainer" style="margin: 15px 0;"></div>
            
            <div id="dynamicWishBanner" class="happy-journey-banner" data-wish="<?php echo $wishMessage; ?>" style="margin-top: 5px; font-weight: 600; color: var(--primary);">
                <i class="fa-solid fa-train-subway"></i> <span id="wishTextTarget">Have a Happy Journey!</span>
            </div>
        </div>
    </div>

    <section class="footer">
        <p>&copy; 2025-2026 IMSIU / CCIS</p>
        <div class="footer-links" style="margin-top: 10px; text-align: center;">
            <a href="AboutUs.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">About Our Developers</a>
        </div>
    </section>

    <script src="JS/script.js"></script>
</body>
</html>