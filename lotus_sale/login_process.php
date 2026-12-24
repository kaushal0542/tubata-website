<?php
session_start();
include("config.php");  

// Connect to MySQL
$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Escape user inputs for security
$user = mysqli_real_escape_string($conn, $_POST['username']);
$pass = mysqli_real_escape_string($conn, $_POST['password']);

// Query to check user
$sql = "SELECT * FROM UserTable WHERE UserName='$user' AND Password='$pass'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    
    $_SESSION['nature'] = $row['UNature'];  // corrected column name
    $_SESSION['username'] = $row['UserName'];
    $_SESSION['RoleID'] = $row['RoleID'];
    
    header("Location: home.php");
    exit();
} else {
    header("Location: index.php?error=invalid");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>lotusleaf</title>
</head>
<body>
</body>
</html>
