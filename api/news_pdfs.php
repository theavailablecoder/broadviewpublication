<?php
header('Content-Type: application/json');

include 'db_connect.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Handle API requests
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'getNewsData':
            getNewsData($conn);
            break;
        case 'downloadPdf':
            if (isset($_GET['filename'])) {
                downloadPdf($conn, $_GET['filename']);
            } else {
                echo json_encode(["error" => "Filename not provided for download."]);
            }
            break;
        default:
            echo json_encode(["error" => "Invalid action."]);
            break;
    }
} else {
    echo json_encode(["error" => "No action specified."]);
}

$conn->close();

function getNewsData($conn)
{
    $response = [
        'recent' => [],
        'archive' => []
    ];

    // Fetch recent PDFs
    $sql_recent = "SELECT month_year AS month, filename, description, size_mb AS size, download_count, file_path FROM news_pdfs WHERE is_recent = TRUE ORDER BY created_at DESC LIMIT 3";
    $result_recent = $conn->query($sql_recent);

    if ($result_recent->num_rows > 0) {
        while ($row = $result_recent->fetch_assoc()) {
            $row['size'] = $row['size'] . " MB"; // Append " MB" for display
            $response['recent'][] = $row;
        }
    }

    // Fetch archive PDFs
    $sql_archive = "SELECT month_year AS month, filename, size_mb AS size, file_path FROM news_pdfs WHERE is_recent = FALSE ORDER BY created_at DESC";
    $result_archive = $conn->query($sql_archive);

    if ($result_archive->num_rows > 0) {
        while ($row = $result_archive->fetch_assoc()) {
            $row['size'] = $row['size'] . " MB"; // Append " MB" for display
            $response['archive'][] = $row;
        }
    }

    echo json_encode($response);
}

function downloadPdf($conn, $filename)
{
    $uploadDir = __DIR__ . "/uploads/";
    // Sanitize filename to prevent directory traversal
    $filename = basename($filename);
    $filepath = $uploadDir . $filename; // Assuming PDFs are stored in a 'pdfs' directory

    // Check if the file exists
    if (file_exists($filepath)) {
        // Update download count in the database
        $stmt = $conn->prepare("UPDATE news_pdfs SET download_count = download_count + 1 WHERE filename = ?");
        $stmt->bind_param("s", $filename);
        $stmt->execute();
        $stmt->close();

        // Serve the file for download
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        http_response_code(404);
        echo json_encode(["error" => "File not found: " . $filename . $filepath]);
    }
}
?>