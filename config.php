<?php
// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''); // XAMPP default
define('DB_NAME', getenv('DB_NAME') ?: 'appointment_booking');

// Create connection
$db_connection_error = null;
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    $db_connection_error = mysqli_connect_error();
} else {
    // Set charset to UTF-8
    mysqli_set_charset($conn, "utf8");
}

// Start session
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Enforce DB requirement on pages that need it (e.g., login/register).
function requireDbConnection() {
    global $conn, $db_connection_error;
    if ($conn) {
        return;
    }

    http_response_code(500);
    $safeError = htmlspecialchars((string) $db_connection_error, ENT_QUOTES, 'UTF-8');
    die(
        "Database connection failed. Update DB settings in config.php " .
        "(or set DB_HOST/DB_USER/DB_PASS/DB_NAME env vars). " .
        "MySQL error: " . $safeError
    );
}
?>
