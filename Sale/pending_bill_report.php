<?php

include("config.php");

$conn = mysqli_connect($server,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed : " . mysqli_connect_error());
}

$query = "SELECT * FROM Pending_bill
          ORDER BY Date ASC";

$result = mysqli_query($conn,$query);


?>

<style>
    /* Modal width */
.modal-dialog{
    max-width:60%;
}

/* Compact table */
#billReport table{
    font-size:13px;
    table-layout:fixed;
    width:100%;
}

#billReport th,
#billReport td{
    padding:4px 6px;
    vertical-align:middle;
    text-align:center;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

/* Sticky header */
#billReport thead th{
    position:sticky;
    top:0;
    background:#212529;
    color:#fff;
    z-index:1;
}

/* Responsive scrolling */
#billReport{
    max-height:400px;
    overflow:auto;
}

/* Checkbox size */
.billCheck{
    width:16px;
    height:16px;
}

/* Column width adjustment */
#billReport th:nth-child(1),
#billReport td:nth-child(1){
    width:50px;
}

#billReport th:nth-child(2),
#billReport td:nth-child(2){
    width:50px;
}

#billReport th:nth-child(3),
#billReport td:nth-child(3){
    width:80px;
}

#billReport th:nth-child(4),
#billReport td:nth-child(4){
    width:100px;
}

#billReport th:nth-child(5),
#billReport td:nth-child(5){
    width:80px;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">

<h4 class="mb-0" style=" font-family:'Times New Roman'; font-weight:bold; text-align:center; width:100%;">
Pending Bill Details
</h4>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped table-sm">

<thead class="table-dark">
<tr>
    <th>Action</th>
    <th>S.No</th>
    <th>Date</th>
    <th>Bill No</th>
    <th>Bill Amount</th>
    <th>Reference</th>
    <th>Company</th>
    <th>Status</th>
    <th>Remark</th>
    <th>Gen By</th>
    <th>Clear Date</th>
    <th>Clear By</th>       
</tr>
</thead>

<tbody>

<?php

$i=1;

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>
    <td><?php if($row['Status']=="Pending"){ ?> 
    <input type="checkbox" class="billCheck" data-billno="<?=$row['Bill_no']?>" data-amount="<?=$row['Bill_amount']?>" onchange="receiveBill()">
    <?php } ?>
    </td>
    <td><?=$i++?></td>
    <td><?=date('d-m-Y',strtotime($row['Date']))?></td>
    <td><?=$row['Bill_no']?></td>
    <td><?=$row['Bill_amount']?></td>
    <td><?=$row['Reference']?></td>
    <td><?=$row['Company']?></td>
    <td><?=$row['Status']?></td>
    <td><?=$row['Remark']?></td>
    <td><?=$row['Gen_By']?></td>
   <td><?= !empty($row['Clear_Date']) ? date('d-m-Y', strtotime($row['Clear_Date'])) : '' ?></td>
    <td><?=$row['Clear_By']?></td>
</tr>
<?php }?>
</tbody>
</table>
</div>


