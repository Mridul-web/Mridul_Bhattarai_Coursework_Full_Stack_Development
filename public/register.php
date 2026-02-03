<?php
// require_once "../includes/header.php";
require_once "../includes/functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name       = trim($_POST['name']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $contact_no = trim($_POST['contact_no']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {

        $stmt = $conn->prepare("
            INSERT INTO users (name, username, email, contact_no, password_hash)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $username, $email, $contact_no, $password]);

        header("Location: login.php");
        exit;

    } catch (PDOException $e) {

        // Duplicate entry for username/email already exists

        if ($e->errorInfo[1] == 1062) {

            if (str_contains($e->getMessage(), 'username')) {
                $error = "Username already exists.";
            } elseif (str_contains($e->getMessage(), 'email')) {
                $error = "Email already exists.";
            } else {
                $error = "User already exists.";
            }

        } else {

            // Other database errors
            
            error_log(
                "[Register Error] " . $e->getMessage(),
                3,
                __DIR__ . "/../logs/error.log"
            );
            $error = "Something went wrong. Please try again later.";
        }
    }
} 
?>

<section class="layout">
<main class="main-content">


    <link rel="stylesheet" href="../assets/css/style.css">


    <section class="login-form">
        <h1>Register</h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= sanitize($error) ?></p>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <label>
                Name
                <input type="text" name="name" required>
            </label>

            <label>
                Username
                <input type="text" name="username" required>
            </label>

            <label>
                Email
                <input type="email" name="email" required>
            </label>

            <label>
                Contact No
                <input type="text" name="contact_no">
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <div class="auth-actions">
                <button type="submit">Register</button>
            </div>

            <p class="register-text">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </form>
    </section>

</main>
</section>


<?php require_once "../includes/footer.php"; ?>
