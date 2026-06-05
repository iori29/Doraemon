<?php
$user = "root";
$pass = "";
$db   = "dbdoraemon";

$conn = false;
foreach ([3307, 3306] as $port) {
    $conn = @mysqli_connect("127.0.0.1", $user, $pass, $db, $port);
    if ($conn) {
        break;
    }
}

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$tablelogin = "tbl_users";
?>
