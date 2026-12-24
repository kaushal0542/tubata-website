<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers to return JSON
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Include database config
include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);
if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Database connection failed: " . mysqli_connect_error()]));
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        // Validate ReportName
        if (!isset($input['ReportName'])) {
            echo json_encode(["status" => "error", "message" => "Missing ReportName"]);
            exit;
        }

        $ReportName = $conn->real_escape_string($input['ReportName']);

        // Prepare date filters (optional)
        $FromDate = isset($input['FromDate']) ? $conn->real_escape_string($input['FromDate']) : '';
        $Todate   = isset($input['Todate']) ? $conn->real_escape_string($input['Todate']) : '';

        // Build base query depending on ReportName
        if ($ReportName == "Sale Punch") {
            $query = "SELECT * FROM sale_punch WHERE 1=1";
            if ($FromDate && $Todate) {
                $query .= " AND Entrydate BETWEEN '$FromDate' AND '$Todate'";
            }
        } else {
            $query = "SELECT * FROM sale_punch WHERE 1=1";
        }

        // Add dynamic filters from ReportFilterList
        if (isset($input['ReportFilterList']) && is_array($input['ReportFilterList'])) {
            foreach ($input['ReportFilterList'] as $filter) {
                $FieldName  = $conn->real_escape_string($filter['FieldName']);
                $FieldValue = $conn->real_escape_string($filter['FieldValue']);
                $query .= " AND `$FieldName` = '$FieldValue'";
            }
        }

        // Execute query
        $result = $conn->query($query);

        if (!$result) {
            echo json_encode(["status" => "error", "message" => "Query failed: " . $conn->error, "query" => $query]);
            exit;
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        // Output result
        echo json_encode($data);
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
        break;
}

$conn->close();
?>
