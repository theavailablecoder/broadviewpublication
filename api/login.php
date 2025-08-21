<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("db_connect.php");
error_reporting(0); // Turn off warnings for API

$response = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method Not Allowed"]);
    exit;
}

// Required parameters
$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data['email']);
$password = trim($data['password']);
if (empty($email) || empty($password)) {
    $email = $_POST['email'];
    $password = $_POST['password'];
}

if (empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "email or password missing"]);
    exit;
}

$hashedPassword = md5($password);

$sql = "SELECT * FROM admin_users WHERE email = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $hashedPassword);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $response = [
        "success" => true,
        "user" => [
            "id" => $user['id'],
            "email" => $user['email'],
            "name" => $user['name']
        ],
        "redirect" => $hasForm ? "Welcome" : "Fill"
    ];
} else {
    $response = [
        "success" => false,
        "message" => "Invalid email or password"
    ];
}
//echo "SELECT * FROM login WHERE loginname = $email AND pwd = $hashedPassword";
echo json_encode($response);
