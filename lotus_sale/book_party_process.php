<?php
session_start();

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if(!$conn)
{
    die("Connection Failed : "
        . mysqli_connect_error());
}

$partyidsql = mysqli_query($conn,"SELECT CONCAT('Tbt00', COALESCE(COUNT(SNo),0) + 1) AS ID FROM party_booking");
$IDrow = mysqli_fetch_assoc($partyidsql);
$ID = $IDrow['ID'];


//echo "<pre>";
//print_r($ID);
//die;

//echo "<pre>";
//print_r($_POST);
//die;

$addon_details = $_POST['addon_details'];
$addons = json_decode($addon_details, true);


foreach($addons as $addon)
{
    if(!empty($addon['type']))
    {
        $type  = $addon['type'];
        $pax   = $addon['pax'];
        $rate  = $addon['rate'];
        $total = $addon['total'];

        $sql_addon = "INSERT INTO party_booking_addon
        (
            ID,
            Type,
            Pacs,
            Rate,
            Amount
        )
        VALUES
        (
            '$ID',
            '$type',
            '$pax',
            '$rate',
            '$total'
        )";

        $result_addon = mysqli_query($conn,$sql_addon);

        if(!$result_addon)
        {
            echo mysqli_error($conn);
        }

    }

}

$Booking_Date     = $_POST['booking_date'];
$Type             = $_POST['type'];
$Party_Type       = $_POST['party_type'];
$No_Pacs          = $_POST['nopacs'];
$Rate_Quoted      = $_POST['ratequoted'];
$Client_Name      = $_POST['client_name'];
$Client_Mobile_No = $_POST['client_mobile_no'];
$Total_Amount     = $_POST['totalamount'];
$Advance_amt      = $_POST['advanceamount'];
$Due_Amount       = $_POST['dueamount'];
$Attended_Name    = $_POST['attended_name'];
$Reference_Name   = $_POST['reference_name'];
$Remarks          = $_POST['remarks'];
$Gen_By           = $_SESSION['username'];
$Status           = 'Pending';
$Created_Date     = date('Y-m-d');

/* UPDATE PENDING BILL FIRST */

$partyquery = "INSERT INTO party_booking (
    ID,
    Booking_Date,
    Type,
    Party_Type,
    No_Pacs,
    Rate_Quoted,
    Client_Name,
    Client_Mobile_No,
    Total_Amount,
    Advance_amt,
    Due_Amount,
    Attended_Name,
    Reference_Name,
    Remarks,
    Gen_By,
    Status,
    Created_Date
) VALUES (
    '$ID',
    '$Booking_Date',
    '$Type',
    '$Party_Type',
    '$No_Pacs',
    '$Rate_Quoted',
    '$Client_Name',
    '$Client_Mobile_No',
    '$Total_Amount',
    '$Advance_amt',
    '$Due_Amount',
    '$Attended_Name',
    '$Reference_Name',
    '$Remarks',
    '$Gen_By',
    '$Status',
    '$Created_Date'
)";

        
if(mysqli_query($conn, $partyquery)) 
{
    mysqli_close($conn);

    header(
        "Location: book_party.php?Status=success&Booking_Date=".$Booking_Date."&Client_Name=".$Client_Name."&Total_Amount=".$Total_Amount
    );

    exit();
}
else
{
    die("Insert Error : ".mysqli_error($conn));
}

?>
