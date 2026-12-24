<?php
session_start();

include("config.php");  

// Create connection
$conn = mysqli_connect($server, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Collect form data
$Type = $_POST['name'];
$Particulars = $_POST['particulars']; // array
$Amount = $_POST['daysale'];          // array
$NetAmount = $_POST['netamount'];     // array
$CreatedBy = $_SESSION['username'];
$ToDate =$_POST['entrydate'];


$payment_type = $_POST['payment_type'][0] ?? '';
$bill_no      = $_POST['bill_no'][0] ?? '';
$reference    = $_POST['reference'][0] ?? '';
$company      = $_POST['company'][0] ?? '';
$bill_amount  = $_POST['bill_amount'][0] ?? 0;
$remark       = $_POST['remark'][0] ?? '';



/* ================= File Upload ================= */

$attachment = '';

if(isset($_FILES['attachment']) && 
   $_FILES['attachment']['error'][0] == 0)
{
    
    $fileName = $_FILES['attachment']['name'][0];
    $tmpName  = $_FILES['attachment']['tmp_name'][0];

    /* remove special characters */

    $fileName = preg_replace(
        "/[^a-zA-Z0-9._-]/",
        "_",
        $fileName
    );

    /* create unique file name */

    $newFileName = time().'_'.$fileName;

    $uploadPath = "pendingbill/".$newFileName;

    if(move_uploaded_file($tmpName,$uploadPath))
    {
        $attachment = $uploadPath;
    }
}


/* ================= Sale Punch ================= */


// Loop through arrays and insert each entry
for ($i = 0; $i < count($Particulars); $i++) {
    $particular = mysqli_real_escape_string($conn, $Particulars[$i]);
    $amount = mysqli_real_escape_string($conn, $Amount[$i]);
    $netamount = mysqli_real_escape_string($conn, $NetAmount[$i]);

     $query = "CALL SaveSalePunch(
                '$ToDate',
                '$Type',
                '$particular',
                '$amount',
                '$netamount',
                '$CreatedBy'
              )";

    mysqli_query($conn, $query) 
    or die("SP Error: " . mysqli_error($conn));

    // Clear result set after each SP call
    while(mysqli_next_result($conn)){;}
}


if ($bill_amount > 0) {
       
        // Corrected INSERT query
        $query = "INSERT INTO Pending_bill 
                  (Date, Sale_Type, Payment_type, Bill_no, Reference, Company, Bill_amount, Remark, Attachment, Gen_By, Status) 
                  VALUES 
                  ('$ToDate', '$Type', '$payment_type', '$bill_no', '$reference', '$company', '$bill_amount','$remark','$attachment','$CreatedBy','Pending')";
        
        mysqli_query($conn, $query) or die("Insert Error: " . mysqli_error($conn));          
    } else {
        // Amount is 0 or invalid, skip insertion
        // echo "Amount is 0. Record not inserted for $particular.";
    }    
// Close the connection
mysqli_close($conn);

// Redirect after success
header("Location: salepunch.php");
exit();


?>
