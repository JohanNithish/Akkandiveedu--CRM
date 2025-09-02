<?
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentMaxDate = date('Y-m-d', strtotime($Date. ' + 10 day'));
$currentDate = date('Y-m-d');

if(isset($_POST['submit'])){

$time_before =  date("H:i", strtotime($timing . " -75 minutes"));
$time_2 =  date("H:i", strtotime($timing . " +75 minutes")); 

$select_tabel_master=mysqli_query($conn,"select * from table_master where location='$location' order by id asc");
$num_tabel_master = mysqli_num_rows($select_tabel_master);
$NumPeople = $num_people;
$table_num='';
while($row=mysqli_fetch_array($select_tabel_master)){
  $table_num=$row['table_number'];
$member=$row['member'];
$table_num = $table_num;
$select_tabel=mysqli_query($conn,"select * from booking where location='$location' and dining_date='$dining_date' and timing BETWEEN '$time_before' AND '$time_2' and status='Booked' and find_in_set ('$table_num',table_number) ");

$num_tabel = mysqli_num_rows($select_tabel);
if($num_tabel == 0){
$Tables .=$row['table_number'].',';
$NumPeople=$NumPeople - $member;
if($NumPeople<=0){
$Tables = chop($Tables, ',');
  break;
}
}
}
if($NumPeople<=0){
  $Order_table=mysqli_query($conn,"insert into booking set location='$location', dining_date='$dining_date', time_slot='$time_slot', timing='$timing', num_people='$num_people', name='$name', phone='$phone', email='$email', table_number='$Tables', status='Booked', created_datetime = '$currentTime'");
$order_id = $conn->insert_id;
if($Order_table){
for($i=0; $i<count($allergies); $i++)
   {
$num_people=count($allergies);
      $tot_count = $tot_count +1;
      
      $Allergies=addslashes($allergies[$i]);    
      $Menu_type = $_POST['menu_type'.$tot_count];
  $customer_Values=mysqli_query($conn,"insert into booking_people set booking_id='$order_id', people_num = '$tot_count', menu_type = '$Menu_type',allergies='$allergies[$i]', created_datetime = '$currentTime'"); 
  }
if($Order_table && $customer_Values){
  $msg=" Thank you for Your Order. We will get back you shortly !!!";
    echo '<meta http-equiv="refresh" content="'.$msg.'">';
  header('Reload:0');
  
}
}
} 
else{
$errors="Unfortunately, all tables are currently reserved. Kindly contact the restaurant admin.";
echo '<meta http-equiv="refresh" content="'.$errors.'">';
header('Reload:0');  
  


}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="X-UA-Compatible" content="ie=edge" />
<link rel="shortcut icon" type="image/x-icon" href="akkandiveedu-mist/image-mist/images/web-images/logo/logo.png">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/bootstrap.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/animate.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/swiper-bundle.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/slick.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/magnific-popup.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/font-awesome-pro.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/spacing.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/custom-animation.css">
<link rel="stylesheet" href="akkandiveedu-mist/file-mist/css/style.css">
<title>Chettinadu Canteen</title>
</head>
<body>
<header>
<div class="main-header style-four fixed-header hdr"><img src="akkandiveedu-mist/image-mist/images/web-images/logo/logo.png"></div>

</header>

<section class="cent justify-content-center ">
<div class="container">
<div class="row justify-content-center faid-message">
<div class="col-lg-6">
<? if($msg !=''){ ?><div class="text-center mb-30 ">
<div class="alert alert-success mt-3" role="alert"><?=$msg; ?></div>
</div>

<? } ?>
<? if($errors !=''){ ?><div class="text-center mb-30">
<div class="alert alert-danger mt-3" role="alert"><?=$errors; ?></div>
</div>
<? } ?>
    </div></div>
  <form method="post" class="mb-5" enctype="multipart/form-data" role="form">
        <div class="pb-40">
    <div class="box-form-win">
<div id="seg1" class="content-section" data-section="1">

<div class="box-form">

<h2 class="text-center mb-30 text-uppercase">Location Info</h2>
  <h5 class="mb-20 ">Select Your Location</h5>
<div class="row justify-content-center">


<div class="col-lg-6">

<input type="radio" id="che" name="location" onclick="checkConditions(1);" value="Chennai">
<label for="che">
<h5>Chennai</h5>
</label>
</div>

<div class="col-lg-6 ">
<input type="radio" id="cbe" name="location" onclick="checkConditions(1);" value="Coimbatore" >
<label for="cbe">
<h5>Coimbatore</h5>
</label>
</div>
</div>

</div>
</div>

<div id="seg2" class="content-section" data-section="2">

<div class=" box-form time-slot">

<h2 class="text-center mb-20 text-uppercase">Dine-in Info</h2>
<div class="row">
  
<div class="col-lg-6 align-self-center ">
<h5 class="align-self-center">Select Date</h5>
<input type="date" min="<?=$currentDate; ?>" max="<?=$currentMaxDate; ?>" value="<?=$currentDate; ?>" onkeydown="return false" name="dining_date" class="mar-l-10 form-date mt-2" id="dining_date">
</div>

<div class="col-lg-6 num_people" id="num_people">
  <h5 class="">Select People</h5>
  <select onchange="checkConditions(6,this.value);" name="num_people" class="mt-2" id="select_people">
    <option value="">Select People</option>
<? for($i=1; $i<=10; $i++){ ?>
    <option value="<?=$i ?>"><?=$i ?></option>
<? } ?>
  </select>
</div>

</div>


<h5 class="text-center mb-20 mt-35">Select Dine-in Time</h5>
<div class="row justify-content-center">
<div class="col-lg-6">

<input type="radio" id="lunch" onclick="checkConditions(2);" name="time_slot" value="Lunch">
<label for="lunch">
<h5>Lunch</h5>
</label>
</div>

<div class="col-lg-6 ">
<input type="radio" id="dinner" onclick="checkConditions(2);" name="time_slot" value="Dinner" >
<label for="dinner">
<h5>Dinner</h5>
</label>
</div>
</div>
<div  id="date-seg">
<div class="timing-sec" id="lunch-time">
    <h5 class="mt-35 text-center">Select Your Preferred Timing</h5>
<div class="row justify-content-center">

<div class="col-lg-4 mt-15">

<input type="radio" id="lunch1" name="timing" onclick="checkConditions(4);" value="12:30">
<label for="lunch1">
<h5>12:30PM</h5>
</label>
</div>

<div class="col-lg-4  mt-15">
<input type="radio" id="lunch2" name="timing" onclick="checkConditions(4);" value="12:45" >
<label for="lunch2">
<h5>12:45PM</h5>
</label>
</div>

<div class="col-lg-4  mt-15">
<input type="radio" id="lunch3" name="timing" onclick="checkConditions(4);" value="13:00" >
<label for="lunch3">
<h5>01:00PM</h5>
</label>
</div>

<div class="col-lg-4  mt-15">
<input type="radio" id="lunch4" name="timing" onclick="checkConditions(4);" value="14:00" >
<label for="lunch4">
<h5>02:00PM</h5>
</label>
</div>
<div class="col-lg-4  mt-15">
<input type="radio" id="lunch5" name="timing" onclick="checkConditions(4);" value="15:15" >
<label for="lunch5">
<h5>02:15PM</h5>
</label>
</div>
<div class="col-lg-4  mt-15">
<input type="radio" id="lunch6" name="timing" onclick="checkConditions(4);" value="14:30" >
<label for="lunch6">
<h5>02:30PM</h5>
</label>
</div>

</div>

</div>

<div class="timing-sec" id="dinner-time">
 <h5 class="mt-35 text-center">Select Your Preferred Timing</h5>
<div class="row justify-content-center">

<div class="col-lg-4 mt-15">

<input type="radio" id="dinner1" name="timing" onclick="checkConditions(4);" value="19:30">
<label for="dinner1">
<h5>07:30PM</h5>
</label>
</div>

<div class="col-lg-4  mt-15">
<input type="radio" id="dinner2" name="timing" onclick="checkConditions(4);" value="19:45" >
<label for="dinner2">
<h5>07:45PM</h5>
</label>
</div>

<div class="col-lg-4  mt-15">
<input type="radio" id="dinner3" name="timing" onclick="checkConditions(4);" value="20:00" >
<label for="dinner3">
<h5>08:00PM</h5>
</label>
</div>

<div class="col-lg-4  mt-15">
<input type="radio" id="dinner4" name="timing" onclick="checkConditions(4);" value="21:00" >
<label for="dinner4">
<h5>9:00 PM</h5>
</label>
</div>
<div class="col-lg-4  mt-15">
<input type="radio" id="dinner5" name="timing" onclick="checkConditions(4);" value="21:15" >
<label for="dinner5">
<h5>09:15PM</h5>
</label>
</div>
<div class="col-lg-4  mt-15">
<input type="radio" id="dinner6" name="timing" onclick="checkConditions(4);" value="21:30" >
<label for="dinner6">
<h5>09:30PM</h5>
</label>
</div>

</div>
</div>


</div>
</div>
</div>


<div id="seg3" class="content-section" data-section="3">
<div class=" menu-type">

<h2 class="text-center mb-20 text-uppercase">Select Info</h2>

<div class="row num-people-tb justify-content-center align-items-center box-form mb-3" >

<div class="col-lg-3">
<h5 >#</h5>
</div>
<div class="col-lg-4">
<h5 class="text-center">Select Menu Type</h5>
</div>
<div class="col-lg-5">
<h5 class="text-center">Select Allergy</h5>
</div>
</div>


<div id="number_people"></div>

</div>


</div>

<div id="seg4" class="content-section" data-section="4"> 
<div class=" form-sec">
  <div class="details-sec" id="lunch-time">
    <h2 class="mt-15 text-center">Your Details</h2>
<div class="row justify-content-center">

<div class="col-lg-6 mt-15">
<label class="mb-0">Name *</label>
<input type="text" id="name" name="name" placeholder="Name" required>

</div>

<div class="col-lg-6  mt-15">
  <label class="mb-0">Phone *</label>
<input type="text" name="phone" id="phone" aria-required="true"  onkeypress="return onlyNumberKey(event)" value="" oninput="this.value.replace(/[^0-9]/g,"); minlength="10" maxlength="10"  placeholder="Phone Number..." required="required">

