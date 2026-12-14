<?php
session_start();
//error_reporting(0);
include('doctor1/includes/dbconnection.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor List</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
                background: url('Docimg.jpg') no-repeat center center fixed;
                background-size: cover;
                font-family: 'Roboto', Arial, sans-serif;
                color: #333;
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            .container {
                width: 90%;
                margin: 20px auto;
                padding: 20px;
                background-color: rgba(255, 255, 255, 0.8);
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            h1 {
                text-align: center;
                margin-bottom: 20px;
                color: #0077b6;
            }

            .doctor {
                margin-bottom: 20px;
                padding: 20px;
                background-color: #f9f9f9;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                transition: box-shadow 0.3s ease;
            }

            .doctor:hover {
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }

            .doctor h2 {
                margin-top: 0;
                color: #333;
            }

            .doctor p {
                margin: 5px 0;
                color: #666;
            }

            .button {
                display: inline-block;
                padding: 10px 20px;
                background-color: #0077b6;
                color: #fff;
                text-decoration: none;
                border-radius: 4px;
                transition: background-color 0.3s ease;
            }

            .button:hover {
                background-color: #005691;
            }

            .navbar {
                background-color: #0077b6;
                color: white;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 16px 24px;
            }

            .nav-links a,
            .auth-links a {
                color: white;
                text-decoration: none;
                padding: 8px 16px;
                border-radius: 4px;
                transition: background-color 0.3s;
            }

            .nav-links a:hover,
            .auth-links a:hover {
                background-color: #005a8e;
            }

            .auth-links a {
                margin-left: 16px;
            }

            .booking-form {
                max-width: 70%;
                margin: 40px auto;
                padding: 20px;
                background-color: rgba(255, 255, 255, 0.8);
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            .booking-form h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #0077b6;
            }

            .booking-form input[type="text"] {
                width: 97%;
                padding: 10px;
                margin-bottom: 10px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }

            .booking-form button {
                width: 100%;
                padding: 10px;
                background-color: #0077b6;
                color: #fff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }

            .booking-form button:hover {
                background-color: #005691;
            }

            .widget-body {
                width: 90%;
                margin: 20px auto;
                padding: 20px;
            }

            .table-custom {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            .table-custom th,
            .table-custom td {
                padding: 10px;
                border: 1px solid #ccc;
                text-align: left;
            }

            .table-custom th {
                background-color: #0077b6;
                color: #fff;
            }

    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="doctors.php">Explore Doctors</a>
                <a href="about.html">About</a>
            </div>
            <div class="auth-links">
                <a href="book_appointment.php">Booking</a>
                <a href="doctor1/login.php">Doctor</a>
                
            </div>
        </nav>
    </header>

<div class="row">                    
    <div class="col-lg-12 col-12 mx-auto">
        <div class="booking-form">                      
            <h2 class="text-center mb-lg-3 mb-2">Search Doctor Name/speciality/Address</h2>                  
            <form role="form" method="post">
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <input id="searchdata" type="text" name="searchdata" required="true" class="form-control" placeholder="Doctor Name/speciality">
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mx-auto">
                        <button type="submit" class="form-control" name="search" id="submit-button">Check</button>
                    </div>
                </div>
            </form>
            </div>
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
                                    <th>Name</th>
                                    <th>speciality</th>
                                    <th>Mobile Number</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                   
                                    
                                </tr>

                                
                            </thead>
                        
                            <tbody>
              <?php
         
$sql = "SELECT tbldoctor.*, tblspecialization.Specialization 
    FROM tbldoctor 
    LEFT JOIN tblspecialization ON tbldoctor.Specialization = tblspecialization.ID 
    WHERE tbldoctor.FullName LIKE '$sdata%' OR tblspecialization.Specialization LIKE '$sdata%' OR  tbldoctor.address LIKE '$sdata%'";


$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                <tr>
                                    <td><?php echo htmlentities($cnt);?></td>
                                    <td><?php  echo htmlentities($row->FullName);?></td>
                                    <td><?php  echo htmlentities($row->Specialization);?></td>
                                    <td><?php  echo htmlentities($row->MobileNumber);?></td>
                                    <td><?php  echo htmlentities($row->Email);?></td>
                                    <td><?php  echo htmlentities($row->address);?></td>
                                    <td><?php  echo htmlentities($row->start_time);?></td>
                                    <td><?php  echo htmlentities($row->end_time);?></td>
                                    
                               
              
              <?php } ?>
              
                                    
                                </tr>
                                
                                
                            </tbody>
                            
         
            <?php 
$cnt=$cnt+1;
} } else { ?>
>
<?php }?>
                        </table>
                    </div>

                </div>
    <div class="container">
        <h1>Doctor List</h1>
        <?php
        // Database connection parameters
        $servername = "localhost"; // Change this if your MySQL server is hosted elsewhere
        $username = "root"; // Replace with your MySQL username
        $password = ""; // Replace with your MySQL password
        $database = "damsmsdb"; // Replace with your database name

        // Create connection
        $conn = new mysqli($servername, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // SQL query to fetch data from tbldoctor
        $sql = "SELECT d.*, s.Specialization FROM tbldoctor AS d
        INNER JOIN tblspecialization AS s ON d.Specialization = s.ID";

        $result = $conn->query($sql);

        // Check if any records are returned
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                // Output doctor information
                echo "<div class='doctor'>";
                echo "<h2>" . $row["FullName"] . "</h2>";
                echo "<p><strong>Mobile Number:</strong> " . $row["MobileNumber"] . "</p>";
                echo "<p><strong>Email:</strong> " . $row["Email"] . "</p>";
                echo "<p><strong>Specialty:</strong> " . $row["Specialization"] . "</p>";
                echo "<p><strong>Start Time:</strong> " . $row["start_time"] . "</p>";
                echo "<p><strong>End Time:</strong> " . $row["end_time"] . "</p>";
                echo "<p><strong>Address:</strong> " . $row["address"] . "</p>";
                echo "<a href='reviews/index.php?doctor_id=" . $row["ID"] . "' class='button'>Reviews</a>";
                
                echo "</div>";
            }
        } else {
            echo "<p>No doctors found.</p>";
            
        }
       

        // Close connection
        $conn->close();
        
        ?>
        
    </div>
</body>
</html>
