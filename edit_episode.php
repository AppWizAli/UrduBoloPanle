<?php
session_start();
include "config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    // Redirect to login page or any other page you prefer
    header("Location: login.php");
    exit;
}

// Handle AJAX update requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_update'])) {
    header('Content-Type: application/json');
    
    $episode_id = isset($_POST['episode_id']) ? intval($_POST['episode_id']) : 0;
    $season_id = isset($_POST['season_id']) ? intval($_POST['season_id']) : 0;
    $episode_number = isset($_POST['episode_number']) ? trim($_POST['episode_number']) : '';
    $video_path = isset($_POST['video_path']) ? trim($_POST['video_path']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $privacy = isset($_POST['privacy']) ? trim($_POST['privacy']) : 'private';
    $download_access = isset($_POST['downloadAccessOptions']) ? trim($_POST['downloadAccessOptions']) : 'never';
    $thumbnail = isset($_POST['thumbnail']) ? trim($_POST['thumbnail']) : '';
    
    if ($episode_id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid episode ID']);
        exit;
    }
    
    if (empty($video_path)) {
        echo json_encode(['status' => 'error', 'message' => 'Video path cannot be empty']);
        exit;
    }
    
    // Update query
    $sql = "UPDATE episode SET episode_number = ?, video_path = ?, description = ?, privacy = ?, download_access = ?, thumbnail = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("ssssssi", $episode_number, $video_path, $description, $privacy, $download_access, $thumbnail, $episode_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success', 
            'message' => 'Episode updated successfully',
            'episode_id' => $episode_id,
            'season_id' => $season_id
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update episode: ' . $stmt->error]);
    }
    
    $stmt->close();
    $conn->close();
    exit;
}

// Check if id is provided and fetch episode details for editing
$episode_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$episode = null;

