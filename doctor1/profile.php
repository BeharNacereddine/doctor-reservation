<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['damsid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {
    $did=$_SESSION['damsid'];
    $name=$_POST['fname'];
  $mobno=$_POST['mobilenumber'];
  $email=$_POST['email'];
  $sid=$_POST['specializationid'];
  $address=$_POST['address'];
  $start_time = $_POST["start_time"];
    $end_time = $_POST["end_time"];
    $sql="UPDATE tbldoctor SET FullName=:name, MobileNumber=:mobilenumber, Email=:email, Specialization=:sid, Start_Time=:start_time, End_Time=:end_time, address=:address WHERE ID=:did";
    $query = $dbh->prepare($sql);
     $query->bindParam(':name',$name,PDO::PARAM_STR);
     $query->bindParam(':email',$email,PDO::PARAM_STR);
     $query->bindParam(':mobilenumber',$mobno,PDO::PARAM_STR);
     $query->bindParam(':sid',$sid,PDO::PARAM_STR);
     $query->bindParam(':did',$did,PDO::PARAM_STR);
     $query->bindParam(':address',$address,PDO::PARAM_STR);
     $query->bindParam(':start_time',$start_time,PDO::PARAM_STR);
     $query->bindParam(':end_time',$end_time,PDO::PARAM_STR);
$query->execute();

        echo '<script>alert("Profile has been updated")</script>';
     

  }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  
  <title>Doctor Profile</title>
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


<!-- APP MAIN ==========-->
<main id="app-main" class="app-main">
  <div class="wrap">
  <section class="app-content">
    <div class="row">
     
      <div class="col-md-12">
        <div class="widget">
          <header class="widget-header">
            <h3 class="widget-title">Doctor Profile</h3>
          </header><!-- .widget-header -->
          <hr class="widget-separator">
          <div class="widget-body">
            <?php
$did=$_SESSION['damsid'];
$sql="SELECT tbldoctor.*,tblspecialization.ID as sid,tblspecialization.Specialization as sssp from  tbldoctor join tblspecialization on tblspecialization.ID=tbldoctor.Specialization where tbldoctor.ID=:did";
$query = $dbh -> prepare($sql);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
            <form class="form-horizontal" method="post">
              <div class="form-group">
                <label for="exampleTextInput1" class="col-sm-3 control-label">Employee ID:</label>
                <div class="col-sm-9">
                  <input id="fname" type="text" class="form-control" placeholder="Full Name" name="fname" required="true" value="<?php  echo $row->FullName;?>">
                </div>
              </div>
              
             
              <div class="form-group">
                <label for="email2" class="col-sm-3 control-label">Email:</label>
                <div class="col-sm-9">
                  <input type="email" class="form-control" id="email" name="email" value="<?php  echo $row->Email;?>" required='true'>
                </div>
              </div>
               <div class="form-group">
                <label for="email2" class="col-sm-3 control-label">Contact Number:</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="email2" name="mobilenumber" value="<?php  echo $row->MobileNumber;?>" required='true' maxlength='10'>
                </div>
              </div>
              <div class="form-group">
                <label for="email2" class="col-sm-3 control-label">Specialization:</label>
                <div class="col-sm-9">
                  <select class="form-control" name="specializationid">
        <option value="<?php  echo htmlentities($row->ID);?>"><?php  echo htmlentities($row->sssp);?></option>
        <?php
$sql1="SELECT * from tblspecialization";
$query1 = $dbh -> prepare($sql1);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query1->rowCount() > 0)
{
foreach($results1 as $row1)
{               ?>
        <option value="<?php  echo htmlentities($row1->ID);?>"><?php  echo htmlentities($row1->Specialization);?></option><?php $cnt=$cnt+1;}} ?> 
      </select>
                </div>
              </div>
              <div class="form-group">
                <label for="exampleTextInput1" class="col-sm-3 control-label">Address:</label>
                <div class="col-sm-9">
                  <input id="address" type="text" class="form-control" placeholder="bouira" name="address" required="true" value="<?php  echo $row->address;?>">
                </div>
              </div>

         

              <div class="form-group">
        <label for="email2" class="col-sm-3 control-label">Start Time:</label>
        <div class="col-sm-9">
        <input type="time" id="start_time" name="start_time" class="form-control" value="<?php  echo $row->start_time;?>" required='true'>
</div>
    </div>
    <div class="form-group">
        <label for="email2" class="col-sm-3 control-label">End Time:</label>
        <div class="col-sm-9">
        <input type="time" id="end_time" name="end_time" class="form-control" value="<?php  echo $row->end_time;?>" required='true'>
</div>
    </div>
              <div class="form-group" >
                <label for="email2" class="col-sm-3 control-label">Regsitration Date:</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="email2" name="" value="<?php  echo $row->CreationDate;?>" readonly="true">
                </div>
              </div>
             <?php $cnt=$cnt+1;}} ?>
              <div class="row">
                <div class="col-sm-9 col-sm-offset-3">
                  <button type="submit" class="btn btn-success" name="submit">Update</button>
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