</div>
<div class="col-lg-6  mt-15">
  <label class="mb-0">Email </label>
  <br>
<input type="email" id="email" name="email" placeholder="Email">

</div>

<div class="col-lg-6  mt-15">
<!--   <label class="mb-0">Table Details</label>
  <br>
<label class="mb-0"><strong>5 Members Table - <span id="num_table"></span> </strong> </label> -->

</div>
<div class="mt-20">
  <button type="submit" name="submit" id="submit" class="nxt-prv-btn" >Submit </button>
</div>

</div>

</div>
</div>

  </div>
 <div class="text-center prv-nxt" id="btn-seg">
  <button type="button" class="nxt-prv-btn" id="prv-btn" onClick="getchange();"><i class="fa fa-arrow-left"></i> Previous</button>
        <button type="button" class="nxt-prv-btn" id="nxt-btn" onClick="getchange(2);" disabled>Select Date <i class="fa fa-arrow-right"></i></button>
</div>
</div></div>
</form>
</div>
</section>
<script src="akkandiveedu-mist/file-mist/js/jquery.js"></script>
<script src="akkandiveedu-mist/file-mist/js/bootstrap.min.js"></script>
<script src="akkandiveedu-mist/file-mist/js/jquery.fancybox.js"></script>
<script src="akkandiveedu-mist/file-mist/js/jquery.paroller.min.js"></script>
<script src="akkandiveedu-mist/file-mist/js/jquery-ui.js"></script>
<script src="akkandiveedu-mist/file-mist/js/validation.js"></script>

  <script type="text/javascript">
