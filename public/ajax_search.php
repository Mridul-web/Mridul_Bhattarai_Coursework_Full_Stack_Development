<?php
require_once "../includes/functions.php";

$q = trim($_GET['q'] ?? '');

if ($q === '' || strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

try {

    $stmt = $conn->prepare(
        "SELECT title 
         FROM movies 
         WHERE title LIKE ?
         ORDER BY title
         LIMIT 10"
    );

    $stmt->execute(['%' . $q . '%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($results);

} catch (PDOException $e) {

    // Logging internally for not exposing details
    
    error_log(
        "[Search Autocomplete Error] " . $e->getMessage(),
        3,
        __DIR__ . "/../logs/error.log"
    );

    // Fail silently for frontend

    echo json_encode([]);
}
