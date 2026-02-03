<?php
// require_once "../includes/header.php";
require_once "../includes/functions.php";

Ifloggedin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "All fields are required.";
    } else {

        try {

            $stmt = $conn->prepare("
                SELECT id, username, password_hash, role 
                FROM users 
                WHERE username = ?
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['role']     = $user['role'];

                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }

        } catch (PDOException $e) {

            // Log internally only
            
            error_log(
                "[Login Error] " . $e->getMessage(),
                3,
                __DIR__ . "/../logs/error.log"
            );

            $error = "Something went wrong. Please try again later.";
        }
    }
}
?>

<main class="main-content">

        <link rel="stylesheet" href="../assets/css/style.css">

        <h1 style="text-align: center;">Movie Database 🍿</h1>


    <section class="login-form">
        <h1>Login</h1>

        <br>

        <?php if ($error): ?>
            <p class="error"><?= sanitize($error) ?></p>
        <?php endif; ?>

        <br>

        <form method="POST">

    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <label>
        Username
        <input type="text" name="username" required>
    </label>

    <label>
        Password
        <input type="password" name="password" required>
    </label>

    <div class="auth-actions">
    <button type="submit">Login</button>
</div>

<p class="register-text">
    Don’t have an account?
    <a href="register.php">Register now</a>
</p>
    
        </form>

    </section>

</main>

<?php require_once "../includes/footer.php"; ?>
