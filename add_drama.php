<?php

session_start();
include "config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    // Redirect to login page or any other page you prefer
    header("Location: login.php");
    exit;
}
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $dramaNumber = $_POST['drama_number'];
    $totalSeasons = $_POST['total_seasons'];
    $thumbnail = isset($_POST['thumbnail']) ? trim($_POST['thumbnail']) : '';

    // // Handle file upload
    // if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
    //     $target_dir = "uploads/"; // Directory to upload files
    //     $target_file = $target_dir . basename($_FILES["thumbnail"]["name"]);
    //     $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    //     // Check if image file is a actual image or fake image
    //     $check = getimagesize($_FILES["thumbnail"]["tmp_name"]);
    //     if($check !== false) {
    //         if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
    //             $thumbnail = $target_file; // Set the thumbnail path for database
    //         } else {
    //             echo "Sorry, there was an error uploading your file.";
    //         }
    //     } else {
    //         echo "File is not an image.";
    //     }
    // }

    // SQL query to insert new drama
    $sql = "INSERT INTO drama (name, drama_number, total_seasons, thumbnail) VALUES ('$name', '$dramaNumber', '$totalSeasons', '$thumbnail')";

    if ($conn->query($sql) === TRUE) {
        header("Location: product.php");

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close database connection
$conn->close();
?>   