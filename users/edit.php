<?php
require_once "../includes/header.php";
require_once "../includes/functions.php";

requireAdmin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$error = "";

try {

    // Fetch user

    $stmt = $conn->prepare("
        SELECT name, username, email, contact_no, role
        FROM users WHERE id = ?
    ");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        header("Location: index.php");
        exit;
    }

    // Update user

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        verify_csrf();

        $name       = trim($_POST['name']);
        $email      = trim($_POST['email']);
        $contact_no = trim($_POST['contact_no']);
        $username   = trim($_POST['username']);
        $role       = $_POST['role'];

        if (!empty($_POST['password'])) {
            // Password provided → update it

            $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                UPDATE users
                SET name = ?, email = ?, contact_no = ?, role = ?, username = ?, password_hash = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name, $email, $contact_no, $role, $username, $password_hash, $id
            ]);

        } else {
            // No password → keep old one

            $stmt = $conn->prepare("
                UPDATE users
                SET name = ?, email = ?, contact_no = ?, role = ?, username = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name, $email, $contact_no, $role, $username, $id
            ]);
        }

        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {

    // Log internally only
    error_log(
        "[Edit User Error] " . $e->getMessage(),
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

<h1>Edit User</h1>

<?php if (!empty($error)): ?>
    <p class="error"><?= sanitize($error) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <label>Name
        <input type="text" name="name"
               value="<?= sanitize($user['name']) ?>" required>
    </label>

    <label>Username
        <input type="text" name="username"
               value="<?= sanitize($user['username']) ?>" required>
    </label>

    <label>Email
        <input type="email" name="email"
               value="<?= sanitize($user['email']) ?>" required>
    </label>

    <label>Contact No
        <input type="text" name="contact_no"
               value="<?= sanitize($user['contact_no']) ?>">
    </label>

    <label>New Password
        <input type="password" name="password"
               placeholder="Leave blank to keep current password">
    </label>

    <label>Role
        <select name="role">
            <option value="user"
                <?= $user['role'] === 'user' ? 'selected' : '' ?>>
                User
            </option>
            <option value="admin"
                <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                Admin
            </option>
        </select>
    </label>

    <button type="submit">Update User</button>

</form>

</main>
</section>

<?php require_once "../includes/footer.php"; ?>
