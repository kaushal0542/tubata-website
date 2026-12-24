
<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
if(!isset($_SESSION['username'])){header('Location:index.php');exit;}
include('config.php');
$conn=mysqli_connect($server,$username,$password,$dbname);
if(!$conn)die('Database connection failed');
mysqli_set_charset($conn,'utf8mb4');

$sql="SELECT r.Name,r.MobileNo FROM reservation_visit_site r WHERE NOT EXISTS(SELECT 1 FROM web_booking w WHERE w.cust_mobile=r.MobileNo) ORDER BY r.Name ASC";
$result=mysqli_query($conn,$sql);
if(!$result)die('Export query failed');

$filename='Incomplete_Bookings_'.date('Y-m-d_H-i-s').'.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Cache-Control: no-store, no-cache, must-revalidate');

$output=fopen('php://output','w');
fputcsv($output,['S.No','Customer Name','Mobile Number']);

$i=1;
while($row=mysqli_fetch_assoc($result)){
    $name=(string)($row['Name']??'');
    $mobile=(string)($row['MobileNo']??'');
    $name=preg_replace('/^[\s]*[=+\-@\t\r]/u',"'$0",$name);
    $mobile=preg_replace('/^[\s]*[=+\-@\t\r]/u',"'$0",$mobile);
    fputcsv($output,[$i++,$name,$mobile]);
}
fclose($output);
mysqli_free_result($result);
mysqli_close($conn);
exit;
?>
