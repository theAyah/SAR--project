<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username'])){
    header("Location: signin.php");
    exit();
}

if(isset($_POST['update_profile'])){
    $currentUser = $_SESSION['username'];
    
    $fullname = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $newPassword = $_POST['new_password'];

    // تم حذف الفاصلة الزائدة بنجاح ليعمل استعلام MariaDB بامتياز
    $updateQuery = "UPDATE users SET 
                    full_name = '$fullname', 
                    email = '$email', 
                    mobile = '$mobile' 
                    WHERE username = '$currentUser'";

    if($conn->query($updateQuery) === TRUE){
        $_SESSION['full_name'] = $fullname;

        if(!empty($newPassword)){
            $securePassword = $conn->real_escape_string($newPassword);
            $passwordQuery = "UPDATE users SET password = '$securePassword' WHERE username = '$currentUser'";
            $conn->query($passwordQuery);
        }

        echo "<script>
                alert('Your profile and account settings have been successfully updated! ✨');
                window.location.href = 'profile.php';
              </script>";
        exit();
    } else {
        echo "Error updating database records: " . $conn->error;
    }
}
?>