<?php
require_once "../includes/header.php";
require_once "../includes/functions.php";

// Login protection

requireLogin();

$genres = getGenres();
$countries = getCountries();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    //Read inputs
    $title        = trim($_POST['title'] ?? '');
    $release_year = trim($_POST['release_year'] ?? '');
    $rating       = trim($_POST['imdb_rating'] ?? '');
    $genre_id     = $_POST['genre_id'] ?? '';
    $country_id   = $_POST['country_id'] ?? '';
    $new_genre    = trim($_POST['new_genre'] ?? '');
    $new_country  = trim($_POST['new_country'] ?? '');
    $description  = trim($_POST['description'] ?? '');


// Basic validation

    if ($title === '') {
        $error = "Movie title is required.";
    }

 // Handling of new added

    if ($error === "" && $genre_id === 'other' && $new_genre !== '') {

        $stmt = $conn->prepare("SELECT id FROM genres WHERE name = ?");
        $stmt->execute([$new_genre]);
        $existing = $stmt->fetch();

        if ($existing) {
            $genre_id = $existing['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO genres (name) VALUES (?)");
            $stmt->execute([$new_genre]);
            $genre_id = $conn->lastInsertId();
        }
    }

    // Handle new country

    if ($error === "" && $country_id === 'other' && $new_country !== '') {

        $stmt = $conn->prepare("SELECT id FROM countries WHERE name = ?");
        $stmt->execute([$new_country]);
        $existing = $stmt->fetch();

        if ($existing) {
            $country_id = $existing['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO countries (name) VALUES (?)");
            $stmt->execute([$new_country]);
            $country_id = $conn->lastInsertId();
        }
    }

    //Poster upload only optional

    $posterName = "";

    if ($error === "" && !empty($_FILES['poster']['name'])) {

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024;

        if (!in_array($_FILES['poster']['type'], $allowedTypes)) {
            $error = "Only JPG, PNG or WEBP images are allowed.";
        } elseif ($_FILES['poster']['size'] > $maxSize) {
            $error = "Poster image must be less than 2MB.";
        } else {
            $uploadDir = "../assets/uploads/posters/";
            $posterName = uniqid() . "_" . basename($_FILES['poster']['name']);
            move_uploaded_file(
                $_FILES['poster']['tmp_name'],
                $uploadDir . $posterName
            );
        }
    }

    //Insert movie

    if ($error === "") {

        $stmt = $conn->prepare(
            "INSERT INTO movies 
            (title, release_year, imdb_rating, genre_id, country_id, poster_url, description)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $title,
            $release_year ?: null,
            $rating ?: null,
            $genre_id,
            $country_id,
            $posterName,
            $description
        ]);

        // $success = "Movie added successfully!";

    }

        header("Location: index.php");
        exit;

}
?>

<main class="main-content">

    <nav class="page-back">
        <a href="index.php">← Back to Movies</a>
    </nav>

    <section class="add-movie">
        <h1>Add Movie</h1>
        <br>

        <?php if ($error): ?>
            <p class="error"><?= sanitize($error) ?></p>
        <?php endif; ?>

        <br>

        <form method="POST" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">


            <label>
                Title *
                <input type="text" name="title" required>
            </label>

            <label>
                Release Year
                <input type="number" name="release_year">
            </label>

            <label>
                IMDb Rating
                <input type="number" step="0.1" name="imdb_rating">
            </label>

            <!-- Genre -->
            <label>
                Genre *
                <select name="genre_id" id="genre-select" required>
                    <option value="">Select Genre</option>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= $genre['id'] ?>">
                            <?= sanitize($genre['name']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="other">Other</option>
                </select>
            </label>

            <label id="new-genre-field" style="display:none;">
                New Genre
                <input type="text" name="new_genre">
            </label>
            
            <label>
                Country *
                <select name="country_id" id="country-select" required>
                    <option value="">Select Country</option>
                    <?php foreach ($countries as $country): ?>
                        <option value="<?= $country['id'] ?>">
                            <?= sanitize($country['name']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="other">Other</option>
                </select>
            </label>

            <label id="new-country-field" style="display:none;">
                New Country
                <input type="text" name="new_country">
            </label>

            <label>
                Poster (optional)
                <input type="file" name="poster" accept="image/*">
            </label>

            <label>
                Description
                <textarea name="description"></textarea>
            </label>

            <button type="submit">Add Movie</button>
        </form>
    </section>

</main>

<script>
document.getElementById('genre-select').addEventListener('change', function () {
    document.getElementById('new-genre-field').style.display =
        (this.value === 'other') ? 'block' : 'none';
});

document.getElementById('country-select').addEventListener('change', function () {
    document.getElementById('new-country-field').style.display =
        (this.value === 'other') ? 'block' : 'none';
});
</script>

<?php require_once "../includes/footer.php"; ?>
