<?php

require_once "../includes/header.php";
require_once "../includes/functions.php";
requireLogin();

$keyword    = isset($_GET['q']) ? trim($_GET['q']) : '';
$genre_id   = isset($_GET['genre']) ? $_GET['genre'] : '';
$country_id = isset($_GET['country']) ? $_GET['country'] : '';

$error = "";
$movies = [];

try {

    $sql = "
        SELECT m.*, 
               g.name AS genre_name, 
               c.name AS country_name
        FROM movies m
        JOIN genres g ON m.genre_id = g.id
        JOIN countries c ON m.country_id = c.id
        WHERE 1=1
    ";

    $params = [];

    // Keyword search
    
    if ($keyword !== '') {
        $sql .= " AND m.title LIKE ?";
        $params[] = '%' . $keyword . '%';
    }

    // Genre filter

    if ($genre_id !== '') {
        $sql .= " AND m.genre_id = ?";
        $params[] = $genre_id;
    }

    // Country filter

    if ($country_id !== '') {
        $sql .= " AND m.country_id = ?";
        $params[] = $country_id;
    }

    $sql .= " ORDER BY m.created_at DESC";

    // Execute query

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    // Internal logging only

    error_log(
        "[Search Page Error] " . $e->getMessage(),
        3,
        __DIR__ . "/../logs/error.log"
    );

    $error = "Something went wrong. Please try again later.";
}

?>

<section class="layout">

    <aside class="sidebar">
        <?php require_once "../includes/sidebar.php"; ?>
    </aside>

    <main class="main-content">

        <section class="search-filters">
            <form method="GET" action="search.php">

                <input type="text" name="q" placeholder="Search title with filters..."
                       value="<?= sanitize($keyword) ?>">

                <select name="genre">
                    <option value="">All Genres</option>
                    <?php foreach (getGenres() as $g): ?>
                        <option value="<?= $g['id'] ?>"
                            <?= ($genre_id == $g['id']) ? 'selected' : '' ?>>
                            <?= sanitize($g['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="country">
                    <option value="">All Countries</option>
                    <?php foreach (getCountries() as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= ($country_id == $c['id']) ? 'selected' : '' ?>>
                            <?= sanitize($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Filter Search</button>

            </form>
        </section>

        <section class="movie-list">
            <h1>Search Results</h1>

            <?php if (empty($movies)): ?>
                <p>No movies found.</p>
            <?php else: ?>
                <section class="movie-grid">
                    <?php foreach ($movies as $movie): ?>
                
                <article class="movie-card">

                <a href="description.php?id=<?= $movie['id'] ?>" class="movie-link">

                    <?php if (!empty($movie['poster_url'])): ?>
                        <img 
                            src="../assets/uploads/posters/<?= sanitize($movie['poster_url']) ?>" 
                            alt="<?= sanitize($movie['title']) ?>">
                    <?php else: ?>
                        <div class="no-poster">No Image</div>
                    <?php endif; ?>

                    <h3><?= sanitize($movie['title']) ?></h3>

                    <p>
                        <?= sanitize($movie['genre_name']) ?> |
                        <?= sanitize($movie['country_name']) ?>
                    </p>

                    <?php if (!empty($movie['imdb_rating'])): ?>
                        <p>⭐ <?= sanitize($movie['imdb_rating']) ?></p>
                    <?php endif; ?>

                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="movie-actions">
                        <a href="edit.php?id=<?= $movie['id'] ?>">Edit</a> |
                        <a href="delete.php?id=<?= $movie['id'] ?>"
                           onclick="return confirm('Are you sure you want to delete this movie?');">
                           Delete
                        </a>
                    </div>
                <?php endif; ?>

             </article>

                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </section>

    </main>

</section>

<?php require_once "../includes/footer.php"; ?>
