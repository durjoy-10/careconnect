<?php
// auth/logout.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: Regenerate session ID to prevent session fixation attacks
session_regenerate_id(true);

// Completely destroy all session data
$_SESSION = array(); // Clear all session variables

// If you want to delete the session cookie as well
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Optional: Add a success message (using session flash before destroy if needed)
// But since session is destroyed, we use a query parameter instead
$logout_success = true;

// Redirect to homepage (or login page)
header("Location: ../index.php?logout=success");
exit();
?>