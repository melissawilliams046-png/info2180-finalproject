<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])){
    echo json_encode(["success" => false, "message" => "Please log in."]);
    exit;

}


if ($_SERVER['REQUEST_METHOD'] == 'POST'){

$sql = "INSERT INTO notes (contact_id, comment, created_by) VALUES (?,?,?,?,?)";
$stmt=$conn->prepare($sql);
$stmt->execute([$_POST['contact_id'], $_POST['comment'],$_SESSION['user_id']
]);
$sql = "UPDATE contacts SET update_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$_POST['contact_id']]);

echo json_encode(["success" => true, "message" => "note added."]);
exit;
}
$id = $_GET['contact_id'] ?? 0;
$sql = "SELEC* FROM notes WHERE contact_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

echo json_encode([
    "success" => true,
    "notes" => $stmt->fetchAll(PDO::FETCH_ASSOC)
]);
?>