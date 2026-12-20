<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Please log in");
}

require_once '../db.php';

$stmt = $conn->query(
    "SELECT id, firstname, lastname FROM users
     ORDER BY firstname"
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-heading">
    <h1>New Contact</h1>
</div>

<div class="panel">
    <form id="new-contact-form">

        <div class="form-grid">

            <div class="form-group">
                <label>Title</label>
                <select name="title" required>
                    <option value="Mr">Mr</option>
                    <option value="Mrs">Mrs</option>
                    <option value="Ms">Ms</option>
                    <option value="Dr">Dr</option>
                    <option value="Prof">Prof</option>
                </select>
            </div>

            <div></div>

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstname"
                       placeholder="Jane" required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastname"
                       placeholder="Doe" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       placeholder="something@example.com" required>
            </div>

            <div class="form-group">
                <label>Telephone</label>
                <input type="tel" name="telephone" required>
            </div>

            <div class="form-group">
                <label>Company</label>
                <input type="text" name="company" required>
            </div>

            <div class="form-group">
                <label>Type</label>
                <select name="type" required>
                    <option value="Sales Lead">Sales Lead</option>
                    <option value="Support">Support</option>
                </select>
            </div>

            <div class="form-group">
                <label>Assigned To</label>
                <select name="assigned_to" required>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= (int)$user['id'] ?>">
                            <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <div class="form-footer">
            <p class="form-message"></p>
            <button type="submit">Save</button>
        </div>

    </form>
</div>