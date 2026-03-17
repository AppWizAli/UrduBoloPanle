<?php
session_start();
include "config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $drama_id = intval($_POST['drama_id']);
    $season_number = intval($_POST['season_number']);
    $total_episodes = intval($_POST['total_episodes']);
    $thumbnail = isset($_POST['thumbnail']) ? trim($_POST['thumbnail']) : '';

    // Handle file upload
    // if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
    //     // Define the target directory for file uploads
    //     $target_dir = "uploads/";  // Changed from "seasons/" to "uploads/"

    //     // Sanitize the file name to avoid spaces and special characters
    //     $filename = basename($_FILES["thumbnail"]["name"]);
    //     $filename = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $filename);

    //     // Construct the full path where the file will be stored
    //     $target_file = $target_dir . $filename;

    //     // Check if the directory exists and is writable
    //     if (!is_dir($target_dir)) {
    //         echo "Error: Target directory does not exist.";
    //         exit();
    //     } elseif (!is_writable($target_dir)) {
    //         echo "Error: Target directory is not writable.";
    //         exit();
    //     }

    //     // Move the uploaded file to the target directory
    //     if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
    //         $thumbnail = $target_file; // Store the relative path of the uploaded file
    //     } else {
    //         echo "Error: File upload failed.";
    //         exit();
    //     }
    // } else {
    //     echo "Error: No file uploaded or file upload error.";
    //     exit();
    // }

    // Insert season into the database
    $stmt = $conn->prepare("INSERT INTO season (drama_id, season_number, total_episodes, thumbnail) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("iiis", $drama_id, $season_number, $total_episodes, $thumbnail);

        if ($stmt->execute()) {
            echo "Season added successfully.";
            header("Location: view_season.php?drama_id=$drama_id");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Close database connection
$conn->close();
?>
