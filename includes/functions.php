<?php

require_once __DIR__ . '/../config/db.php';

// Sanitize output against XSS

function sanitize($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Get all genres

function getGenres()
{
    global $conn;

    try {
        $stmt = $conn->prepare("SELECT * FROM genres ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {

        error_log(
            "[getGenres Error] " . $e->getMessage(),
            3,
            __DIR__ . "/../logs/error.log"
        );

        return [];
    }
}

// Get all countries

function getCountries()
{
    global $conn;

    try {
        $stmt = $conn->prepare("SELECT * FROM countries ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {

        error_log(
            "[getCountries Error] " . $e->getMessage(),
            3,
            __DIR__ . "/../logs/error.log"
        );

        return [];
    }
}

// Get all movies with genre and country

function getMovies()
{
    global $conn;

    try {
        $sql = "SELECT m.*, 
                   g.name AS genre_name, 
                   c.name AS country_name
                FROM movies m
                JOIN genres g ON m.genre_id = g.id
                JOIN countries c ON m.country_id = c.id
                ORDER BY m.created_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {

        error_log(
            "[getMovies Error] " . $e->getMessage(),
            3,
            __DIR__ . "/../logs/error.log"
        );

        return [];
    }
}

// Ask for login to view other pages

function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../public/login.php");
        exit;
    }
}

// Check for Admin role to access

function requireAdmin()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (
        !isset($_SESSION['user_id']) ||
        !isset($_SESSION['role']) ||
        $_SESSION['role'] !== 'admin'
    ) {
        header("Location: ../public/index.php");
        exit;
    }
}

// Check if user is already logged in

function Ifloggedin()
{
    if (isset($_SESSION['user_id'])) {
        header("Location: ../public/index.php");
        exit;
    }
}

// Generate CSRF token

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

//Verify CSRF token

function verify_csrf()
{
    if (
        !isset($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid CSRF token");
    }
}
