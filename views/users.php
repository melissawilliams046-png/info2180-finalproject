<?php
session_start();

if (($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    exit("Access denied");
}

require_once '../db.php';

$stmt = $conn->query(
    "SELECT firstname, lastname, email, role, created_at
     FROM users ORDER BY created_at DESC"
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-heading">
    <h1>Users</h1>
    <button data-page="new-user">+ Add User</button>
</div>

<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
                    </td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>