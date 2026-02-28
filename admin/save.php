<?php
/**
 * Save Content Endpoint
 *
 * Accepts a JSON POST with:
 *   - section: the top-level key in content.json to update
 *   - data:    the new value for that section
 *
 * Validates CSRF token via X-CSRF-Token header or csrf_token in body.
 */
require_once __DIR__ . '/config.php';
require_login();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Method not allowed.'], 405);
}

// Parse JSON body
$rawBody = file_get_contents('php://input');
$body = json_decode($rawBody, true);

if (!$body || !is_array($body)) {
    json_response(['success' => false, 'error' => 'Invalid JSON body.'], 400);
}

// CSRF validation (check header first, then body)
$csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($body['csrf_token'] ?? '');
if (empty($csrfToken) || !validate_csrf($csrfToken)) {
    json_response(['success' => false, 'error' => 'Invalid or missing CSRF token.'], 403);
}

// Validate required fields
$section = $body['section'] ?? null;
$data    = $body['data'] ?? null;

if (!$section || !is_string($section)) {
    json_response(['success' => false, 'error' => 'Missing or invalid "section" field.'], 400);
}

if ($data === null) {
    json_response(['success' => false, 'error' => 'Missing "data" field.'], 400);
}

// Allowed sections (whitelist)
$allowedSections = ['hero', 'services', 'about', 'business', 'meta', 'value_props', 'differentiators', 'process', 'gallery', 'service_areas', 'cta_banner', 'footer'];

if (!in_array($section, $allowedSections, true)) {
    json_response(['success' => false, 'error' => 'Unknown section: ' . $section], 400);
}

// Read current content.json
$contentFile = DATA_DIR . 'content.json';

if (!file_exists($contentFile)) {
    json_response(['success' => false, 'error' => 'content.json not found.'], 500);
}

$content = json_decode(file_get_contents($contentFile), true);

if (!is_array($content)) {
    json_response(['success' => false, 'error' => 'Failed to parse content.json.'], 500);
}

// Update the section
$content[$section] = $data;

// Write back with file locking
$jsonOutput = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

if ($jsonOutput === false) {
    json_response(['success' => false, 'error' => 'Failed to encode JSON.'], 500);
}

$bytesWritten = file_put_contents($contentFile, $jsonOutput, LOCK_EX);

if ($bytesWritten === false) {
    json_response(['success' => false, 'error' => 'Failed to write content.json. Check file permissions.'], 500);
}

json_response(['success' => true, 'message' => 'Section "' . $section . '" saved successfully.']);
