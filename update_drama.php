<?php
session_start();
include "config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    // Redirect to login page or any other page you prefer
    header("Location: login.php");
    exit;
}
// Process form submission
// Process form submission
// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape variables for security
    $id = $conn->real_escape_string($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $drama_number = intval($_POST['drama_number']);
    $total_seasons = intval($_POST['total_seasons']);
    $thumbnail = isset($_POST['thumbnail']) ? trim($_POST['thumbnail']) : '';

    // Handle file upload for thumbnail if provided
    // if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
    //     $target_dir = "uploads/";
    //     $target_file = $target_dir . basename($_FILES["thumbnail"]["name"]);
    //     if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
    //         $thumbnail = $target_file;
    //     } else {
    //         echo "Sorry, there was an error uploading your file.";
    //     }
    // }

    // Update drama in the database
    $sql = "UPDATE drama SET ";
    $sql .= "name = '" . $name . "', ";
    $sql .= "drama_number = " . $drama_number . ", ";
    $sql .= "total_seasons = " . $total_seasons . " ";
    if (!empty($thumbnail)) {
        $sql .= ", thumbnail = '" . $thumbnail . "' ";
    }
    $sql .= "WHERE id = " . $id;

    if ($conn->query($sql) === TRUE) {
        header("Location: product.php?drama_id=$id"); // Redirect to appropriate page
    } else {
        echo "Error updating drama: " . $conn->error;
    }
}

$conn->close();
?>
