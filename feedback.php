<?php

include 'connect.php';

$username = $_POST['username'];
$rating = $_POST['rating'];
$comment = $_POST['comment'];

$sql = "INSERT INTO feedback(username, rating, comment)
VALUES('$username','$rating','$comment')";

if($conn->query($sql)==TRUE){
    echo "Feedback submitted successfully!";
}else{
    echo "Error: ".$conn->error;
}

?>