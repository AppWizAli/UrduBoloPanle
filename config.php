<?php
$servername = "localhost";
$username = "u223360224_urdubolo2";           // ✅ Replace with the user you created
$password = "Officer3765@2";   // ✅ Use the correct password here
$dbname = "u223360224_urdubolodb2";                // ✅ New database name you imported into

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
