<?php
/**
 * Image Upload Endpoint
 *
 * Accepts a multipart/form-data POST with:
 *   - image:      the uploaded file
 *   - filename:   the target filename to save as (e.g., "hero-bg.jpg")
 *   - csrf_token: CSRF token for validation
 *
 * Validates file type and size, then saves to ../images/
 */
require_once __DIR__ . '/config.php';
require_login();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Method not allowed.'], 405);
}

// CSRF validation
$csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!validate_csrf($csrfToken)) {
    json_response(['success' => false, 'error' => 'Invalid or missing CSRF token.'], 403);
}

// Check for uploaded file
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
        UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
        UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
        UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Server missing temporary folder.',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
        UPLOAD_ERR_EXTENSION  => 'Upload blocked by server extension.',
    ];
    $code = $_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE;
    $msg = $errorMessages[$code] ?? 'Unknown upload error.';
    json_response(['success' => false, 'error' => $msg], 400);
}

$file = $_FILES['image'];

// Validate file size (5 MB max)
$maxSize = 5 * 1024 * 1024; // 5 MB
if ($file['size'] > $maxSize) {
    json_response(['success' => false, 'error' => 'File too large. Maximum size is 5 MB.'], 400);
}

// Validate MIME type
$allowedMime = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
];

$finfo = new finfo(FILEINFO_MIME_TYPE);
$detectedMime = $finfo->file($file['tmp_name']);

if (!in_array($detectedMime, $allowedMime, true)) {
    json_response(['success' => false, 'error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WebP.'], 400);
}

// Validate file extension
$targetFilename = $_POST['filename'] ?? '';
if (empty($targetFilename)) {
    // Fallback: use original filename
    $targetFilename = basename($file['name']);
}

// Sanitize filename — only allow safe characters
$targetFilename = preg_replace('/[^a-zA-Z0-9._\-]/', '', $targetFilename);

if (empty($targetFilename)) {
    json_response(['success' => false, 'error' => 'Invalid filename.'], 400);
}

// Verify extension is allowed
$ext = strtolower(pathinfo($targetFilename, PATHINFO_EXTENSION));
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowedExt, true)) {
    json_response(['success' => false, 'error' => 'Invalid file extension. Allowed: ' . implode(', ', $allowedExt)], 400);
}

// Ensure images directory exists
$imagesDir = IMAGES_DIR;
if (!is_dir($imagesDir)) {
    if (!mkdir($imagesDir, 0755, true)) {
        json_response(['success' => false, 'error' => 'Could not create images directory.'], 500);
    }
}

// Move the uploaded file
$destination = $imagesDir . $targetFilename;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    json_response(['success' => false, 'error' => 'Failed to save file. Check directory permissions.'], 500);
}

// Success
json_response([
    'success'  => true,
    'message'  => 'Image uploaded successfully.',
    'filename' => $targetFilename,
    'path'     => 'images/' . $targetFilename,
    'size'     => $file['size'],
]);
