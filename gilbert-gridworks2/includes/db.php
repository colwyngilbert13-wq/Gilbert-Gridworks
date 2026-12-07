<?php
// This file connects PHP to the MySQL database. Every page loads it first.
session_start();   // lets the site remember who is logged in

// XAMPP's default settings. Change these if your database is different.
$host = 'localhost';
$dbname = 'gilbert_gridworks';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    die('Could not connect to the database. Check includes/db.php.');
}

// e() makes text safe to show on a page, so nobody can sneak in code (XSS attack).
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Sends visitors who are not logged in to the login page.
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Only lets the admin through.
function require_admin() {
    require_login();
    if ($_SESSION['is_admin'] != 1) {
        die('Admins only.');
    }
}

// Each category has a colour pair. The admin forms save the pair with the project.
$colours = [
    'Logos'        => ['#FF4F9A', '#7A2CFF'],
    'Branding'     => ['#4DE3FF', '#1F4FFF'],
    'Social Media' => ['#FFB84D', '#FF4F9A'],
];
