<?
$Pagename=basename($_SERVER['PHP_SELF']);
$user_type=$_SESSION["user_type"];
?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">

 <img src="assets/images/Our/logo-1.png" style="width:140px;">


<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class="bx bx-home-circle"></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>



<li class="<? if($Pagename=='view-booking.php' || $Pagename=='booking-details.php') { ?>mm-active<? } ?>">
<a href="view-booking.php">
<div class="parent-icon"><i class="lni lni-layout"></i>
</div>
<div class="menu-title">View Booking</div>
</a>
</li>

<? /*
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Panel Clean</div>
</a>
<ul>
<li class="<? if($Pagename=='add-panel-clean.php') { ?>mm-active<? } ?>"> <a href="add-panel-clean.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean Input</a>
</li>
<li class="<? if($Pagename=='panel-clean-list.php') { ?>mm-active<? } ?>"> <a href="panel-clean-list.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean List </a></li>
</ul>
</li> */ ?>



<li class="<? if($Pagename=='change-password.php') { ?>mm-active<? } ?>">
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-key"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>