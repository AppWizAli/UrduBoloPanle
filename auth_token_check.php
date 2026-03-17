<?php
// Set a shared secret token (same as in your RetrofitClient.kt)
$AUTH_SECRET = "jkS29jK23nNs92mK91gF92Ks1";

// Try to get the headers
if (function_exists('apache_request_headers')) {
    $headers = apache_request_headers();
} else {
    // Fallback for non-Apache servers
    $headers = getallheaders();
}

// Check for Authorization header
if (!isset($headers['Authorization']) || $headers['Authorization'] !== "Bearer $AUTH_SECRET") {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access."]);
    exit;
}
?>
