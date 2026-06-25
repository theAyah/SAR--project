<?php
session_start();
include 'connect.php'; 

if(!isset($_SESSION['username'])){
    header("Location: signin.php");
    exit();
}

$currentUser = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_trip'])) {
    $from_station = $conn->real_escape_string($_POST['from']);
    $to_station = $conn->real_escape_string($_POST['to']);
    
    if ($from_station === $to_station) {
        echo "<script>alert('Departure and destination cannot be the same!');</script>";
    } else {
        
        $station_codes = [
            "Riyadh" => "RUH",
            "Dammam" => "DMM",
            "AlQassim" => "ELQ",
            "Hail" => "HAS",
        ];

       
        $from_code = isset($station_codes[$from_station]) ? $station_codes[$from_station] : "XYZ";
        $to_code = isset($station_codes[$to_station]) ? $station_codes[$to_station] : "XYZ";


        $random_num = rand(100, 999);

        $generated_trip_id = "SAR-" . $from_code . "-" . $to_code . "-" . $random_num;

        $_SESSION['pending_booking'] = [
            'from_station'   => $from_station,
            'to_station'     => $to_station,
            'departure_date' => $conn->real_escape_string($_POST['date']),
            'travel_class'   => $conn->real_escape_string($_POST['class']),
            'passengers'     => intval($_POST['passengers']),
            'trip_code'      => $generated_trip_id 
        ];
        
        header("Location: Payment.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en-US" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="google" content="notranslate" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="43200">
    <title>Book Ticket - SAR Railway</title>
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
                    <li><a class="active" href="BookTicket.php"><i class="fa-solid fa-ticket"></i> Book Ticket</a></li>
                    <li><a href="profile.php"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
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

    <section class="booking-section">
        <div class="container">
            <div class="booking-card">
                <div class="welcome-user-bar">
                    <i class="fa-solid fa-circle-user"></i> Welcome back, <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>! ✨
                </div>
                
                <div class="booking-progress-container">
                    <div class="progress-step step-active">
                        <span class="step-number">1</span>
                        <span class="step-text">Select Ticket</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step">
                        <span class="step-number">2</span>
                        <span class="step-text">Payment</span>
                    </div>
                </div>
                
                <h1 class="text-xl text-center">Book Your Train Ticket</h1>
                
                <form class="booking-form" action="BookTicket.php" method="POST">
                    <div class="trip-options">
                        <label class="radio-label"><input type="radio" name="trip" checked> <span>One Way</span></label>
                        <label class="radio-label"><input type="radio" name="trip"> <span>Round Trip</span></label>
                        <label class="checkbox-label"><input type="checkbox" id="groupCheck"> <span>Group Booking</span></label>
                    </div>
                    
                    <div class="form-grid">
                        <div class="input-group">
                            <label><i class="fa-solid fa-train-subway"></i> From:</label>
                            <select name="from" required id="from">
                                <option value="">Select Station</option>
                                <option value="Riyadh">Riyadh</option>
                                <option value="Dammam">Dammam</option>
                                <option value="AlQassim">AlQassim</option>
                                <option value="Hail">Hail</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label><i class="fa-solid fa-train-tram"></i> To:</label>
                            <select name="to" required id="to">
                                <option value="">Select Destination</option>
                                <option value="Riyadh">Riyadh</option>
                                <option value="Dammam">Dammam</option>
                                <option value="AlQassim">AlQassim</option>
                                <option value="Hail">Hail</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label><i class="fa-solid fa-calendar-check"></i> Departure Date:</label>
                            <input type="date" name="date" required id="date">
                        </div>
                        <div class="input-group">
                            <label><i class="fa-solid fa-couch"></i> Travel Class:</label>
                            <select name="class" required>
                                <option value="">Select Class</option>
                                <option value="Economy Class">Economy Class</option>
                                <option value="Business Class">Business Class</option>
                                <option value="Private Cabin">Private Cabin</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label><i class="fa-solid fa-users"></i> Passengers:</label>
                            <div class="number-stepper">
                               <input type="number" name="passengers" min="1" max="10" value="1" required id="passengers">
                            </div>
                        </div>
                    </div>
                    
                    <div class="price-estimation-box">
                        <div class="price-label"><i class="fa-solid fa-calculator"></i> Estimated Total Price:</div>
                        <div class="price-amount"><span id="estimatedPrice">0</span> SAR</div>
                        <p class="price-note">*Price varies based on travel class and number of passengers.</p>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="book_trip" class="btn btn-dark" id="searchBtn">Confirm & Book Ticket</button>
                        <button type="reset" class="btn">Clear Selection</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <hr class="profile-divider">

   
    <section class="booking-history container upcoming-section">
        <h2 class="section-title upcoming-title"><i class="fa-solid fa-clock-history"></i> My Upcoming Trips</h2>
        <div class="booking-table-wrapper">
            <?php
            $today_date = date('Y-m-d');
            $fetchUpcoming = "SELECT * FROM bookings WHERE username = '$currentUser' AND departure_date >= '$today_date' ORDER BY departure_date ASC";
            $upcomingResult = $conn->query($fetchUpcoming);

            if ($upcomingResult && $upcomingResult->num_rows > 0) {
                echo '<table class="booking-table">';
                echo '<tr class="table-header-upcoming"><th>From</th><th>To</th><th>Departure Date</th><th>Class</th><th>Passengers</th></tr>';
                while ($bRow = $upcomingResult->fetch_assoc()) {
                    echo '<tr class="table-row-upcoming">';
                    echo '<td>'.htmlspecialchars($bRow['from_station']).'</td>';
                    echo '<td>'.htmlspecialchars($bRow['to_station']).'</td>';
                    echo '<td class="date-active">'.htmlspecialchars($bRow['departure_date']).' 🟢</td>';
                    echo '<td class="class-highlight">'.htmlspecialchars($bRow['travel_class']).'</td>';
                    echo '<td>'.htmlspecialchars($bRow['passengers']).'</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<p class="no-bookings">You don\'t have any upcoming trips.</p>';
            }
            ?>
        </div>
    </section>

    <section class="booking-history container past-section">
        <h2 class="section-title past-title"><i class="fa-solid fa-folder-open"></i> My Past Trips</h2>
        <div class="booking-table-wrapper wrapper-past">
            <?php
            $fetchPast = "SELECT * FROM bookings WHERE username = '$currentUser' AND departure_date < '$today_date' ORDER BY departure_date DESC";
            $pastResult = $conn->query($fetchPast);

            if ($pastResult && $pastResult->num_rows > 0) {
                echo '<table class="booking-table table-past">';
                echo '<tr class="table-header-past"><th>From</th><th>To</th><th>Departure Date</th><th>Class</th><th>Action</th></tr>';
                while ($bRow = $pastResult->fetch_assoc()) {
                    echo '<tr class="table-row-past">';
                    echo '<td>'.htmlspecialchars($bRow['from_station']).'</td>';
                    echo '<td>'.htmlspecialchars($bRow['to_station']).'</td>';
                    echo '<td class="date-expired">'.htmlspecialchars($bRow['departure_date']).' 🔴</td>';
                    echo '<td>'.htmlspecialchars($bRow['travel_class']).'</td>';
                    echo '<td><button type="button" class="btn-rate" onclick="openTripRatingModal('.$bRow['id'].')">Rate Trip</button></td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<p class="no-bookings">No past history found.</p>';
            }
            ?>
        </div>
    </section>

    <div id="tripRatingModal" class="modal-overlay">
        <div class="auth-card modal-card">
            <div class="auth-header">
                <button type="button" class="close-modal-btn" onclick="closeTripRatingModal()">&times;</button>
                <i class="fa-solid fa-star-half-stroke"></i>
                <h1 class="text-md">Rate Your Journey</h1>
                <p class="text-sm">Share your experience to help us improve SAR train services</p>
            </div>
            <form id="modalTripFeedbackForm" class="feedback-form">
                <input type="hidden" name="username" value="<?php echo htmlspecialchars($currentUser); ?>">
                <input type="hidden" id="modal_trip_id" name="trip_id" value="">
                <div class="rating-stars">
                    <input type="radio" id="mstar5" name="rating" value="5" required><label for="mstar5"><i class="fa-solid fa-star"></i></label>
                    <input type="radio" id="mstar4" name="rating" value="4"><label for="mstar4"><i class="fa-solid fa-star"></i></label>
                    <input type="radio" id="mstar3" name="rating" value="3"><label for="mstar3"><i class="fa-solid fa-star"></i></label>
                    <input type="radio" id="mstar2" name="rating" value="2"><label for="mstar2"><i class="fa-solid fa-star"></i></label>
                    <input type="radio" id="mstar1" name="rating" value="1"><label for="mstar1"><i class="fa-solid fa-star"></i></label>
                </div>
                <div class="input-group">
                    <textarea name="comment" class="feedback-input" placeholder="Write your comment here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-dark signin-btn" style="margin-top: 15px;">Submit Review</button>
            </form>
        </div>
    </div>

    <div id="toastPopup" class="toast-popup">
        <i class="fa-solid fa-circle-check"></i>
        <span>Thank you for rating your trip! </span>
    </div>

    <footer class="footer">
        <p>&copy; 2025-2026 IMSIU / CCIS</p>
        <div class="footer-links" style="margin-top: 10px; text-align: center;">
            <a href="AboutUs.php">About Our Developers</a>
        </div>
    </footer>

    <script src="JS/script.js"></script>
</body>
</html>