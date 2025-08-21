<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include 'db_connect.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":
        // Fetch all PDFs
        $result = $conn->query("SELECT * FROM news_pdfs ORDER BY created_at ASC");
        $pdfs = [];
        while ($row = $result->fetch_assoc()) {
            $isRecent = false;
            if($row["is_recent"] == 1) {
                $isRecent = true;
            }
            $pdfs[] = [
                "id" => $row["id"],
                "filename" => $row["filename"],
                "description" => $row["description"],
                "monthYear" => $row["month_year"],
                "isRecent" => $isRecent,
                "downloadCount" => $row["download_count"],
                "uploadDate" => $row["created_at"],                
                "fileSize" => $row["size_mb"]
            ];
        }
        echo json_encode($pdfs);
        break;

    case "POST":
        // Add new PDF (or update if ID exists)
        $data = json_decode(file_get_contents("php://input"), true);

        if (isset($data["id"])) {
            // Update existing
            $stmt = $conn->prepare("UPDATE news_pdfs 
                SET filename=?, description=?, month_year=?, is_recent=?, upload_date=?, file_size=? 
                WHERE id=?");
            $stmt->bind_param(
                "sssissi",
                $data["filename"],
                $data["description"],
                $data["monthYear"],
                $data["isRecent"],
                $data["uploadDate"],
                $data["fileSize"],
                $data["id"]
            );
            $stmt->execute();
            echo json_encode(["success" => true, "message" => "PDF updated"]);
        } else {
            // Insert new
            $stmt = $conn->prepare("INSERT INTO news_pdfs 
                (filename, description, month_year, is_recent, upload_date, file_size) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "sssiss",
                $data["filename"],
                $data["description"],
                $data["monthYear"],
                $data["isRecent"],
                $data["uploadDate"],
                $data["fileSize"]
            );
            $stmt->execute();
            echo json_encode(["success" => true, "message" => "PDF added", "id" => $stmt->insert_id]);
        }
        break;

    case "DELETE":
        // Delete PDF
        if (!isset($_GET["id"])) {
            echo json_encode(["error" => "Missing ID"]);
            exit;
        }
        $id = intval($_GET["id"]);
        $conn->query("DELETE FROM news_pdfs WHERE id=$id");
        echo json_encode(["success" => true, "message" => "PDF deleted"]);
        break;

    default:
        echo json_encode(["error" => "Invalid request"]);
}
$conn->close();
?>