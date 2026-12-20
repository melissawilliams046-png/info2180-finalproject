<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please login."
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    $sql = "SELECT * FROM contacts";
    $stmt = $conn->query($sql);

    echo json_encode([
        "success" => true,
        "contacts" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (
        empty(trim($_POST['firstname'] ?? '')) ||
        empty(trim($_POST['lastname'] ?? '')) ||
        !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ||
        !in_array($_POST['type'] ?? '', ['Sales Lead', 'Support']) ||
        empty($_POST['assigned_to'])
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Please enter valid contact information."
        ]);
        exit;
    }

    $sql = "INSERT INTO contacts
        (title, firstname, lastname, email, telephone,
        company, type, assigned_to, created_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    try {

        $stmt->execute([
            $_POST['title'] ?? '',
            trim($_POST['firstname']),
            trim($_POST['lastname']),
            trim($_POST['email']),
            $_POST['telephone'] ?? '',
            $_POST['company'] ?? '',
            $_POST['type'],
            $_POST['assigned_to'],
            $_SESSION['user_id']
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Contact added successfully."
        ]);

    } catch (PDOException $e) {

        echo json_encode([
            "success" => false,
            "message" => "Unable to add contact."
        ]);

    }

    exit;
}
?>