<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers to return JSON
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");  // Allow all origins (for testing)
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Example Database Connection (MySQL)
include("config.php"); 

$conn = mysqli_connect($server, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle API routes
switch ($method) {
    case 'GET':
        // Fetch all users or single user by ID
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM UserTable WHERE ID = $id");
        } else {
            $result = $conn->query("SELECT * FROM UserTable");
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'POST':
        // Create new user (expects JSON input)
        $input = json_decode(file_get_contents("php://input"), true);
        if (!empty($input['UserName'])) {
            $UserName = $conn->real_escape_string($input['UserName']);
            $Password = $conn->real_escape_string($input['Password']);
            $UType = $conn->real_escape_string($input['UType']);
            $UNature = $conn->real_escape_string($input['UNature']);
            $Name = $conn->real_escape_string($input['Name']);
            $MobileNo = $conn->real_escape_string($input['MobileNo']);
            $Designation = $conn->real_escape_string($input['Designation']);
            $Location = $conn->real_escape_string($input['Location']);
            $EmailID = $conn->real_escape_string($input['EmailID']);
            $conn->query("INSERT INTO UserTable (UserName, Password,UType,UNature,Name,MobileNo,Designation,Location,EmailID) VALUES ('$UserName', '$Password','$UType','$UNature','$Name','$MobileNo','$Designation','$Location','$EmailID')");
            echo json_encode(["status" => "success", "message" => "User created successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid input"]);
        }
        break;

    case 'PUT':
        // Update user
        $input = json_decode(file_get_contents("php://input"), true);
        if (!empty($_GET['id'])) {
            $id = intval($_GET['id']);
            $UserName = $conn->real_escape_string($input['UserName']);
            $Password = $conn->real_escape_string($input['Password']);
            $EmailID = $conn->real_escape_string($input['EmailID']);
            $conn->query("UPDATE UserTable SET UserName='$UserName',Password='$Password', EmailID='$EmailID' WHERE id=$id");
            echo json_encode(["status" => "success", "message" => "User updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid input or ID missing"]);
        }
        break;

    case 'DELETE':
        // Delete user
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $conn->query("DELETE FROM UserTable WHERE id = $id");
            echo json_encode(["status" => "success", "message" => "User deleted successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "ID required for delete"]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid request method"]);
        break;
}

$conn->close();
?>
