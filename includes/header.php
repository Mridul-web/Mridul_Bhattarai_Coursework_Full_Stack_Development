<?php
// includes/header.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Movie Database</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<header class="top-header">

    <section class="logo">
        <h2> 🍿  Movies DB</h2>
    </section>

    <section class="search-box">

    <form action="../public/search.php" method="GET" autocomplete="off">

        <input type="text" id="search-input" name="q"
               placeholder="Search movies..."
               autocomplete="off">
        <button type="submit">Search</button>
    
    </form>

    <ul id="autocomplete-list" class="autocomplete-list"></ul>

    </section>


    <section class="user-area">

    <?php if (isset($_SESSION['username'])): ?>
    <span>
        Welcome <?= $_SESSION['role'] === 'admin' ? 'Admin, ' : '' ?>
        <?= sanitize($_SESSION['username']) ?>
    </span>
    |
    <a href="../public/logout.php">Logout</a>

    <?php endif; ?>

</section>

<script src="../assets/js/main.js"></script>


</header>
