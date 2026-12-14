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
  
  <title>Appointment Between Dates Report</title>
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
    /* Form styles */
.form-horizontal .form-group {
    margin-bottom: 20px; /* Add some spacing between form elements */
}

.form-horizontal label {
    font-weight: bold; /* Make labels bold */
}

.form-horizontal .form-control {
    width: 70%; /* Make inputs fill the width of their container */
}

.form-horizontal .btn {
    padding: 10px 20px; /* Add some padding to the button */
    font-size: 16px; /* Increase font size for better readability */
}

/* Optional: Add some margin to the button for better spacing */
.form-horizontal .btn {
    margin-top: 20px;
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
     
      <div class="col-md-12">
        <div class="widget">
          <header class="widget-header">
            <h3 class="widget-title">Between Dates Report of Appointments</h3>
          </header><!-- .widget-header -->
          <hr class="widget-separator">
          <div class="widget-body">
           
            <form class="form-horizontal" method="post" name="bwdatesreport" action="appointment-bwdates-reports-details.php">
              <div class="form-group">
                <label for="exampleTextInput1" class="col-sm-3 control-label">From Date:</label>
                <div class="col-sm-9">
                  <input type="date" class="form-control" id="fromdate" name="fromdate" value="" required='true'>
                </div>
              </div>
              <div class="form-group">
                <label for="email2" class="col-sm-3 control-label">To Date:</label>
                <div class="col-sm-9">
                  <input type="date" class="form-control" id="todate" name="todate" value="" required='true'>
                </div>
              </div>
         
              <div class="row">
                <div class="col-sm-9 col-sm-offset-3">
                  <button type="submit" class="btn btn-success" name="submit">Submit</button>
                </div>
              </div>
            </form>
          </div><!-- .widget-body -->
        </div><!-- .widget -->
      </div><!-- END column -->

    </div><!-- .row -->
  </section><!-- #dash-content -->
</div><!-- .wrap -->

</body>
</html>
<?php }  ?>