<?php
session_start();
include 'connect.php';

if(isset($_POST['CreateAccount'])){
    $fullname = $_POST['full_name']; 
    $username = $_POST['username'];
    $nationalId = $_POST['national_id'];
    $dob = $_POST['dob'];
    $nationality = $_POST['nationality'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $checkEmail = "SELECT * From users where email='$email'";
    $result = $conn->query($checkEmail);
    if($result->num_rows > 0){
        echo "Email Already Exist, try another one";
    } else {
        
        $insertQuery = "INSERT INTO users(full_name, username, national_id, dob, nationality, mobile, email, password)
                        VALUES('$fullname', '$username', '$nationalId', '$dob', '$nationality', '$mobile', '$email', '$password')";

        if($conn->query($insertQuery) == TRUE){
            header("location: SignIn.html");
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

if(isset($_POST['SignIn'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' and password='$password'";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION['username'] = $row['username'];
        $_SESSION['full_name'] = $row['full_name'];
        
        header("Location: BookTicket.php");
        exit();
    } else {
        echo "Not Found, incorrect username or password";
    }
}


?>