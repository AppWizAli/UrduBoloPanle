<?php
session_start();
include "config.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    // Redirect to login page or any other page you prefer
    header("Location: login.php");
    exit;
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

    <!----css3---->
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
            top: 25%;
            left: 80%;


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
                            <small>Welcome to the main control panel</small>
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
                <div class="clearfix">
                    <div class="section-header-custom">
                        <h4 class="section-title-custom">ADD EPISODE</h4>
                        <p class="section-subtitle-custom">Add All Types of Episodes</p>
                    </div>
                </div>

                <form id="episodeForm" action="submit_episode.php" method="POST" enctype="multipart/form-data">
                    <!-- Hidden field for season_id -->
                    <input type="hidden" name="season_id" value="<?php echo isset($_GET['season_id']) ? intval($_GET['season_id']) : 0; ?>" />

                    <!-- Episode details fields -->
                    <div class="episode-container">
                        <div class="episode">
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Episode No:</label>
                                <div class="col-sm-12 col-md-10">
                                    <input class="form-control" placeholder="Enter Episode Number" type="number" name="episode_number[]" required />
                                </div>
                            </div>

                            <div class="form-group row custom-file-upload-group">
                                <label class="col-sm-12 col-md-2 col-form-label">Video Path</label>
                                <div class="col-sm-12 col-md-10">
                                    <input type="text" class="form-control" id="video-upload" name="video[]" placeholder="Video Path" required>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Description:</label>
                                <div class="col-sm-12 col-md-10">
                                    <textarea class="form-control" placeholder="Enter description here..." rows="4" name="description[]"></textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Privacy:</label>
                                <div class="col-sm-12 col-md-10">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="privacyOptions[0]" id="privacyPublic" value="public" />
                                        <label class="form-check-label" for="privacyPublic">Public</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="privacyOptions[0]" id="privacyPrivate" value="private" checked />
                                        <label class="form-check-label" for="privacyPrivate">Private</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Download Access:</label>
                                <div class="col-sm-12 col-md-10">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions[0]" id="accessGallery" value="gallery" />
                                        <label class="form-check-label" for="accessGallery">Gallery</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions[0]" id="accessAppStorage" value="appStorage" checked />
                                        <label class="form-check-label" for="accessAppStorage">App Storage</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions[0]" id="accessBoth" value="both" />
                                        <label class="form-check-label" for="accessBoth">Both</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="downloadAccessOptions[0]" id="accessNever" value="never" />
                                        <label class="form-check-label" for="accessNever">Never</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row custom-file-upload-group">
                                <label class="col-sm-12 col-md-2 col-form-label">Thumbnail Path</label>
                                <div class="col-sm-12 col-md-10">
                                    <input type="text" class="form-control" id="thumbnail-upload" name="thumbnail[]" placeholder="Thumbnail Path" required>
                                </div>
                            </div>


                            <!-- Progress bar for each episode -->
                            <div class="episode-progress">
                                <div class="progress-container">
                                    <div class="episode-progress-bar" style="width: 0%; background-color: #4caf50; color: white; text-align: center;">0%</div>
                                </div>
                                <div class="episode-status">Uploading...</div>
                            </div>
                        </div>
                    </div>

                    <!-- Add more episodes button -->
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-2"></div>
                        <div class="col-sm-12 col-md-10">
                            <button type="button" class="btn btn-custom-red" id="addEpisodeBtn">
                                <i class="fas fa-plus-circle"></i> Add Epi.
                            </button>
                        </div>
                    </div>

                    <!-- Submit episodes button -->
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-2"></div>
                        <div class="col-sm-12 col-md-10">
                            <button type="submit" class="btn btn-custom-red" id="submitEpisodesBtn">
                                <i class="fas fa-paper-plane"></i> Submit
                            </button>
                        </div>
                    </div>

                </form>


            </div>
        </div>
    </div>

    <!-- js -->
    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>
    <script src="src/plugins/jQuery-Knob-master/jquery.knob.min.js"></script>
    <script src="src/plugins/highcharts-6.0.7/code/highcharts.js"></script>
    <script src="src/plugins/highcharts-6.0.7/code/highcharts-more.js"></script>
    <script src="src/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"></script>
    <script src="src/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="vendors/scripts/dashboard2.js"></script>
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
        // IMPORTANT: Use the same secret key in your Android Kotlin app for decryption
        const ENCRYPTION_KEY = 'MySecureKey32CharactersLongasdfg'; // 32 characters for AES-256
        const IV_LENGTH = 16; // AES block size
        
        // Function to encrypt video URL
        function encryptVideoUrl(url) {
            try {
                // Generate a random IV (Initialization Vector)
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

        document.getElementById('submitEpisodesBtn').addEventListener('click', async function(event) {
            event.preventDefault();

            const season_id = new URLSearchParams(window.location.search).get('season_id');
            const episodes = document.querySelectorAll('.episode');
            const totalEpisodes = episodes.length;
            let errorsOccurred = false;
            let errorMessages = [];

            for (let i = 0; i < totalEpisodes; i++) {
                const episode = episodes[i];
                const statusElement = episode.querySelector('.episode-status');
                const episodeProgressBar = episode.querySelector('.episode-progress-bar');
                const formData = new FormData();

                const episodeNumber = episode.querySelector('input[name="episode_number[]"]').value;
                const description = episode.querySelector('textarea[name="description[]"]').value;
                const privacy = episode.querySelector(`input[name="privacyOptions[${i}]"]:checked`)?.value || 'public';
                const downloadAccess = episode.querySelector(`input[name="downloadAccessOptions[${i}]"]:checked`)?.value || 'never';
                const videoPath = episode.querySelector('input[name="video[]"]').value;
                const thumbPath = episode.querySelector('input[name="thumbnail[]"]').value;

                // Encrypt the video URL before sending
                let encryptedVideoUrl;
                try {
                    encryptedVideoUrl = encryptVideoUrl(videoPath);
                    console.log('Original URL:', videoPath);
                    console.log('Encrypted URL:', encryptedVideoUrl);
                } catch (error) {
                    errorsOccurred = true;
                    statusElement.textContent = `Error encrypting video URL for episode ${i + 1}: ${error.message}`;
                    statusElement.style.color = 'red';
                    errorMessages.push(`Episode ${i + 1}: ${error.message}`);
                    continue;
                }

                // Prepare FormData with encrypted video URL
                formData.append('season_id', season_id);
                formData.append('episode_number', episodeNumber);
                formData.append('description', description);
                formData.append('privacyOptions', privacy);
                formData.append('downloadAccessOptions', downloadAccess);
                formData.append('video', encryptedVideoUrl); // Send encrypted URL
                formData.append('thumbnail', thumbPath);

                // Show uploading...
                statusElement.textContent = `Uploading episode ${i + 1}/${totalEpisodes}...`;
                statusElement.style.color = 'black';

                try {
                    const response = await uploadEpisode(formData, (progress) => {
                        episodeProgressBar.style.width = `${progress}%`;
                        episodeProgressBar.textContent = `Episode ${i + 1}/${totalEpisodes} - ${progress}%`;
                    });

                    if (response.status === 'success') {
                        statusElement.textContent = `Episode ${i + 1}/${totalEpisodes} uploaded successfully!`;
                        statusElement.style.color = 'green';
                    } else {
                        throw new Error(response.message);
                    }
                } catch (error) {
                    errorsOccurred = true;
                    statusElement.textContent = `Error uploading episode ${i + 1}: ${error.message}`;
                    statusElement.style.color = 'red';
                    errorMessages.push(`Episode ${i + 1}: ${error.message}`);
                }
            }

            // Final result
            if (errorsOccurred) {
                alert('Some episodes failed to upload:\n' + errorMessages.join('\n'));
            } else {
                window.location.href = `view_episods.php?season_id=${season_id}`;
            }
        });

        async function checkIfFilenameExists(fileName, type) {
            const response = await fetch('check_filename.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    name: fileName,
                    type: type
                })
            });

            if (!response.ok) throw new Error('Failed to check file name on server.');
            const result = await response.json();
            return result.exists;
        }
        
        // Upload function using XMLHttpRequest with progress
        async function uploadEpisode(formData, onProgress) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'submit_episode.php', true);

                xhr.upload.onprogress = function(event) {
                    if (event.lengthComputable) {
                        const percentComplete = Math.round((event.loaded / event.total) * 100);
                        onProgress(percentComplete);
                    }
                };

                xhr.onload = function() {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.status === 'success') {
                                resolve(response);
                            } else {
                                reject(new Error(response.message || 'Upload failed due to an unknown error.'));
                            }
                        } catch (e) {
                            reject(new Error('Invalid server response. Please check console for details.'));
                            console.error('Server response error:', xhr.responseText);
                        }
                    } else {
                        reject(new Error(`HTTP error: ${xhr.status}`));
                    }
                };

                xhr.onerror = function() {
                    reject(new Error('Network error during upload.'));
                };

                xhr.send(formData);
            });
        }
    </script>

    <script>
        // Adding more episodes dynamically
        document.getElementById('addEpisodeBtn').addEventListener('click', function() {
            const container = document.querySelector('.episode-container');
            const episodes = document.querySelectorAll('.episode');
            const newEpisode = episodes[0].cloneNode(true);
            const newIndex = episodes.length;
            newEpisode.querySelectorAll('input[type="radio"]').forEach(radio => {
                if (radio.value === 'public' || radio.value === 'private') {
                    radio.name = `privacyOptions[${newIndex}]`;
                } else {
                    radio.name = `downloadAccessOptions[${newIndex}]`;
                }
                radio.checked = false;
            });
            newEpisode.querySelector('input[value="private"]').checked = true;
            newEpisode.querySelector('input[value="appStorage"]').checked = true;
            container.appendChild(newEpisode);
        });
    </script>
</body>

</html>