<?php
session_start();

// Redirect to login if the user is not authenticated
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Include database connection
require_once __DIR__ . '/../../config/db.php';
?>
