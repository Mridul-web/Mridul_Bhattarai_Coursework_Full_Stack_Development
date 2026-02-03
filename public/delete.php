<?php
require_once "../includes/functions.php";
require_once "../includes/header.php";

requireLogin();

$movie_id = $_GET['id'] ?? '';

if ($movie_id === '') {
    header("Location: index.php");
    exit;
}

$error = "";

try {

    // Fetching movie for confirmation
    $stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt->execute([$movie_id]);
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$movie) {
        header("Location: index.php");
        exit;
    }

    // Handle delete confirmation
    // Handle delete confirmation
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        verify_csrf();

    // 1. Delete poster file if exists
    if (!empty($movie['poster_url'])) {
        $posterPath = __DIR__ . "/../assets/uploads/posters/" . $movie['poster_url'];

        if (file_exists($posterPath)) {
            unlink($posterPath); // delete the image file
        }
    }

    // 2. Delete movie from database
    $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$movie_id]);

    header("Location: index.php");
    exit;
}


} catch (PDOException $e) {

    // Log internally only
    error_log(
        "[Delete Movie Error] " . $e->getMessage(),
        3,
        __DIR__ . "/../logs/error.log"
    );

    $error = "Something went wrong. Please try again later.";
}
?>

<main class="main-content">

    <nav class="page-back">
        <a href="index.php">← Back to Movies</a>
    </nav>

    <section class="delete-movie">
        <h1>Delete Movie</h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= sanitize($error) ?></p>
        <?php else: ?>

            <p>
                Are you sure you want to delete
                <strong><?= sanitize($movie['title']) ?></strong>?
            </p>

            <br>

            <?php if (!empty($movie['poster_url'])): ?>
                <img src="../assets/uploads/posters/<?= sanitize($movie['poster_url']) ?>"
                     alt="<?= sanitize($movie['title']) ?>"
                     style="max-width:150px;">
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <button type="submit" style="background:red;color:white;">
                    Yes, Delete
                </button>
                <a href="index.php">Cancel</a>
            </form>

        <?php endif; ?>
    </section>

</main>

<?php require_once "../includes/footer.php"; ?>
