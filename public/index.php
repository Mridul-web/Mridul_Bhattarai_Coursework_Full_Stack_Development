<?php
require_once "../includes/header.php";
require_once "../includes/functions.php";
requireLogin();

$movies = getMovies();
?>

<section class="layout">

    <aside class="sidebar">
        <?php require_once "../includes/sidebar.php"; ?>
    </aside>

    <main class="main-content">

        <section class="movie-list">
            <h1>All Movies</h1>

            <br>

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
                                    <a href="delete.php?id=<?= $movie['id'] ?>">Delete</a>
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
