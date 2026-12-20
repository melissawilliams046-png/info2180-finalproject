<?php 
session_start();
require_once 'db.php';

if(!isset($$_SESSION['user_id'])){
echo json_encode(["success" => false, "message" => "please login."]);
exit;

}
if ($_SERVER['REQUEST_METHOD'] == 'GET'){

$SQL = "SELECT * FROM contacts";
$stmt = $conn->query(sql);
echo json_encode([
    "success" =>true, "contacts" => $tmt->fetchAll(PDO::FETCH_ASSOC)
]);
}
IF($_SERVER['REQUEST_METHOD'] == 'POST'){
    $sql ="INSERT INTO COMTACTS'(title,firstname,lastname,email,company, telephone,type,assigned_to,created_by) VALUES(?,?,?,?,?,?,?,?,?,)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
    $_POST['title'],
    $_POST['firstname'],
    $_POST['lastname'],
    $_POST['email'],
    $_POST['telephon'],
    $_POST['company'],
    $_POST['type'],

    $_POST['assigned_to'],
    $_POST['user_id'],
    ]);

    echo json_encode(["success" => true, "message" => "contacy added"]);    }
exit;
?>