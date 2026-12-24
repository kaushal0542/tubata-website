<?php
session_start();

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if(!$conn)
{
    die("Connection Failed : "
        . mysqli_connect_error());
}

/* Form data */

$ToDate=$_POST['entrydate'];
$openingcash=$_POST['openingcash'];
$totalCash=$_POST['totalCash'];
$expence=$_POST['expence'];
$pendingreceived=$_POST['pendingreceived'];
$returncash=$_POST['returncash'];
$cashInRestaurant=$_POST['cashInRestaurant'];

$CreatedBy=$_SESSION['username'];


/* UPDATE PENDING BILL FIRST */

if(
    isset($_POST['selectedBills']) &&
    $_POST['selectedBills']!=''
)
{
    $billNos=explode(
        ",",
        $_POST['selectedBills']
    );

    $clearBy=$_SESSION['username'];
    $Todate=date("Y-m-d");

    foreach($billNos as $billNo)
    {
        $billNo=mysqli_real_escape_string(
            $conn,
            trim($billNo)
        );

        $sql="
        UPDATE Pending_bill
        SET Status='Receive',
            Clear_By='$clearBy',
            Clear_Date='$Todate'
        WHERE Bill_no='$billNo'
        ";

        if(!mysqli_query($conn,$sql))
        {
            die(
                "Update Error : "
                . mysqli_error($conn)
            );
        }
    }
}


/* Save cash management */

$query="CALL SaveCashManagement(
            '$ToDate',
            '$openingcash',
            '$totalCash',
            '$expence',
            '$pendingreceived',
            '$returncash',
            '$cashInRestaurant',
            '$CreatedBy'
        )";

$result=mysqli_query(
            $conn,
            $query
         );

if(!$result)
{
    die(
        "SP Error : "
        . mysqli_error($conn)
    );
}

mysqli_close($conn);

header(
    "Location: cash_management.php"
);

exit();
?>