$("#prv-btn").hide();
$("#date-seg").hide();
$("#num_people").hide();
function checkConditions(step,val) {
if(step == 1 && $('input[name=location]:checked')){
 $('#nxt-btn').prop('disabled', false);
}
else if (step == 2 && $('input[name=time_slot]').is(':checked') )
  { 
    $("#date-seg").fadeIn('500');
    $("#num_people").fadeIn('500');
     
  } 
else if (step == 3){
numPeople=$('#select_people').val();
totchecked=0;
for(i=1; i<=numPeople; i++){
if($('input[name="menu_type'+i+'"]').is(':checked')){
  totchecked=1+totchecked;
}
if(numPeople==totchecked){
$('#nxt-btn').prop('disabled', false);
}
}
}

else if(step == 6){
$('#number_people').html("");
for(i=1; i<=val; i++){
  $('#number_people').append("<div class=\"row num-people-tb justify-content-center align-items-center box-form\" ><div class=\"col-lg-3\"><h6 id=\"person\">Person "+i+"</h6></div><div class=\"col-lg-2\"><input type=\"radio\" id=\"veg"+i+"\" onClick=\"checkConditions(3);\" name=\"menu_type"+i+"\" value=\"0\"><label for=\"veg"+i+"\"><h6>Veg</h6></label></div><div class=\"col-lg-2 \"><input type=\"radio\" id=\"non-veg"+i+"\" name=\"menu_type"+i+"\" onClick=\"checkConditions(3);\" value=\"1\" ><label for=\"non-veg"+i+"\"><h6>Non-Veg</h6></label></div><div class=\"col-lg-5\"><div class=\"allergies \" id=\"allergies\"><select name=\"allergies[]\"><option value=\"\">Select Allergies</option><option value=\"No Allergies\">No Allergies</option><option value=\"Sea foods\">Sea foods</option><option value=\"Milk\">Milk</option><option value=\"Eggs\">Eggs</option><option value=\"Tree nuts\">Tree nuts</option><option value=\"Wheat\">Wheat</option><option value=\"Soybeans\">Soybeans</option></select></div></div></div>");
}
}
else{
  if(step != 0){
  $('#nxt-btn').prop('disabled', true);   
}
}


if(step == 2 || step == 4 || step == 6){
if ($('input[name="time_slot"]').is(':checked')==true && $('#select_people').val() !="" && $('input[name="timing"]').is(':checked')==true) {
            $('#nxt-btn').prop('disabled', false);  
}
else{
  $('#nxt-btn').prop('disabled', true);   
}
}

location_name=$('input[name=location]:checked').val();
totPeople=$('#select_people').val();
if(location_name== '1'){
      if(totPeople <= 5){
$("#num_table").html("1");
      } 
}
     
}
 $('input[name="time_slot"]').click(function(){
    $('input[name="timing"]').prop('checked', false);  
    $('#nxt-btn').prop('disabled', true);  
    if ($(this).is(':checked'))
    {
      time_slot=$(this).val();
      if(time_slot=='Lunch'){
        $("#lunch-time").slideDown("500");
        $("#num_people").slideDown("500");
      }else{
        $("#lunch-time").hide();
      }
      if(time_slot=='Dinner'){
      $("#dinner-time").slideDown("500");
      $("#num_people").slideDown("500");
      }
      else{
        $("#dinner-time").hide();
      }
      
    }
  });
  </script>
