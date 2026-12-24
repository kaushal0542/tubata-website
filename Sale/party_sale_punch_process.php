<?php
session_start();

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$entrydate = $_POST['entrydate'];
$CreatedBy = $_SESSION['username'];

if(isset($_POST['Client_Name']) && count($_POST['Client_Name']) > 0)
{
    foreach($_POST['Client_Name'] as $key => $client)
    {
        $id = mysqli_real_escape_string($conn, $_POST['id'][$key]);
        $due   = mysqli_real_escape_string($conn, $_POST['Due_Amount'][$key]);
        $Write_Off   = mysqli_real_escape_string($conn, $_POST['Write_Off'][$key]);
        $adjremark   = mysqli_real_escape_string($conn, $_POST['Adj_Remark'][$key]);
        $client = mysqli_real_escape_string($conn, $client);

        $query = "UPDATE party_booking
                  SET Paid_Amount = '$due', Status = 'Close', Write_off = '$Write_Off', S_Remark = '$adjremark'
                  WHERE Booking_Date = '$entrydate'
                  AND Status = 'Confirmed'
                  AND ID = '$id'
                  AND Client_Name = '$client'";

        mysqli_query($conn, $query) or die(mysqli_error($conn));
    }
}

mysqli_close($conn);

header("Location: party_sale_punch.php");
exit();
?>