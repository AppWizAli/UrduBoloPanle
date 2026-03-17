<?php
session_start();
include "config.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $season_id = intval($_POST['season_id']);
    $episode_number = intval($_POST['episode_number']);
    $description = $_POST['description'] ?? '';
    $privacy = $_POST['privacyOptions'] ?? 'public';
    $download_access = $_POST['downloadAccessOptions'] ?? 'never';
    $thumbnail_path = $_POST['thumbnail'] ?? '';
    $video_path = $_POST['video'] ?? '';

    // $thumbnail_dir = "thumbnails/";
    // $video_dir = "videos/";


    // === Handle Thumbnail Upload ===
    // if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
    //     $thumb_name = basename($_FILES['thumbnail']['name']);
    //     $thumbnail_path = $thumbnail_dir . $thumb_name;

    //     // Check file system for duplicate
    //     if (file_exists($thumbnail_path)) {
    //         echo json_encode(['status' => 'error', 'message' => 'Thumbnail file already exists. Please rename the file.']);
    //         exit;
    //     }

    //     if (!is_dir($thumbnail_dir)) mkdir($thumbnail_dir, 0755, true);
    //     if (!move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumbnail_path)) {
    //         echo json_encode(['status' => 'error', 'message' => 'Failed to upload thumbnail.']);
    //         exit;
    //     }
    // }

    // === Handle Video Upload ===
    // if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
    //     $video_name = basename($_FILES['video']['name']);
    //     $video_path = $video_dir . $video_name;

    //     // Check file system for duplicate
    //     if (file_exists($video_path)) {
    //         echo json_encode(['status' => 'error', 'message' => 'Video file already exists. Please rename the file.']);
    //         exit;
    //     }

    //     if (!is_dir($video_dir)) mkdir($video_dir, 0755, true);
    //     if (!move_uploaded_file($_FILES['video']['tmp_name'], $video_path)) {
    //         echo json_encode(['status' => 'error', 'message' => 'Failed to upload video.']);
    //         exit;
    //     }
    // }

    // === Insert into DB ===
    $stmt = $conn->prepare("INSERT INTO episode (season_id, episode_number, video_path, description, privacy, download_access, thumbnail) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("iisssss", $season_id, $episode_number, $video_path, $description, $privacy, $download_access, $thumbnail_path);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Episode uploaded successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database preparation error: ' . $conn->error]);
    }
}

$conn->close();