if ($episode_id > 0) {
    $sql = "SELECT * FROM episode WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $episode_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $episode = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>DeskApp - Bootstrap Admin Dashboard HTML Template</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="vendors/images/favicon-16x16.png">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
    <link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="src/plugins/jvectormap/jquery-jvectormap-2.0.3.css">
    <link rel="stylesheet" type="text/css" href="vendors/styles/style.css">
    <link rel="stylesheet" href="vendors/styles/mycss/Darams.css">
    <link rel="stylesheet" href="vendors/styles//css/custom.css">
    <!--google material icon-->
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <style>
        /* Pop-up overlay styling */
        #upload-overlay {
            display: none;
            position: fixed;
            width: 20%;
            height: 30%;
            top: 45%;
            left: 45%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            text-align: center;
        }

        #upload-overlay .loading-text {
            background: white;
            padding: 20px;
            border-radius: 10px;
            font-size: 20px;
            font-weight: bold;
        }

        /* Progress bar styling */
        .progress-container {
            margin-top: 20px;
            width: 100%;
            background-color: #f3f3f3;
            border-radius: 5px;
        }

        .progress-bar {
            width: 0;
            height: 20px;
            background-color: #4caf50;
            border-radius: 5px;
            text-align: center;
        }

        .progress-percentage {
            font-size: 16px;
            margin-top: 10px;
        }

        /* Blurred body when uploading */
        .blur-body {
            filter: blur(5px);
        }

        .encryption-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            margin-left: 10px;
        }

        .encryption-badge.encrypted {
            background-color: #28a745;
            color: white;
        }

        .encryption-badge.not-encrypted {
            background-color: #dc3545;
            color: white;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
    </style>
</head>

<body>
    <?php include "header.php"; ?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="xs-pd-20-10 pd-ltr-20">
            <div class="page-header">
                <div class="dashboard-header mb-4 p-3 rounded shadow-sm bg-white">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="page-title">
                            <h4 class="mb-0">Dashboard</h4>
                            <small>Overview and statistics of your admin panel</small>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent mb-0 p-0">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Default Basic Forms Start -->
            <div class="pd-20 card-box mb-30">
                <div class="dashboard-header mb-4 p-3 rounded shadow-sm bg-white">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="page-title">
                            <h4 class="mb-0"><?php echo $episode_id > 0 ? 'Edit Episode' : 'Add Episode'; ?></h4>
                            <small><?php echo $episode_id > 0 ? 'Edit the episode details below' : 'Add all types of episodes'; ?></small>
                        </div>
                    </div>
                </div>

                <!-- Alert Messages -->
                <div id="alertMessage" class="alert"></div>

                <form id="episodeForm">
                    <!-- Hidden field for episode_id -->
                    <?php if ($episode_id > 0) { ?>
                        <input type="hidden" name="episode_id" value="<?php echo $episode_id; ?>" />
                    <?php } ?>
                    <!-- Hidden field for season_id -->
                    <input type="hidden" name="season_id" value="<?php echo isset($episode['season_id']) ? intval($episode['season_id']) : 0; ?>" />

                    <!-- Episode details fields -->
                    <div class="episode-container">
                        <div class="episode">
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Episode No:</label>
                                <div class="col-sm-12 col-md-10">
                                    <input class="form-control" placeholder="Enter Episode Number" type="number" name="episode_number" value="<?php echo isset($episode['episode_number']) ? htmlspecialchars($episode['episode_number']) : ''; ?>" required />
                                </div>
                            </div>

                            <div class="form-group row custom-file-upload-group">
                                <label class="col-sm-12 col-md-2 col-form-label">
                                    Video Path
                                    <span class="encryption-badge" id="encryptionBadge">Checking...</span>
                                </label>
                                <div class="col-sm-12 col-md-10">
                                    <input class="form-control" id="video-upload" type="text" name="video_path" value="<?php echo isset($episode['video_path']) ? htmlspecialchars($episode['video_path']) : ''; ?>" required>
                                    <small class="form-text text-muted">The video URL will be automatically encrypted before saving</small>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Description:</label>
                                <div class="col-sm-12 col-md-10">
                                    <textarea class="form-control" placeholder="Enter description here..." rows="4" name="description"><?php echo isset($episode['description']) ? htmlspecialchars($episode['description']) : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Privacy:</label>
                                <div class="col-sm-12 col-md-10">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="privacy" id="privacyPublic" value="public" <?php echo isset($episode['privacy']) && $episode['privacy'] == 'public' ? 'checked' : ''; ?> />
                                        <label class="form-check-label" for="privacyPublic">Public</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="privacy" id="privacyPrivate" value="private" <?php echo isset($episode['privacy']) && $episode['privacy'] == 'private' ? 'checked' : ''; ?> />
                                        <label class="form-check-label" for="privacyPrivate">Private</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Download Access:</label>
                                <div class="col-sm-12 col-md-10">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions" id="accessGallery" value="gallery" <?php echo isset($episode['download_access']) && $episode['download_access'] == 'gallery' ? 'checked' : ''; ?> />
                                        <label class="form-check-label" for="accessGallery">Gallery</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions" id="accessAppStorage" value="appStorage" <?php echo isset($episode['download_access']) && $episode['download_access'] == 'appStorage' ? 'checked' : ''; ?> />
                                        <label class="form-check-label" for="accessAppStorage">App Storage</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions" id="accessBoth" value="both" <?php echo isset($episode['download_access']) && $episode['download_access'] == 'both' ? 'checked' : ''; ?> />
                                        <label class="form-check-label" for="accessBoth">Both</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions" id="accessNever" value="never" <?php echo isset($episode['download_access']) && $episode['download_access'] == 'never' ? 'checked' : ''; ?> />
                                        <label class="form-check-label" for="accessNever">Never</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row custom-file-upload-group">
                                <label class="col-sm-12 col-md-2 col-form-label">Thumbnail Path</label>
                                <div class="col-sm-12 col-md-10">
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="thumbnail-upload"
                                        name="thumbnail"
                                        value="<?php echo isset($episode['thumbnail']) ? htmlspecialchars($episode['thumbnail']) : ''; ?>"
                                        <?php echo $episode_id > 0 ? '' : 'required'; ?> />
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12 col-md-2"></div>
                        <div class="col-sm-12 col-md-10">
                            <button type="submit" id="submitEpisodesBtn" class="btn btn-custom-red">
                                <i class="fas fa-<?php echo $episode_id > 0 ? 'edit' : 'plus-circle'; ?>"></i>
                                <?php echo $episode_id > 0 ? 'Update Episode' : 'Submit Episodes'; ?>
                            </button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <div id="upload-overlay">
        <div class="loading-text">
            Processing...
            <div class="progress-container">
                <div class="progress-bar" id="progress-bar"></div>
            </div>
            <div class="progress-percentage" id="progress-percentage">0%</div>
        </div>
    </div>

    <!-- js -->
    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>
    <script src="vendors/js/jquery-3.3.1.slim.min.js"></script>
    <script src="vendors/js/popper.min.js"></script>
    <script src="vendors/js/jquery-3.3.1.min.js"></script>

    <!-- CryptoJS Library for AES Encryption -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $(".xp-menubar").on('click', function() {
                $("#sidebar").toggleClass('active');
                $("#content").toggleClass('active');
            });

            $('.xp-menubar,.body-overlay').on('click', function() {
                $("#sidebar,.body-overlay").toggleClass('show-nav');
            });
        });
    </script>

    <script>
        // IMPORTANT: Use the same secret key as in add_episode.php
        const ENCRYPTION_KEY = 'MySecureKey32CharactersLongasdfg'; // 32 characters for AES-256
        const IV_LENGTH = 16;

        // Function to check if a string is encrypted (base64 encoded)
        function isEncrypted(str) {
            if (!str || str.trim() === '') return false;

            // Check if it looks like a URL (has http/https or common file extensions)
            if (str.match(/^https?:\/\//i) || str.match(/\.(mp4|m3u8|webm|mov|avi)$/i)) {
                return false;
            }

            // Check if it's a valid base64 string
            const base64Regex = /^[A-Za-z0-9+/]+=*$/;
            if (!base64Regex.test(str)) return false;

            // Additional check: encrypted data should be longer than typical URLs
            if (str.length < 40) return false;

            return true;
        }

        // Function to encrypt video URL
        function encryptVideoUrl(url) {
            try {
                // Check if already encrypted
                if (isEncrypted(url)) {
                    console.log('URL is already encrypted');
                    return url;
                }

                // Generate a random IV
                const iv = CryptoJS.lib.WordArray.random(IV_LENGTH);

                // Encrypt the URL using AES
                const encrypted = CryptoJS.AES.encrypt(url, CryptoJS.enc.Utf8.parse(ENCRYPTION_KEY), {
                    iv: iv,
                    mode: CryptoJS.mode.CBC,
                    padding: CryptoJS.pad.Pkcs7
                });

                // Combine IV and encrypted data
                const combined = iv.concat(encrypted.ciphertext);

                // Return as base64 string
                return CryptoJS.enc.Base64.stringify(combined);
            } catch (error) {
                console.error('Encryption error:', error);
                throw new Error('Failed to encrypt video URL');
            }
        }

        // Check encryption status on page load
        document.addEventListener('DOMContentLoaded', function() {
            const videoInput = document.getElementById('video-upload');
            const badge = document.getElementById('encryptionBadge');

            if (videoInput && videoInput.value) {
                const videoPath = videoInput.value;
                if (isEncrypted(videoPath)) {
                    badge.textContent = 'Encrypted';
                    badge.className = 'encryption-badge encrypted';
                } else {
                    badge.textContent = 'Not Encrypted';
                    badge.className = 'encryption-badge not-encrypted';
                }
            } else {
                badge.textContent = 'No Video';
                badge.className = 'encryption-badge';
            }

            // Update badge when video path changes
            videoInput.addEventListener('input', function() {
                const videoPath = this.value;
                if (videoPath) {
                    if (isEncrypted(videoPath)) {
                        badge.textContent = 'Encrypted';
                        badge.className = 'encryption-badge encrypted';
                    } else {
                        badge.textContent = 'Not Encrypted';
                        badge.className = 'encryption-badge not-encrypted';
                    }
                } else {
                    badge.textContent = 'No Video';
                    badge.className = 'encryption-badge';
                }
            });
        });

        // Form submission with encryption
        document.getElementById('submitEpisodesBtn').addEventListener('click', async function(event) {
            event.preventDefault();

            const form = document.getElementById('episodeForm');
            const overlay = document.getElementById('upload-overlay');
            const progressBar = document.getElementById('progress-bar');
            const progressPercentage = document.getElementById('progress-percentage');
            const alertMessage = document.getElementById('alertMessage');
            const badge = document.getElementById('encryptionBadge');

            // Get form data
            const episodeId = form.querySelector('input[name="episode_id"]')?.value || 0;
            const seasonId = form.querySelector('input[name="season_id"]').value;
            const episodeNumber = form.querySelector('input[name="episode_number"]').value;
            const videoPath = form.querySelector('input[name="video_path"]').value;
            const description = form.querySelector('textarea[name="description"]').value;
            const privacy = form.querySelector('input[name="privacy"]:checked')?.value || 'private';
            const downloadAccess = form.querySelector('input[name="downloadAccessOptions"]:checked')?.value || 'never';
            const thumbnail = form.querySelector('input[name="thumbnail"]').value;

            // Show overlay
            overlay.style.display = 'block';
            progressBar.style.width = '30%';
            progressPercentage.textContent = '30%';

            try {
                // Encrypt video URL if not already encrypted
                let finalVideoPath = videoPath;
                if (!isEncrypted(videoPath)) {
                    finalVideoPath = encryptVideoUrl(videoPath);
                    console.log('Video URL encrypted successfully');
                }

                progressBar.style.width = '60%';
                progressPercentage.textContent = '60%';

                // Prepare form data
                const formData = new FormData();
                formData.append('ajax_update', '1');
                formData.append('episode_id', episodeId);
                formData.append('season_id', seasonId);
                formData.append('episode_number', episodeNumber);
                formData.append('video_path', finalVideoPath);
                formData.append('description', description);
                formData.append('privacy', privacy);
                formData.append('downloadAccessOptions', downloadAccess);
                formData.append('thumbnail', thumbnail);

                // Send request
                const response = await fetch(window.location.href.split('?')[0], {
                    method: 'POST',
                    body: formData
                });

                progressBar.style.width = '90%';
                progressPercentage.textContent = '90%';

                const result = await response.json();

                progressBar.style.width = '100%';
                progressPercentage.textContent = '100%';

                if (result.status === 'success') {
                    // Update badge
                    badge.textContent = 'Encrypted';
                    badge.className = 'encryption-badge encrypted';

                    // Update video path input
                    form.querySelector('input[name="video_path"]').value = finalVideoPath;

                    // Show success message
                    alertMessage.textContent = 'Episode updated successfully! Redirecting...';
                    alertMessage.className = 'alert alert-success show';

                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'view_episods.php?season_id=' + seasonId;
                    }, 2000);
                } else {
                    throw new Error(result.message || 'Update failed');
                }

            } catch (error) {
                console.error('Error:', error);
                alertMessage.textContent = 'Error: ' + error.message;
                alertMessage.className = 'alert alert-danger show';
                overlay.style.display = 'none';
            }
        });
    </script>
</body>

</html>