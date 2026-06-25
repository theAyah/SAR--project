<?php
session_start();
include 'connect.php';

if (isset($_POST['verify_trip']) && !empty($_POST['trip_id'])) {
    
    if (isset($conn)) {
        $search_input = mysqli_real_escape_string($conn, $_POST['trip_id']);
        
        
        $query = "SELECT * FROM bookings WHERE id = '$search_input' OR trip_code = '$search_input' LIMIT 1";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $trip = $result->fetch_assoc();
            
            echo "<div class='booking-summary-box' style='background: #ffffff; padding: 25px; border-radius: 15px; border: 1px solid var(--border); border-left: 5px solid var(--primary); text-align: left; box-shadow: 0 5px 15px rgba(0,0,0,0.02);'>";
            
          
            echo "<h3 style='color: var(--primary); font-weight: 700; margin-top: 0; margin-bottom: 15px; font-size: 1.2rem; text-transform: uppercase; letter-spacing: 0.5px;'><i class='fa-solid fa-circle-info'></i> General Trip Information</h3>";
            
            if (!empty($trip['trip_code'])) {
                echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Trip Code:</strong> <span style='background: rgba(55,150,117,0.1); color: var(--primary); padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: 0.85rem;'>" . htmlspecialchars($trip['trip_code']) . "</span></p>";
            }
            
            echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Route:</strong> " . htmlspecialchars($trip['from_station']) . " <i class='fa-solid fa-arrow-right' style='font-size: 0.8rem; margin: 0 5px; color: var(--primary);'></i> " . htmlspecialchars($trip['to_station']) . "</p>";
            echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Departure Date:</strong> " . htmlspecialchars($trip['departure_date']) . "</p>";
            echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Trip Type:</strong> " . htmlspecialchars($trip['trip_type']) . "</p>";
            echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Status:</strong> <span style='color: #28a745; font-weight: 600;'><i class='fa-solid fa-circle-check'></i> " . htmlspecialchars($trip['status']) . "</span></p>";
            
            
            if (isset($_SESSION['username']) && $_SESSION['username'] === $trip['username']) {
                
                echo "<hr style='margin: 20px 0; border: none; border-top: 1px solid var(--border);'>";
                echo "<h3 style='color: var(--text-main); font-weight: 700; margin-bottom: 15px; font-size: 1.2rem; text-transform: uppercase; letter-spacing: 0.5px;'><i class='fa-solid fa-lock-open' style='color: var(--primary);'></i> Passenger Private Details</h3>";
                echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Passenger Account:</strong> " . htmlspecialchars($trip['username']) . "</p>";
                echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Travel Class:</strong> " . htmlspecialchars($trip['travel_class']) . "</p>";
                echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Seat Number:</strong> <span style='color: var(--primary); font-weight: 600;'>" . htmlspecialchars($trip['seat_number']) . "</span></p>";
                echo "<p style='margin: 8px 0; font-size: 0.95rem; color: var(--text-main);'><strong>Total Passengers:</strong> " . htmlspecialchars($trip['passengers']) . " Passenger(s)</p>";
                echo "<p style='font-size: 0.8rem; color: var(--text-muted); margin-top: 15px; font-style: italic;'>Booking Timestamp: " . htmlspecialchars($trip['booking_date']) . "</p>";
                
            } else {
               
                echo "<hr style='margin: 20px 0; border: none; border-top: 1px solid var(--border);'>";
                echo "<p style='margin: 0; color: #b58900; font-style: italic; background: #fffdf6; border: 1px solid #f5eca6; padding: 12px; border-radius: 8px; font-size: 0.9rem; line-height: 1.5;'>";
                echo "<i class='fa-solid fa-lock' style='margin-right: 5px; color: #b58900;'></i> <strong>Private Data Encrypted:</strong> Private passenger profiles and seat layouts are locked. Only the verified ticket owner can unlock custom dashboard layouts.";
                echo "</p>";
            }
            
            echo "</div>";
        } else {
            echo "<p class='text-error text-center' style='color: #ff4d4d !important; font-weight: 500; margin-top: 15px; text-align: center; width: 100%;'><i class='fa-solid fa-circle-xmark'></i> Trip ID or Code not found in our records. Please verify and try again.</p>";
        }
    } else {
        echo "<p class='text-error text-center' style='color: #ff4d4d !important; text-align: center; width: 100%;'>Database connection failure.</p>";
    }
}
?>