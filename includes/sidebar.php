<?php
// includes/sidebar.php
$genres = getGenres();
$countries = getCountries();
define('BASE_URL', '/../public/');

?>

<aside class="sidebar">
    <nav class="main-nav">

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <section class="nav-section">
                <h3>Admin</h3>
                <ul>
                    <li>
                        <a href="../users/index.php">Manage Users</a>
                    </li>
                </ul>
            </section>
        <?php endif; ?>

        <section class="nav-section">
            <h3>Home</h3>
            <ul>
                <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
            </ul>
        </section>

        <section class="nav-section">
            <h3>Movies</h3>
            <ul>
                <li><a href="<?= BASE_URL ?>add.php">Add Movie 🎬</a></li>
                <li><a href="<?= BASE_URL ?>search.php">Search Movie 🔍</a></li>
            </ul>
        </section>

        <section class="nav-section">
            <h3>Genres</h3>
            <ul>
                <?php foreach ($genres as $genre): ?>
                    <li>
                        <a href="<?= BASE_URL ?>search.php?genre=<?= sanitize($genre['id']) ?>">
                            <?= sanitize($genre['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="nav-section">
            <h3>Countries</h3>
            <ul>
                <?php foreach ($countries as $country): ?>
                    <li>
                        <a href="<?= BASE_URL ?>search.php?country=<?= sanitize($country['id']) ?>">
                            <?= sanitize($country['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

    </nav>
</aside>