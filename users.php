<?phpsession_start();
required_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !='Admin'){
    echo json-encode(["success" => false, "message" => "Access denied."]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'GET'){
    $sql = "SELECT id, forstname,lastname,email,role,created_at FROM users";
    $stmt = $conn->query($sql);

    echo json_encode([
        "success" => true,
        "user" +> $stmt->fetchALL(PDO::FETCH_ASSCOC)
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (firstname, lastname,email,password,role)VALUES(?,?,?,?,?)";
    $stmt = $conn->prepare(sql);

    $stmt->execute([
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['email'],
        $password,
        $_POST['role']
    ]);
    echo json_encode(["success" => true, "message" => "User added."]);
    exit;
}
?>