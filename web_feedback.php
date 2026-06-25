<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    
    $sql = "INSERT INTO website_reviews (username, rating, comment) VALUES ('$username', '$rating', '$comment')";

    if($conn->query($sql) === TRUE){
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>