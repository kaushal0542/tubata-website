<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include("config.php");

$conn = mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    die("Connection Failed : " . mysqli_connect_error());
}

$fromDate = isset($_GET['fromdate'])
    ? $_GET['fromdate']
    : date('Y-m-d');

$toDate = isset($_GET['todate'])
    ? $_GET['todate']
    : date('Y-m-d');


$sql = "SELECT 
            bookingdate,
            cust_name,
            cust_email,
            cust_mobile,
            no_of_guest,
            reservation_time,
            occasion,
            remarks,
            sysdate
        FROM web_booking
        WHERE bookingdate BETWEEN '$fromDate' AND '$toDate'
        ORDER BY bookingdate DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed : " . mysqli_error($conn));
}


/* Excel filename */

$filename = "Website_Booking_Report_"
          . $fromDate
          . "_to_"
          . $toDate
          . ".xls";


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

?>

<table border="1">

<tr>
    <th>S.No</th>
    <th>Entry Date</th>
    <th>Reservation Date</th>
     <th>Reservation Time</th>
    <th>Cust Name</th>
    <th>Cust Email</th>
    <th>Cust Mobile</th>
    <th>No of Guests</th>   
    <th>Occasion</th>
    <th>Remarks</th>
</tr>

<?php

$i = 1;

while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>

    <td><?= $i++ ?></td>

    <td>
        <?= date('d-m-Y', strtotime($row['sysdate'])) ?>
    </td>

    <td style="background-color: #198754; color: white; font-weight: bold;">
        <?= date('d-m-Y', strtotime($row['bookingdate'])) ?>
    </td>
    <td><?= htmlspecialchars($row['reservation_time']) ?></td>

    <td><?= htmlspecialchars($row['cust_name']) ?></td>

    <td><?= htmlspecialchars($row['cust_email']) ?></td>

    <td><?= htmlspecialchars($row['cust_mobile']) ?></td>

    <td><?= htmlspecialchars($row['no_of_guest']) ?></td>    

    <td><?= htmlspecialchars($row['occasion']) ?></td>

    <td><?= htmlspecialchars($row['remarks']) ?></td>

</tr>

<?php
}
?>

</table>

<?php

mysqli_close($conn);

?>