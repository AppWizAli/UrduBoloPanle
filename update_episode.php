<?php
include "config.php";
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $episode_id = isset($_POST['episode_id']) ? intval($_POST['episode_id']) : 0;
    $season_id = intval($_POST['season_id']);
    $episode_number = intval($_POST['episode_number']);
    $description = $_POST['description'];
    $privacy = $_POST['privacy'] ?? '';
    $download_access = $_POST['downloadAccessOptions'][0] ?? '';
    $video_path = isset($_POST['video_path']) ? trim($_POST['video_path']) : null;
    $thumbnail_path = isset($_POST['thumbnail']) ? trim($_POST['thumbnail']) : null;


    if ($episode_id > 0) {
        $sql = "UPDATE episode SET episode_number = ?, description = ?, privacy = ?, download_access = ?";
        $params = [$episode_number, $description, $privacy, $download_access];
        $types = "isss";

        if ($video_path) {
            $sql .= ", video_path = ?";
            $params[] = $video_path;
            $types .= "s";
        }

        if ($thumbnail_path) {
            $sql .= ", thumbnail = ?";
            $params[] = $thumbnail_path;
            $types .= "s";
        }

        $sql .= " WHERE id = ?";
        $params[] = $episode_id;
        $types .= "i";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
    } else {
        $sql = "INSERT INTO episode (season_id, episode_number, video_path, description, privacy, download_access, thumbnail)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssss", $season_id, $episode_number, $video_path, $description, $privacy, $download_access, $thumbnail_path);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: view_episods.php?season_id=$season_id");
    exit;
}
?>
