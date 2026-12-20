<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])){
    echo json_encode(["success" => false, "message" => "Please log in."]);
    exit;

}
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $sql = "UPDATE contacts
    set assigned_to= ?, updated_at = NOW()
    WHERE id = ?";

    $sql = "UPDATE contacts
    SET type = CASE
        WHEN type = 'Sales Lead' THEN 'Support'
        ELSE type
    END,
    updated_at = NOW()
    WHERE id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->execute([ $_POST['type'],
    $_POST['assigned_to'],
    $_POST['id']]);

    echo json_encode(["success" => true, "message" => "Contact updated."]);
    exit;
}
$id = $_GET['id'];

$sql = "SELECT * FROM contacts WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([ "success" => true,
"contact" => $contact
]);
?>