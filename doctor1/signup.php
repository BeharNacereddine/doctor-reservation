<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if(isset($_POST['submit']))
  {
    $fname=$_POST['fname'];
    $mobno=$_POST['mobno'];
    $email=$_POST['email'];
    $sid=$_POST['specializationid'];
    $start_time = $_POST["start_time"];
    $end_time = $_POST["end_time"];
    $password=md5($_POST['password']);
    $ret="select Email from tbldoctor where Email=:email";
    $query= $dbh -> prepare($ret);
    $query-> bindParam(':email', $email, PDO::PARAM_STR);
    $query-> execute();
    $results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() == 0)
{
    $sql="Insert Into tbldoctor(FullName,MobileNumber,Email,Specialization,Start_Time,End_Time,Password)Values(:fname,:mobno,:email,:sid,:start_time,:end_time,:password)";
$query = $dbh->prepare($sql);
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':mobno',$mobno,PDO::PARAM_INT);
$query->bindParam(':sid',$sid,PDO::PARAM_INT);
$query->bindParam(':start_time',$start_time,PDO::PARAM_STR);
$query->bindParam(':end_time',$end_time,PDO::PARAM_STR);
$query->bindParam(':password',$password,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{

    echo "<script>alert('You have signup  Successfully');</script>";
    // Redirect to login page
    header("Location: login.php");
    exit(); // Stop further execution
    }
    else
    {
    
    echo "<script>alert('Something went wrong.Please try again');</script>";
    }
    }
     else
    {
    
    echo "<script>alert('Email-id already exist. Please try again');</script>";
    }
    }
    
    
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
	
	<title>Login Page</title>
	<style>
	body {
    background: url('../Docimg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Roboto', Arial, sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.simple-page {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 100%;
}

.simple-page-form {
    background-color: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    max-width: 400px;
    width: 100%;
    animation: fadeIn 0.5s ease-in-out;
}

.form-title {
    margin-bottom: 30px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    color: #333;
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    width: 100%;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    box-sizing: border-box;
}

.btn {
    display: inline-block;
    padding: 15px 20px;
    border: none;
    border-radius: 5px;
    color: #fff;
    background-color: #007bff;
    font-size: 16px;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.3s;
    width: 100%;
}

.btn-primary {
    background-color: #007bff;
}

.btn:hover {
    background-color: #0056b3;
}

a {
    color: #007bff;
    text-decoration: none;
    font-size: 16px;
    margin-top: 20px;
    display: block;
    text-align: center;
}

a:hover {
    text-decoration: underline;
}

.simple-page-footer {
    margin-top: 30px;
    text-align: center;
}

#back-to-home {
    position: absolute;
    top: 20px;
    left: 20px;
}

#back-to-home .btn {
    padding: 8px 16px;
    border: 2px solid #007bff;
    border-radius: 5px;
    color: #007bff;
    background-color: transparent;
    font-size: 18px;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.3s ease-in-out;
}

#back-to-home .btn:hover {
    background-color: #007bff;
    color: #fff;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

	</style>	


</head>
<body class="simple-page">
	<div id="back-to-home">
		<a href="../index.php" class="btn btn-outline btn-default">Home</i></a>
	</div>
		<div class="simple-page-form animated flipInY" id="login-form">
	<h4 class="form-title m-b-xl text-center">Sign Up With Your Account</h4>
	<form action="" method="post">
		<div class="form-group">
			<input id="fname" type="text" class="form-control" placeholder="Full Name" name="fname" required="true">
		</div>

		<div class="form-group">
			<input id="email" type="email" class="form-control" placeholder="Email" name="email" required="true">
		</div>
		<div class="form-group">
			<input id="mobno" type="text" class="form-control" placeholder="Mobile" name="mobno" maxlength="10" pattern="[0-9]+" required="true">
		</div>
		<div class="form-group">
			<select class="form-control" name="specializationid">
				<option value="">Choose Specialization</option>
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
			
			<div class="form-group">
    <div class="col-lg-6 col-12">
        <label for="start_time">Start Time:</label>
        <input type="time" id="start_time" name="start_time" class="form-control" required>
    </div>
    <div class="col-lg-6 col-12">
        <label for="end_time">End Time:</label>
        <input type="time" id="end_time" name="end_time" class="form-control" required>
    </div>
</div>

		<div class="form-group">
			<input id="password" type="password" class="form-control" placeholder="Password" name="password" required="true">
		</div>

		<input type="submit" class="btn btn-primary" value="Register" name="submit">
	</form>
</div><!-- #login-form -->

<div class="simple-page-footer">
	<p>
		<small>Do you have an account ?</small>
		<a href="login.php">SIGN IN</a>
	</p>
</div>


	</div><!-- .simple-page-wrap -->
</body>
</html>