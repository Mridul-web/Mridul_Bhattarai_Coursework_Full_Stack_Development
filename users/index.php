<?php
require_once "../includes/header.php";
require_once "../includes/functions.php";


requireAdmin();

$stmt = $conn->query("
    SELECT id, name, username, email, contact_no, role
    FROM users
");
$users = $stmt->fetchAll();
?>

<section class="layout">

<aside class="sidebar">
    <?php require_once "../includes/sidebar.php"; ?>
</aside>

<main class="main-content">

<h1>Manage Users</h1>

<br>

<a href="add.php">➕ Add User</a>

<br>
<br>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= sanitize($u['name']) ?></td>
        <td><?= sanitize($u['username']) ?></td>
        <td><?= sanitize($u['email']) ?></td>
        <td><?= sanitize($u['contact_no']) ?></td>
        <td><?= sanitize($u['role']) ?></td>
        <td>
            <a href="edit.php?id=<?= $u['id'] ?>">Edit</a> |
            <form action="delete.php" method="POST" style="display:inline"
            onsubmit="return confirm('Delete user?');">

        <input type="hidden" name="id" value="<?= $u['id'] ?>">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <button type="submit" class="link-button">Delete</button>
</form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</main>
</section>

<?php require_once "../includes/footer.php"; ?>
