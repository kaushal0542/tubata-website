<?php
session_start();

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if(!$conn)
{
    die("Connection Failed : "
        . mysqli_connect_error());
}

$booking_date = $_GET['booking_date'];
$SNo  = $_GET['SNo'];
$amount = $_GET['amount'];

    $sql = "UPDATE party_booking
            SET Status='Confirmed'
            WHERE Booking_Date='$booking_date'
            AND Total_Amount='$amount'
            AND SNo='$SNo'";

    mysqli_query($conn,$sql);

    echo "<script>
            alert('Status Updated Successfully');
            window.location='party_booking_report.php';
          </script>";

?>