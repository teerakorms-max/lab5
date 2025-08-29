<?php
$servername = "localhost";
$username = "teerakorn";
$password = "PLUB2005";
$db = "teerakorn";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";
?>