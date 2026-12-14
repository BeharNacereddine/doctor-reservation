<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['damsid']==0)) {
  header('location:logout.php');
  } else{



  ?>
<!DOCTYPE html>
<html lang="en">
<head>
	
	<title>Search Appointment Detail</title>
	<style>
   	/* Reset styles */
   	* {
   		box-sizing: border-box;
   		margin: 0;
   		padding: 0;
   	}

   	/* Basic styles */
   	body {
   		font-family: 'Open Sans', sans-serif;
   		background-color: #f4f4f4;
   		color: #333;
   		line-height: 1.6;
   	}

   	.wrap {
   		max-width: 1200px;
   		margin: 0 auto;
   		padding: 20px;
   	}

   	/* Header */
   	header {
   		background-color: #333;
   		color: #fff;
   		padding: 10px;
   		text-align: right;
   	}

   	header ul {
   		list-style-type: none;
   		display: inline-flex;
   	}

   	header ul li {
   		margin-left: 20px;
   	}

   	header ul li a {
   		color: #fff;
   		text-decoration: none;
   	}

   	/* Sidebar */
   	.sidebar {
   		background-color: #f1f1f1;
   		padding: 20px;
   		float: left;
   		width: 20%;
   	}

   	.sidebar ul {
   		list-style-type: none;
   	}

   	.sidebar ul li a {
   		color: #333;
   		text-decoration: none;
   		display: block;
   		padding: 10px;
   		transition: background-color 0.3s ease;
   	}

   	.sidebar ul li a:hover {
   		background-color: #ddd;
   	}

   	/* Main content */
   	.main-content {
   		float: left;
   		width: 80%;
   		padding: 20px;
   	}

   	/* Stats widgets */
   	.stats-widget {
   		background-color: #fff;
   		border-radius: 5px;
   		box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
   		margin-bottom: 20px;
   		padding: 20px;
   		display: flex;
   		align-items: center;
   		justify-content: space-between;
   	}

   	.stats-widget .widget-body {
   		display: flex;
   		align-items: center;
   	}

   	.stats-widget .widget-title {
   		font-size: 24px;
   		margin-right: 20px;
   	}

   	.stats-widget .text-color {
   		color: #999;
   	}

   	.stats-widget .big-icon {
   		font-size: 36px;
   		color: #ccc;
   	}

   	.stats-widget .widget-footer {
   		padding: 10px;
   		color: #fff;
   		border-radius: 5px;
   		display: flex;
   		align-items: center;
   		justify-content: space-between;
   	}

   	.stats-widget .widget-footer a {
   		color: #fff;
   		text-decoration: none;
   	}

   	.stats-widget .small-chart {
   		font-size: 16px;
   	}

   	.bg-warning {
   		background-color: #f0ad4e;
   	}

   	.bg-success {
   		background-color: #5cb85c;
   	}

   	.bg-danger {
   		background-color: #d9534f;
   	}

   	.bg-primary {
   		background-color: #337ab7;
   	}

   	/* Clearfix */
   	.clearfix::after {
   		content: "";
   		clear: both;
   		display: table;
   	}

   	/* Responsiveness */
   	@media (max-width: 768px) {
   		.sidebar, .main-content {
   			width: 100%;
   		}
   	}
	   #searchdata {
            font-size: 18px; /* Increase font size */
            padding: 10px; /* Increase padding for better visual appearance */
            width: 70%; /* Optionally, adjust width to fill its container */
        }
		#submit {
    font-size: 18px; /* Increase font size */
    padding: 12px 20px; /* Increase padding for better visual appearance */
    height: auto; /* Set height to auto for better scaling */
}

	</style>
</head>
	