<script type="text/javascript">
$( ".content-section[data-section=1]" ).show();
$( ".content-section[data-section!=1]").hide();
function getchange(btnCount){ 
  if(btnCount!=0){
$('#nxt-btn').prop('disabled', true);
}
$('#prv-btn').slideDown("500");
if(btnCount==1){
  $("#nxt-btn").html("Select Date <i class=\"fa fa-arrow-right\"></i>");
  $("#prv-btn").hide();
}
if(btnCount==2){
  $("#nxt-btn").html("Select Menu <i class=\"fa fa-arrow-right\"></i>");
  $("#prv-btn").html("<i class=\"fa fa-arrow-left\"></i> Select Location");
}
if(btnCount==3){
  $("#nxt-btn").html("Enter Details <i class=\"fa fa-arrow-right\"></i>");
  $("#prv-btn").html("<i class=\"fa fa-arrow-left\"></i> Select Date");
}
if(btnCount==4){
  $("#nxt-btn").hide();
  $("#prv-btn").html("<i class=\"fa fa-arrow-left\"></i> Select Menu");
  $("#btn-seg").css("margin-top", "10px"); 
}
else{
  $("#nxt-btn").slideDown("500");
  $("#btn-seg").css("margin-top", "25px"); 
}
$( ".content-section[data-section="+btnCount+"]" ).slideDown('500');
$( ".content-section[data-section!="+btnCount+"]").hide();
  if(btnCount >= 1){
    btnPrv=btnCount-1;
  }
btnCount=btnCount+1;
$("#nxt-btn").attr("onClick", "getchange("+btnCount+");checkConditions("+btnCount+");");
$("#prv-btn").attr("onClick", "getchange("+btnPrv+");checkConditions("+btnPrv+");");


}
</script>
<script type="text/javascript">
 function onlyNumberKey(evt) {
            var ASCIICode = (evt.which) ? evt.which : evt.keyCode
            if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
                return false;
            return true;
        }

</script>

  </body>
</html>
