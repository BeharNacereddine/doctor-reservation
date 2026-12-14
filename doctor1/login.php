<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])) 
  {
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $sql ="SELECT ID,Email FROM tbldoctor WHERE Email=:email and Password=:password";
    $query=$dbh->prepare($sql);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['damsid']=$result->ID;
$_SESSION['damsemailid']=$result->Email;

}
$_SESSION['login']=$_POST['email'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
}
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
/* Global Styles */
body {
    background: url('../Docimg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Roboto', Arial, sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center; /* Center content horizontally */
    justify-content: center; /* Center content vertically */
    height: 100vh; /* Ensure full viewport height */
}

/* Navigation */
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

/* Form Styles */
.form-title {
    text-align: center;
    color: #333;
    margin-bottom: 30px; /* Adjust spacing */
}

form {
    max-width: 400px;
    width: 80%; /* Adjust width as needed */
    background-color: rgba(255, 255, 255, 0.8); /* Reduce opacity for more transparency */
    padding: 30px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 3px;
    box-sizing: border-box;
}

/* Button Styles */
.btn {
    display: block;
    width: 100%;
    padding: 10px 20px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    font-size: 16px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    transition: background-color 0.3s;
}

.btn:hover {
    background-color: #0056b3;
}

/* Links */
a {
    display: block;
    text-align: center;
    color: #007bff;
    text-decoration: none;
    margin-top: 20px;
}

a:hover {
    text-decoration: underline;
}


    </style>
</head>
<body>
    <div id="back-to-home">
        <a href="../index.php" class="btn btn-outline btn-default">Home</a>
    </div>
   
    <form method="post" name="login">
         <h4 class="form-title m-b-xl">Sign In With Your Account</h4>
        <div class="form-group">
            <input type="text" class="form-control" placeholder="Enter Registered Email ID" required="true" name="email">
        </div>
        <div class="form-group">
            <input type="password" class="form-control" placeholder="Password" name="password" required="true">
        </div>
        <input type="submit" class="btn" name="login" value="Sign IN">
    </form>
  
    <a href="signup.php">Signup/Registration</a>
</body>
</html>
