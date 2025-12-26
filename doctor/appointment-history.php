<?php

session_start();

error_reporting(0);

include('include/config.php');

include('include/checklogin.php');

check_login();



if(isset($_GET['cancel']))

		  {

				$query = mysqli_query($con,"update appointment set doctorStatus='0' where id ='".$_GET['id']."'");

				if ($query) {

					$_SESSION['msg']="Appointment canceled!";

					$colorcode = "green";

				}
				else{

					$msg="Couldn't cancel the appointment. Please try again later.";

					$colorcode = "red";

				}

                 

		  }
		if(isset($_GET['completed']))

		  {

				$query = mysqli_query($con,"update appointment set checkUpStatus='1' where id ='".$_GET['id']."'");

				if ($query) {

					$_SESSION['msg']="Check up completed";

					$colorcode = "green";

				}

				else{

					$msg="Please try again later.";

					$colorcode = "red";

				}

                 

		  }
		 

?>

<!DOCTYPE html>

<html lang="en">

	<head>

		<title>Doctor | Appointment History</title>

		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">

		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">

		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">

		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">

		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">

		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">

		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">

		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">

		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">

		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">

		<link rel="stylesheet" href="assets/css/styles.css">

		<link rel="stylesheet" href="assets/css/plugins.css">

		<link rel="stylesheet" href="assets/css/themes/theme-1.css?v=<?php echo time(); ?>" id="skin_color" />

	</head>

	<body>

		<div id="app">		

<?php include('include/sidebar.php');?>

			<div class="app-content">

				



					<?php include('include/header.php');?>

				<!-- end: TOP NAVBAR -->

				<div class="main-content" >

					<div class="wrap-content container" id="container">

						<!-- start: PAGE TITLE -->

						<section id="page-title">

							<div class="row">

								<div class="col-sm-8">

									<h1 class="mainTitle">Doctor  | Appointment History</h1>

																	</div>

								<ol class="breadcrumb">

									<li>

										<span>Doctor </span>

									</li>

									<li class="active">

										<span>Appointment History</span>

									</li>

								</ol>

							</div>

						</section>

						<!-- end: PAGE TITLE -->

						<!-- start: BASIC EXAMPLE -->

						<div class="container-fluid container-fullw bg-white">

						



									<div class="row">

								<div class="col-md-12">

									

									<p style="color:<?php echo $colorcode ?>;"><?php echo htmlentities($_SESSION['msg']);?>

								<?php echo htmlentities($_SESSION['msg']="");?></p>	

									<table class="table table-hover" id="sample-table-1">

										<thead>

											<tr>

												<th class="center">#</th>

												<th class="hidden-xs">Patient  Name</th>

												<th>Specialization</th>

												<th>Consultancy Fee</th>

												<th>Appointment Date / Time </th>

												<th>Appointment Creation Date  </th>

												<th>Current Status</th>

												<th>Action</th>

												

											</tr>

										</thead>

										<tbody>

<?php

$sql=mysqli_query($con,"select *  from appointment where doctorId = '".$_SESSION['id']."'");

$cnt=1;

while($row=mysqli_fetch_array($sql))

{

?>



											<tr>

												<td class="center"><?php echo $cnt;?>.</td>

												<td class="hidden-xs"><?php echo $row['fullName'];?></td>

												<td><?php echo $row['doctorSpecialization'];?></td>

												<td><?php echo $row['consultancyFees'];?></td>

												<td><?php echo $row['appointmentDate'];?> / <?php echo

												 $row['appointmentTime'];?>

												</td>

												<td><?php echo $row['postingDate'];?></td>

												<td>

<?php if(($row['userStatus']==1) && ($row['doctorStatus']==1)&& ($row['checkUpStatus']==0)) 

{

	echo "Active";

}

if(($row['userStatus']==0) && ($row['doctorStatus']==1) && ($row['checkUpStatus']==0))  

{

	echo "Canceled by Patient";

}



if(($row['userStatus']==1) && ($row['doctorStatus']==0) && ($row['checkUpStatus']==0))  

{

	echo "Canceled by you";

}
if($row['checkUpStatus']==1)

{

	echo "Check up completed";

}







												?></td>

												<td >

												<div class="visible-md visible-lg hidden-sm hidden-xs">

							<?php if(($row['userStatus']==1) && ($row['doctorStatus']==1) && ($row['checkUpStatus']==0))  

{ ?>



													

	<a align="center" href="appointment-history.php?id=<?php echo $row['id']?>&cancel=update" onClick="return confirm('Are you sure you want to cancel this appointment ?')"class="btn btn-transparent btn-xs tooltips" title="Cancel Appointment" tooltip-placement="top" tooltip="Remove">Cancel</a>
	
	        <p style="padding-left: 20px; margin-bottom: 1px;">or<p>
	
		<a align="center" href="appointment-history.php?id=<?php echo $row['id']?>&completed=update" onClick="return confirm('Are you sure you want to set this appointment to completed?')"class="btn btn-transparent btn-xs tooltips" title="Check up completed" tooltip-placement="top" tooltip="Complete">Completed</a>

	<?php
	    } else if($row['checkUpStatus']==1){

            echo "Completed"; 
         }
       else{

	              	echo "Canceled";

		        } 
	?>

												</div>

												</td>

											</tr>

											

											<?php 

$cnt=$cnt+1;

											 }?>

											

											

										</tbody>

									</table>

								</div>

							</div>

								</div>

						

						<!-- end: BASIC EXAMPLE -->

						<!-- end: SELECT BOXES -->

						

					</div>

				</div>

			</div>

		</div>

		<!-- start: MAIN JAVASCRIPTS -->

		<script src="vendor/jquery/jquery.min.js"></script>

		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>

		<script src="vendor/modernizr/modernizr.js"></script>

		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>

		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>

		<script src="vendor/switchery/switchery.min.js"></script>

		<!-- end: MAIN JAVASCRIPTS -->

		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->

		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>

		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>

		<script src="vendor/autosize/autosize.min.js"></script>

		<script src="vendor/selectFx/classie.js"></script>

		<script src="vendor/selectFx/selectFx.js"></script>

		<script src="vendor/select2/select2.min.js"></script>

		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>

		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->

		<!-- start: CLIP-TWO JAVASCRIPTS -->

		<script src="assets/js/main.js"></script>

		<!-- start: JavaScript Event Handlers for this page -->

		<script src="assets/js/form-elements.js"></script>

		<script>

			jQuery(document).ready(function() {

				Main.init();

				FormElements.init();

			});

		</script>

		<!-- end: JavaScript Event Handlers for this page -->

		<!-- end: CLIP-TWO JAVASCRIPTS -->

	</body>

</html>

