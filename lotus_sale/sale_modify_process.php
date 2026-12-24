<?php
session_start();

// Collect form data
$Type = $_POST['name'];
$Particulars = $_POST['particulars']; // array
$Amount = $_POST['daysale'];          // array
$NetAmount = $_POST['netamount'];     // array
$CreatedBy = $_SESSION['username'];
$ToDate =$_POST['entrydate'];

include("config.php");  

// Create connection
$conn = mysqli_connect($server, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}



// Loop through arrays and insert each entry
for ($i = 0; $i < count($Particulars); $i++) {
    $particular = mysqli_real_escape_string($conn, $Particulars[$i]);
    $amount = mysqli_real_escape_string($conn, $Amount[$i]);
    $netamount = mysqli_real_escape_string($conn, $NetAmount[$i]);

    if ($amount > 0) {
        // Corrected DELETE query with quotes around $particular
        $deletequery = "DELETE FROM sale_punch 
                        WHERE Type='$Type' 
                          AND Entrydate='$ToDate' 
                          AND Particulars='$particular'";
        mysqli_query($conn, $deletequery) or die("Delete Error: " . mysqli_error($conn));

        // Corrected INSERT query
        $query = "INSERT INTO sale_punch 
                  (Entrydate, Type, Particulars, Amount, NetAmount, CreatedBy, CreatedDate) 
                  VALUES 
                  ('$ToDate', '$Type', '$particular', '$amount', '$netamount', '$CreatedBy', '$ToDate')";
        
        mysqli_query($conn, $query) or die("Insert Error: " . mysqli_error($conn));          
    } else {
        // Amount is 0 or invalid, skip insertion
        // echo "Amount is 0. Record not inserted for $particular.";
    }         
}


// Redirect after success
header("Location: salepunch.php");
exit();

// Close the connection
mysqli_close($conn);
?>
