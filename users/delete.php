<?php
require_once "../includes/functions.php";

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

verify_csrf();

$id = (int)($_POST['id'] ?? 0);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Prevent admin deleting themselves

if ($id === (int)$_SESSION['user_id']) {
    header("Location: index.php");
    exit;
}

try {

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    // Internal logging only
    
    error_log(
        "[Delete User Error] " . $e->getMessage(),
        3,
        __DIR__ . "/../logs/error.log"
    );

    header("Location: index.php");
    exit;
}
