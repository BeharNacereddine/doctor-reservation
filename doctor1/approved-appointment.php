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
	
	<title>Approved Appointment Detail</title>
	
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

/* Table styles */
.table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
}

.table th,
.table td {
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.table th {
    background-color: #f2f2f2;
}

/* Table hover effect */
.table tbody tr:hover {
    background-color: #f5f5f5;
}

/* Table responsive */
.table-responsive {
    overflow-x: auto;
}

/* Button styles */
.btn {
    display: inline-block;
    padding: 8px 16px;
    text-align: center;
    text-decoration: none;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #0056b3;
}

/* Widget styles */
.widget {
    margin-bottom: 20px;
}

.widget-header {
    margin-bottom: 10px;
}

.widget-title {
    font-size: 20px;
    margin-bottom: 5px;
}

.widget-separator {
    border-top: 1px solid #ddd;
    margin-bottom: 10px;
}

	</style>
</head>
	
<body class="menubar-left menubar-unfold menubar-light theme-primary">
<!--============= start main area -->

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
						<h4 class="widget-title">Approved Appointment</h4>
					</header><!-- .widget-header -->
					<hr class="widget-separator">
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
$sql="SELECT * from  tblappointment where Status='Approved' && Doctor=:docid";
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
								 <?php $cnt=$cnt+1;}} ?> 
	
								</tbody>
                 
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