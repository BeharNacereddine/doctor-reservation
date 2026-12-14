<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
error_reporting(0);
if (strlen($_SESSION['damsid']==0)) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit']))
{
$eid=$_SESSION['damsid'];
$cpassword=md5($_POST['currentpassword']);
$newpassword=md5($_POST['newpassword']);
$sql ="SELECT ID FROM tbldoctor WHERE ID=:eid and Password=:cpassword";
$query= $dbh -> prepare($sql);
$query-> bindParam(':eid', $eid, PDO::PARAM_STR);
$query-> bindParam(':cpassword', $cpassword, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);

if($query -> rowCount() > 0)
{
$con="update tbldoctor set Password=:newpassword where ID=:eid";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':eid', $eid, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();

echo '<script>alert("Your password successully changed")</script>';
} else {
echo '<script>alert("Your current password is wrong")</script>';

}



}

  
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  
  <title>Change Password</title>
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

/* Form styles */
.form-group {
    margin-bottom: 20px;
}

.form-horizontal label {
    font-weight: bold;
}

.form-horizontal .form-control {
    width: 70%;
}

.form-horizontal .btn {
    padding: 12px 30px;
    font-size: 16px;
}

/* Optional: Adjust the styles for form inputs */
.form-control {
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 10px;
}

/* Optional: Style the submit button */
.btn-success {
    background-color: #5cb85c;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn-success:hover {
    background-color: #4cae4c;
}
/* Form styles */
.form-group {
    margin-bottom: 20px;
    display: flex;
    align-items: center; /* Align items vertically */
}

.form-group label {
    flex: 1; /* Make labels take up 1/3 of the space */
}

.form-group .col-sm-9 {
    flex: 2; /* Make input fields take up 2/3 of the space */
}

.form-group .btn {
    flex: 1; /* Make the button take up 1/3 of the space */
    margin-left: auto; /* Push the button to the right */
}
h3 {
  text-align: left;
}
.widget-header {
  width: 85%;
}
	</style>
  <script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
}   

</script>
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
   				<a href="#">Appointment</a>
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
</header>

<!-- APP MAIN ==========-->
<main id="app-main" class="app-main">
  <div class="wrap">
  <section class="app-content">
    <div class="row">
     
      <div class="col-md-12">
        <div class="widget">
          <header class="widget-header">
            <h3 class="widget-title">Change Password</h3>
          </header><!-- .widget-header -->
          <hr class="widget-separator">
          <div class="widget-body">
            
            <form class="form-horizontal" onsubmit="return checkpass();" name="changepassword" method="post">
              <div class="form-group">
                <label for="exampleTextInput1" class="col-sm-3 control-label">Current Password:</label>
                <div class="col-sm-9">
                  <input type="password" class="form-control" name="currentpassword" id="currentpassword"required='true'>
                </div>
              </div>
              <div class="form-group">
                <label for="email2" class="col-sm-3 control-label">New Password:</label>
                <div class="col-sm-9">
                  <input type="password" class="form-control" name="newpassword"  class="form-control" required="true">
                </div>
              </div>
              <div class="form-group">
                <label for="email2" class="col-sm-3 control-label">Confirm Password:</label>
                <div class="col-sm-9">
                  <input type="password" class="form-control"  name="confirmpassword" id="confirmpassword"  required='true'>
                </div>
              </div>
               
            
              <div class="row">
                <div class="col-sm-9 col-sm-offset-3">
                  <button type="submit" class="btn btn-success" name="submit">Change</button>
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