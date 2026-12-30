<?php
// XAMPP default settings
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'cafe_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    die('Database connection failed. Start MySQL in XAMPP and import database.sql.');
}

// Run a query safely (the ? marks are filled with $params)
function runQuery($conn, $sql, $params = []) {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// --- CSRF protection ---------------------------------------------------
// One random token per login session. Every form includes it; every POST
// request is checked against it before anything else happens.

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Drop this inside any <form method="POST"> ... </form>
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// Called once per POST request, before any controller runs
function verify_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || $token === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Security check failed: this form expired or came from somewhere else. Go back, reload the page and try again.');
    }
}
