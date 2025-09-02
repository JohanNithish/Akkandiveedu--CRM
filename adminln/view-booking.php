<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$UID=$_SESSION['UID'];
$StatusBooking=$_GET['status'];
$sub_query=$_GET['sub_query'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');



if($_SESSION['USERTYPE'] != 0){
$Suqry = 'and created_by ="'.$_SESSION['UID'].'"';
}
if($StatusBooking != ''){
$subqry = "and status='$StatusBooking'";
} 

 
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update booking set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from booking where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}

?>
<script language="javascript">

function chStatus(id,st){
if(st=='Cancelled'){
new_st='Canceling';
}
else if(st=='Closed'){
new_st='Closing';
}
	if(confirm('Do you wish to proceed with '+new_st+' the Booking!!')) {
$.ajax({
url:'view-booking.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
drwStatus(id, st)
}        
});
}
}


</script>
<script>
function drwStatus(id, St){

if(St=='Booked'){

document.getElementById("spSt"+id).innerHTML = '<select class="form-select" onchange="chStatus(\''+id+'\',this.value)"><option>Change Status</option><option value="Cancelled">Cancel Booking</option><option value="Closed">Close Booking</option></select>';
}  
else if(St=='Cancelled'){
document.getElementById("bookig"+id).innerHTML = 'Booking Cancelled';
document.getElementById("spSt"+id).innerHTML = '--';
}
else if(St=='Closed'){
document.getElementById("bookig"+id).innerHTML = 'Booking Closed';
document.getElementById("spSt"+id).innerHTML = '--';

}
}
</script>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Booking Info</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Booking Details</li>
</ol>
</nav>
</div>
</div>

<h6 class="mb-0 text-uppercase">Booking Details</h6>
<hr/>
<?  $select_booking=mysqli_query($conn,"select * from  booking where 1=1 $sub_query order by id desc "); 

if(mysqli_num_rows($select_booking)>>0){ 

?>
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th style="display: none;">SNo</th>

<th >Location</th>
<th >Date of Dining & Time Slot</th>
<th>Number of People</th>
<th>Tabel Number</th>
<th>Booking Info</th> 
<th>Booking Status</th>  
<th>Change Booking Status</th>                                
<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_booking=mysqli_fetch_array($select_booking))

{ 
$SNo = $SNo + 1; 
$booking_id=$row_booking['id'];
$location=$row_booking['location'];
$dining_date=$row_booking['dining_date'];
$time_slot=$row_booking['time_slot'];
$timing=$row_booking['timing'];
$num_people=$row_booking['num_people'];
$table_number=$row_booking['table_number'];
$name=$row_booking['name'];
$phone=$row_booking['phone'];
$email=$row_booking['email'];
$status=$row_booking['status'];
$table_number = str_replace(',', ', ', $table_number);
$created_datetime=$row_booking['created_datetime'];

?>
<tr>
<td style="display: none;"><?=$SNo ;?></td>
<td><?=$location; ?></td>  
<td><?=date('d-m-Y', strtotime($dining_date))?><br><?=$time_slot; ?> - <?=date('g:i a', strtotime($timing)); ?></td>
<td><?=$num_people; ?></td>
<td><?=$table_number; ?></td>
<td><?=$name; ?><br><?=$phone; ?></td> 
<td><div id="bookig<?=$booking_id?>"><?=$status; ?></div></td>
<td><div id="spSt<?=$booking_id?>"></div>
            <script>drwStatus('<?=$booking_id?>', '<?=$status?>')</script>
            </td>
<td>
<div class="d-flex order-actions">

<a href="booking-details.php?booking_id=<?=$booking_id; ?>" class="btn btn-add btn-sm" ><i class="lni lni-eye"></i></a>

</div>
</td>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<?php

}

include 'template.php';

?>