<body>
<header>
   	<ul>
   		<li><a href="dashboard.php">Home</a></li>
   		<li><a href="profile.php">Profile</a></li>
   		<li><a href="change-password.php">Settings</a></li>
   		<li><a href="logout.php">Logout</a></li>
   	</ul>
   </header>

   <div class="wrap clearfix">
   	<div class="sidebar">
   		<ul>
   			<li><a href="dashboard.php">Dashboard</a></li>
   			<li>
   				<ul>
   					<li><a href="new-appointment.php">New Appointment</a></li>
   					<li><a href="approved-appointment.php">Approved Appointment</a></li>
   					<li><a href="cancelled-appointment.php">Cancelled Appointment</a></li>
   					<li><a href="all-appointment.php">All Appointment</a></li>
   				</ul>
   			</li>
   			<li><a href="search.php">Search</a></li>
   			<li><a href="appointment-bwdates.php">Report</a></li>
   		</ul>
   	</div>

<!-- APP MAIN ==========-->
<main id="app-main" class="app-main">
  <div class="wrap">
	<section class="app-content">
		<div class="row">
			<!-- DOM dataTable -->
			<div class="col-md-12">
				<div class="widget">
					<header class="widget-header">
						<form id="basic-form" method="post">
                                <div class="form-group">
                                    <label>Search by Appointment No./Name/Mobile No.</label>
                                    <input id="searchdata" type="text" name="searchdata" required="true" class="form-control" placeholder="Appointment No./Name/Mobile No."></div>
                                
                                <br>
                                <button type="submit" class="btn btn-primary" name="search" id="submit">Search</button>
                            </form>
					</header><!-- .widget-header -->
					 <?php
if(isset($_POST['search']))
{ 

$sdata=$_POST['searchdata'];
  ?>
  <h4 align="center">Result against "<?php echo $sdata;?>" keyword </h4>
					
					<div class="widget-body">
						<div class="table-responsive">
							<table class="table table-bordered table-hover js-basic-example dataTable table-custom">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Appointment Number</th>
										<th>Patient Name</th>
										<th>Mobile Number</th>
										<th>Email</th>
									<th>Status</th>
										<th>Action</th>
										
									</tr>
								</thead>
							
								<tbody>
                  <?php
              $docid=$_SESSION['damsid'];
$sql="SELECT * from tblappointment where AppointmentNumber like '$sdata%' || Name like '$sdata%' || MobileNumber like '$sdata%' && Doctor=:docid";
$query = $dbh -> prepare($sql);
$query-> bindParam(':docid', $docid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
									<tr>
										<td><?php echo htmlentities($cnt);?></td>
										<td><?php  echo htmlentities($row->AppointmentNumber);?></td>
										<td><?php  echo htmlentities($row->Name);?></td>
										<td><?php  echo htmlentities($row->MobileNumber);?></td>
										<td><?php  echo htmlentities($row->Email);?></td>
                                        <?php if($row->Status==""){ ?>

                     <td><?php echo "Not Updated Yet"; ?></td>
<?php } else { ?>                  <td><?php  echo htmlentities($row->Status);?>
                  </td>
                  <?php } ?>             
                 
										<td><a href="view-appointment-detail.php?editid=<?php echo htmlentities ($row->ID);?>&&aptid=<?php echo htmlentities ($row->AppointmentNumber);?>" class="btn btn-primary">View</a></td>
										
									</tr>
								
	
								</tbody>
                  <tfoot>
                  <tr>
                  <th>S.No</th>
										<th>Appointment Number</th>
										<th>Patient Name</th>
										<th>Mobile Number</th>
										<th>Email</th>
										<th>Status</th>
										<th>Action</th>
                  </tr>
                </tfoot>
                <?php 
$cnt=$cnt+1;
} } else { ?>
  <tr>
    <td colspan="8"> No record found against this search</td>

  </tr>
  <?php } }?>
							</table>
						</div>
					</div><!-- .widget-body -->
				</div><!-- .widget -->
			</div><!-- END column -->
			
			
		</div><!-- .row -->
	</section><!-- .app-content -->
</div><!-- .wrap -->
 
</body>
</html>
<?php }  ?>