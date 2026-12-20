<?php
session_start();

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$email = trim($_POST['email']);
$password = $_POST['password'];

$sql ="SELECT * FROM users WHERE email = ?";
$stmt = $conn ->prepare($sql);
$stmt ->execute([$email]);

$user =$stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password,$user['password'])){
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['firstname'] = $user['firstname'];
    $_SESSION['lastname'] = $user['lastname'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    echo "Login successful";
}else{
    echo "Invalid email or password.";
}
}