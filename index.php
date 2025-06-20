<?php
// filepath: c:\xampp\htdocs\ProjectCat\index.php

// Start output buffering
ob_start();
// Start the session
session_start();

// Set timezone
date_default_timezone_set('Asia/Singapore'); // Adjust to your timezone

// Include required files
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
    case 'logout':
        logout();
        break;
    case 'randomize':
        include 'pages/randomize.php';
        break;
    case 'collection':
        include 'pages/collection.php';
        break;
    case 'diary':
        include 'pages/diary.php';
        break;
    case 'profile':
        include 'pages/profile.php';
        break;
    case 'login':
        include 'pages/login.php';
        break;
    case 'register':
        include 'pages/register.php';
        break;
    case 'dashboard':
    default:
        include 'pages/dashboard.php';
        break;
}

require_once 'includes/footer.php';
?>