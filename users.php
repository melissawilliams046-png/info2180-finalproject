<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'Admin') {

    echo json_encode([
        "success" => false,
        "message" => "Access denied."
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    $sql = "SELECT id, firstname, lastname, email,
            role, created_at FROM users";

    $stmt = $conn->query($sql);

    echo json_encode([
        "success" => true,
        "users" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (
        empty($firstname) ||
        empty($lastname) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !in_array($role, ['Admin', 'Member'])
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Please enter valid user information."
        ]);
        exit;
    }

    $hashedPassword = password_hash(
        $password, PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO users
            (firstname, lastname, email, password, role)
            VALUES (?, ?, ?, ?, ?)";

    try {

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $firstname,
            $lastname,
            $email,
            $hashedPassword,
            $role
        ]);

        echo json_encode([
            "success" => true,
            "message" => "User added successfully."
        ]);

    } catch (PDOException $e) {

        echo json_encode([
            "success" => false,
            "message" => "Unable to add user. Email may already exist."
        ]);
    }

    exit;
}
?>