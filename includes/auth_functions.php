<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isCaregiver() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'caregiver';
}

function isClient() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'client';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function requireClient() {
    requireLogin();
    if (!isClient()) {
        header('Location: ../index.php');
        exit;
    }
}

function requireCaregiver() {
    requireLogin();
    if (!isCaregiver()) {
        header('Location: ../index.php');
        exit;
    }
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function passwordHash($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>