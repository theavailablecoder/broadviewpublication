<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Credentials: true");

// Respond to preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include("db_connect.php");

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method Not Allowed"]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents("php://input"), true);

// Prepare variables from JSON
$id = $conn->real_escape_string($_POST['id']);
$filename = $conn->real_escape_string($_POST['filename']);
$description = $conn->real_escape_string($_POST['description']);
$getMonthYear = $conn->real_escape_string($_POST['monthYear']);
$isRecent = isset($_POST['isRecent']) && $_POST['isRecent'] === true ? 1 : 0;

// Format date
$dateStr = $getMonthYear; // Input format: YYYY-MM
// Create a DateTime object
$date = DateTime::createFromFormat('Y-m', $dateStr);
// Format it to "F Y" (e.g., "August 2025")
$monthYear = $date->format('F Y');
echo $id . ' / ' . $filename . ' / ' . $description . ' / ' . $monthYear . ' / ' . $isRecent;

// Validate required fields
if (empty($id) || empty($filename) || empty($description) || empty($monthYear)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "All fields are required."]);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE news_pdfs SET filename = ?, description = ?, month_year = ?, is_recent = ? WHERE id = ?");
    $stmt->bind_param("sssii", $filename, $description, $monthYear, $isRecent, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "PDF updated successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Database update failed"]);
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Server error",
        "error" => $e->getMessage()
    ]);
}
