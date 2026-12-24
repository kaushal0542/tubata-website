<?php
session_start();

// Collect form data
$Name    = $_POST['name'];
$Alias   = $_POST['aliasname'];
$Mobile  = $_POST['phone'];
$Email   = $_POST['email'];
$GST     = $_POST['gst'];
$PAN     = $_POST['pan'];
$Address = $_POST['address'];

include("config.php");  

// Create connection
$conn = mysqli_connect($server, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to insert data (SNo is auto_increment so we skip it)
$query = "INSERT INTO aggregate_master (Name, Alias, Mobile, Email, GST, PAN, Address) 
          VALUES ('$Name', '$Alias', '$Mobile', '$Email', '$GST', '$PAN', '$Address')";

if (mysqli_query($conn, $query)) {
    // Redirect after success
    header("Location: aggregate_master.php");
    exit();
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}

// Close the connection
mysqli_close($conn);
?>
