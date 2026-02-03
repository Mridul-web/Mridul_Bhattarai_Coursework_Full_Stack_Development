<?php
require_once "../includes/header.php";
require_once "../includes/functions.php";
requireAdmin();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name       = trim($_POST['name']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $contact_no = trim($_POST['contact_no']);
    $role       = $_POST['role'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {

        $stmt = $conn->prepare("
            INSERT INTO users (name, username, email, contact_no, password_hash, role)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $name, $username, $email, $contact_no, $password, $role
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {

        // Log internally only

        error_log(
            "[Add User Error] " . $e->getMessage(),
            3,
            __DIR__ . "/../logs/error.log"
        );

        $error = "Something went wrong. Please try again later.";
    }
}
?>

<section class="layout">
<aside class="sidebar">
    <?php require_once "../includes/sidebar.php"; ?>
</aside>

<main class="main-content">

<h1>Add User</h1>

<br>

<?php if (!empty($error)): ?>
    <p class="error"><?= sanitize($error) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <label>Name
        <input type="text" name="name" required>
    </label>

    <label>Username
        <input type="text" name="username" required>
    </label>

    <label>Email
        <input type="email" name="email" required>
    </label>

    <label>Contact No
        <input type="text" name="contact_no">
    </label>

    <label>Password
        <input type="password" name="password" required>
    </label>

    <label>Role
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </label>

    <button type="submit">Create User</button>

</form>

</main>
</section>

<?php require_once "../includes/footer.php"; ?>
