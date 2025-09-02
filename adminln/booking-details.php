<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$Booking_id=$_GET['booking_id'];
$msg=$_GET['msg'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

if($Booking_id !='') {
$select_booking=mysqli_query($conn,"select * from  booking where id='$Booking_id' "); 
$fetch_booking=mysqli_fetch_array($select_booking);
foreach($fetch_booking as $K1=>$V1) $$K1 = $V1;
$table_number = str_replace(',', ', ', $table_number);
}
?>
<style>
p{
	margin-bottom: 5px;
}
</style>
<div id="ClientNameVCB">
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Booking Info</div>

<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">View Booking Info</li>
<li></li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col mob-txt-r">
<a href="view-booking.php" class="btn btn-danger" ><i class="lni lni-arrow-left"></i> Back </a>
 
</div>
</div>
</div>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
	<div class="row ">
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


<div class="col-lg-6 mb-5 mt-4">
<div class="card mb-5 mb-lg-0">
<div class="card-header bg-572b1c py-3 striptitle">
<h5 class="card-title text-white mb-0 text-uppercase text-center" style="text-transform: none !important;">Booking Details CC-<?=$Booking_id;?></h5>

</div>
<div class="card-body">
<ul class="list-group list-group-flush">
	<li class="list-group-item"><div class="row g-3">
<div class="col-md-6 mob-w-50">
<label class="list-title">Booking ID</label>
</div><div class="col-md-6 mob-w-50"><label>CC-<?=$Booking_id;?></label>
</div>
</div>
</li>
<li class="list-group-item"><div class="row g-3">
<div class="col-md-6 mob-w-50">
<label class="list-title">Name</label>
</div><div class="col-md-6 mob-w-50"><label><?=$name;?></label>
</div>
</div>
</li>
<li class="list-group-item"><div class="row g-3">
<div class="col-md-6 mob-w-50">
<label class="list-title">Phone Number</label>
</div><div class="col-md-6 mob-w-50"><label><?=$phone;?></label>
</div>
</div>
</li>
<li class="list-group-item"><div class="row g-3">
<div class="col-md-6">
<label class="list-title">Email</label>
</div><div class="col-md-6"><label><?=$email;?></label>
</div>
</div>
</li>
<li class="list-group-item">
	<div class="row g-3">
<div class="col-md-6 mob-w-50">
	<label class="list-title">Booking Status</label>
</div><div class="col-md-6 mob-w-50"><?=$status ?></div>
</div>
</li>
<li class="list-group-item"><div class="row g-3">
<div class="col-md-6 mob-w-50">
	<label class="list-title">Location</label>
</div>
<div class="col-md-6 mob-w-50"><label><?=$location;?></label>
</div>
</div>
</li>
<li class="list-group-item"><div class="row g-3">
<div class="col-md-6 mob-w-50">
	<label class="list-title">Number of People </label>
</div>
<div class="col-md-6 mob-w-50">
	<label class="list-title"><?=$num_people;?></label>
</div>
</div>
</li>
<li class="list-group-item">
	<div class="row g-3">
<div class="col-md-6 mob-w-50">
	<label class="list-title">Table Number</label>
</div>
<div class="col-md-6 mob-w-50">
	<label class="list-title"><?=$table_number;?></label>
</div>
</div>
</li>


<li class="list-group-item">
	<div class="row g-3">
<div class="col-md-6">
	<label class="list-title">Dine-in Info</label>
</div><div class="col-md-6"><label class="list-title"><?=date('d-m-Y', strtotime($dining_date));?><br><?=$time_slot; ?> - <?=date('g:i a', strtotime($timing)); ?></label>
</div></div>
</li>



</ul>

</div>
</div>
</div>
<?  $select_people=mysqli_query($conn,"select * from booking_people where booking_id='$Booking_id' ");  

if(mysqli_num_rows($select_people)>>0){ 

	?>
<div class="col-md-6 mt-4">
<div class="card">

<div class="card-body ">

<div class="table-responsive">
<table id="" class="table table-striped table-bordered mb-0" style="width:100%">
<thead>
<tr>
<th style="display: none;">SNo</th>

<th >Person Number</th>
<th >Menu Type</th>
<th >Allergies</th>                               
<!-- <th>Action</th> -->

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_people=mysqli_fetch_array($select_people))

{ 
$people_num=$row_people['people_num'];
$menu_type=$row_people['menu_type'];
$allergies=$row_people['allergies'];
$created_datetime=$row_booking['created_datetime'];

?>
<tr>
<td style="display: none;"><?=$SNo ;?></td>  
<td>Person <?=$people_num; ?></td>
<td><? if($menu_type==0){echo "Vegetarian";}else{echo "Non-Vegetarian";} ?></td>
<td><?=$allergies; ?></td>

<!-- <td>
<div class="d-flex order-actions">

<a href="booking-details.php?booking_id=<?=$booking_id; ?>" class="btn btn-add btn-sm" ><i class="lni lni-eye"></i></a>

</div>
</td> -->
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

  


 
</div>
</div>

</form>
<script>
function getclilentvcb(val){

$.ajax({
url: "fetch-client-vcb.php", 
type: "POST",
data: "company_name="+val,
success: function(result){
$("#ClientNameVCB").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>