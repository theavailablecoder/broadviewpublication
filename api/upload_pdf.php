<?php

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

// Ensure uploads folder exists
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    // Validate file
    if (!isset($_FILES['file'])) {
        echo json_encode(["error" => "No file uploaded"]);
        exit;
    }

    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(["error" => "Upload error"]);
        exit;
    }

    if ($file['type'] !== "application/pdf") {
        echo json_encode(["error" => "Only PDF files are allowed"]);
        exit;
    }

    if ($file['size'] > 10 * 1024 * 1024) { // 10MB
        echo json_encode(["error" => "File size exceeds 10MB"]);
        exit;
    }

    // Metadata
    $filename = $conn->real_escape_string($_POST['filename']);
    $description = $conn->real_escape_string($_POST['description']);
    $monthYear = $conn->real_escape_string($_POST['monthYear']);
    $isRecent = isset($_POST['isRecent']) && $_POST['isRecent'] === "true" ? 1 : 0;

    $dateStr = $monthYear; // Input format: YYYY-MM
    // Create a DateTime object
    $date = DateTime::createFromFormat('Y-m', $dateStr);
    // Format it to "F Y" (e.g., "August 2025")
    $monthYear = $date->format('F Y');

    if (!$filename || !$description || !$monthYear) {
        echo json_encode(["error" => "Missing required fields"]);
        exit;
    }

    // Unique file name
    $newFileName = uniqid("pdf_", true) . ".pdf";
    $targetPath = $uploadDir . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        echo json_encode(["error" => "Failed to save file"]);
        exit;
    }

    // File size in MB
    $fileSizeMB = round($file['size'] / 1024 / 1024, 2) . " MB";

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO news_pdfs 
        (filename, description, month_year, is_recent, size_mb, file_path) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssiss",
        $filename,
        $description,
        $monthYear,
        $isRecent,
        $fileSizeMB,
        $newFileName
    );

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "PDF uploaded successfully",
            "id" => $stmt->insert_id,
            "filePath" => "uploads/" . $newFileName
        ]);
    } else {
        echo json_encode(["error" => "Database insert failed"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}

$conn->close();
