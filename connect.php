
<?php

$host= "localhost";
$user="root";
$pass="";
$db="sar_database";
$conn = new mysqli($host,$user,$pass,$db);

if($conn -> connect_error){
    echo "Failed".$conn ->connect_error;
}

?>