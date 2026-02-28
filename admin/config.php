<?php
/**
 * Admin Panel Configuration
 * A Very Handy Man to Know LLC
 *
 * Change the credentials below to secure your admin panel.
 */

session_start();

// --- Authentication Credentials ---
// Change these to your own username and password
define('ADMIN_USER', 'admin');
define('ADMIN_PASSWORD', 'handyman2026');

// --- Paths ---
define('DATA_DIR', __DIR__ . '/../data/');
define('IMAGES_DIR', __DIR__ . '/../images/');

// --- Session Helpers ---

/**
 * Check if the current user is logged in.
 */
function is_logged_in(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Redirect to the login page if the user is not authenticated.
 */
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// --- JSON Response Helper ---

/**
 * Send a JSON response with the given HTTP status code.
 */
function json_response(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// --- CSRF Protection ---

/**
 * Generate a CSRF token and store it in the session.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Return an HTML hidden input containing the CSRF token.
 */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

/**
 * Validate a CSRF token from a request.
 * Checks both POST form data and the X-CSRF-Token header.
 */
function validate_csrf(string $token = null): bool {
    if ($token === null) {
        // Check POST body first, then header
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    }
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Require a valid CSRF token or return a 403 JSON error.
 */
function require_csrf(): void {
    if (!validate_csrf()) {
        json_response(['success' => false, 'error' => 'Invalid or missing CSRF token.'], 403);
    }
}
