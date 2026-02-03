<?php
require_once "../includes/header.php";
require_once "../includes/functions.php";
requireLogin();


$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT m.title, m.description, m.poster_url, m.imdb_rating,
               g.name AS genre_name, c.name AS country_name
        FROM movies m
        JOIN genres g ON m.genre_id = g.id
        JOIN countries c ON m.country_id = c.id
        WHERE m.id = ?
    ");

    $stmt->execute([$id]);
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$movie) {
        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {

    error_log(
        "[Movie Detail Error] " . $e->getMessage(),
        3,
        __DIR__ . "/../logs/error.log"
    );

    http_response_code(500);
    echo "<h2>Something went wrong</h2>";
    echo "<p>Please try again later.</p>";
    exit;
}

?>
<style>

.movie-detail{
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 30px;
    background-color: #1f1f1f;
    padding: 25px;
    border-radius: 10px;
    max-width: 1100px;
    margin: 20px auto;
    border: 1px solid #2a2a2a;
}

.movie-poster img{
    width: 100%;
    height: auto;
    border-radius: 10px;
    display: block;
}

.movie-info h1{
    margin: 0 0 10px;
    font-size: 34px;
    color: white;
}

.meta{
    color: lightgray;
    margin-bottom: 8px;
    font-size: 15px;
}

.rating{
    margin-bottom: 15px;
    font-size: 16px;
    color: gold;
}

.description{
    margin-top: 10px;
    color: white;
    line-height: 1.6;
    font-size: 15px;
    max-width: 700px;
}

.back-link{
    display: inline-block;
    margin-top: 18px;
    color: lightgray;
    text-decoration: none;
}

.back-link:hover{
    color: white;
    text-decoration: underline;
}

/* Mobile responsive */

@media (max-width: 768px){
    .movie-detail{
        grid-template-columns: 1fr;
        text-align: left;
    }

    .movie-poster img{
        max-width: 260px;
        margin: 0 auto;
    }

    .movie-info h1{
        font-size: 28px;
        margin-top: 15px;
    }
}
</style>

<section class="layout">

<aside class="sidebar">
    <?php require_once "../includes/sidebar.php"; ?>
</aside>

<main class="main-content">

    <div class="movie-detail">

        <div class="movie-poster">
            <?php if (!empty($movie['poster_url'])): ?>
                <img src="../assets/uploads/posters/<?= sanitize($movie['poster_url']) ?>"
                     alt="<?= sanitize($movie['title']) ?>">
            <?php else: ?>
                <div style="height:420px; display:flex; align-items:center; justify-content:center; background-color:#2a2a2a; border-radius:10px; color:gray;">
                    No Image
                </div>
            <?php endif; ?>
        </div>

        <div class="movie-info">
            <h1><?= sanitize($movie['title']) ?></h1>

            <div class="meta">
                <?= sanitize($movie['genre_name']) ?> | <?= sanitize($movie['country_name']) ?>
            </div>

            <?php if (!empty($movie['imdb_rating'])): ?>
                <div class="rating">IMDb ⭐ <?= sanitize($movie['imdb_rating']) ?></div>
            <?php endif; ?>

            <div class="description">
                <?= nl2br(sanitize($movie['description'])) ?>
            </div>

            <a href="index.php" class="back-link">← Back to movies</a>
        </div>

    </div>

</main>

</section>

<?php require_once "../includes/footer.php"; ?>
