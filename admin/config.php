<?php
// Admin Config - Phase 4.6
ob_start();
include '../config.php'; // Main DB
include '../functions.php'; // Helpers

mysqli_report(MYSQLI_REPORT_OFF); // No exceptions on missing tables

define('ADMIN_PATH', __DIR__);
?>

