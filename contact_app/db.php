

<?php 


$host = "localhost";
$user = "root";
$pass = "";
$db   = "contact_db";

$conn = new mysqli($host, $user, $pass, $db);

// conncetion checker
if($conn->connect_error){
    die("connection failed" . $conn->connect_error);
}

?>





