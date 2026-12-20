<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM</title>
    <link rel="stylesheet" href="styles.css">
    <script src="app.js" defer></script>
</head>
<body>

    <header>
        🐬 Dolphin CRM
    </header>

    <div class="layout">

        <aside class="sidebar">
            <nav>
                <a href="#" data-page="dashboard">⌂ Home</a>
                <a href="#" data-page="new-contact">⊕ New Contact</a>

                <?php if ($_SESSION['role'] === 'Admin'): ?>
                    <a href="#" data-page="users">♙ Users</a>
                <?php endif; ?>

                <hr>

                <a href="logout.php">↪ Logout</a>
            </nav>
        </aside>

        <main id="main-content">
            <h1>Dashboard</h1>
        </main>

    </div>

</body>
</html>