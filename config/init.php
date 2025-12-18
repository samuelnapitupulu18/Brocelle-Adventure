<?php
// Initialize session
session_start();

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Include database functions
require_once __DIR__ . '/database.php';

// Helper function untuk format rupiah
function formatRupiah($number) {
    return 'Rp. ' . number_format($number, 0, ',', '.');
}

// Helper function untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user']);
}

// Get current user
function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

// Logout user
function logout() {
    unset($_SESSION['user']);
    session_destroy();
}

?>

