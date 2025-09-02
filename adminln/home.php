<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$currTime=date('H:i');
$Time =  date("H:i", strtotime($timing . " -75 minutes")); 
$nxtday = date('Y-m-d', strtotime($currentdate. ' + 1 day'));
$sel_total_booking = mysqli_query($conn,"select * from booking where status = 'Booked' ");
$total_booking = mysqli_num_rows($sel_total_booking);
$sel_today_booking = mysqli_query($conn,"select * from booking where status = 'Booked' and dining_date='$currentdate' ");
$today_booking = mysqli_num_rows($sel_today_booking);

$sel_tommorrow_booking = mysqli_query($conn,"select * from booking where status = 'Booked' and  dining_date='$nxtday'");
$tommorrow_booking = mysqli_num_rows($sel_tommorrow_booking);

$sel_upcomming_booking = mysqli_query($conn,"select * from booking where status = 'Booked' and dining_date>'$nxtday'");
$upcomming_booking = mysqli_num_rows($sel_upcomming_booking);

$sel_total_cancelled = mysqli_query($conn,"select * from booking where status = 'Cancelled'");
$total_cancelled = mysqli_num_rows($sel_total_cancelled);

$sel_total_closed = mysqli_query($conn,"select * from booking where status = 'Closed'");
$total_closed = mysqli_num_rows($sel_total_closed);



?><body>

				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
					<!-- <div class="col"> -->
					<div class="col"><a href="view-booking.php?sub_query=and status = 'Booked' and dining_date='<?=$currentdate ?>'">
						<div class="card radius-10 Order bg-gradient">
							<div class="card-body">
								
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Today Booking's</p>
										<h4 class="my-1 text-white"><?=$today_booking ; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-calendar"></i>
									</div>
								</div>
							</div>
						</div>
						</a>
					</div>

					<div class="col"><a href="view-booking.php?sub_query=and status = 'Booked' and dining_date='<?=$nxtday ?>'">
						<div class="card radius-10 Shipped bg-gradient">
							<div class="card-body">
								
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Tommorrow Booking's</p>
										<h4 class="my-1 text-white"><?=$tommorrow_booking ; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-calendar-event"></i>
									</div>
								</div>
							</div>
						</div></a>
					</div>
					<div class="col"><a href="view-booking.php?sub_query=and status = 'Booked' and dining_date>'<?=$nxtday ?>'">
						<div class="card radius-10 bg-primary bg-gradient">
							<div class="card-body">
								
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Up-comming Booking's</p>
										<h4 class="my-1 text-white"><?=$upcomming_booking ; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-calendar-week"></i>
									</div>
								</div>
							</div>
						</div></a>
					</div>
					<div class="col"><a href="view-booking.php?sub_query=and status = 'Booked'">
						<div class="card radius-10 Cancelled bg-gradient">
							<div class="card-body">
								
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Total Booking's</p>
										<h4 class="my-1 text-white"><?=$total_booking ; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-calendar-alt"></i>
									</div>
								</div>
							</div>
						</div></a>
					</div>
				<!-- </div> -->

					<!-- <div class="col">
						<div class="card radius-10 bg-danger Shipped bg-gradient">
							<div class="card-body">
								
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Closed Booking's</p>
										<h4 class="my-1 text-white"><?=$total_closed; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-cookie"></i>
									</div>
								</div>
							</div>
						</div>
					</div> -->
					<!-- <div class="col">
						<div class="card radius-10 bg-warning Delivered bg-gradient">
							<div class="card-body">
								
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Cancelled Booking's</p>
										<h4 class="text-white my-1"><?=$total_cancelled; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-window-close"></i>
									</div>
								</div>
							</div>
						</div>
					</div> -->
					
				</div>
				
			</div>
		</div>
		
		
	</div>
	
	

   <?php
   
}

include 'template.php';

?>