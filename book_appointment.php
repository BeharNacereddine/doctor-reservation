<?php
//start  from here to 
session_start();
//error_reporting(0);
include('doctor1/includes/dbconnection.php');

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $mobnum = $_POST['phone'];
    $email = $_POST['email'];
    $appdate = $_POST['date'];
    $aaptime = $_POST['time'];
    $specialization = $_POST['specialization'];
    $doctorlist = $_POST['doctorlist'];
    $message = $_POST['message'];
    $aptnumber = mt_rand(100000000, 999999999);
    $cdate = date('Y-m-d');
    $ctime = date('H:i:s'); // Current time

    if ($appdate < $cdate || ($appdate == $cdate && $aaptime <= $ctime)) {
        echo '<script>alert("Appointment date and time must be greater than current date and time")</script>';
    } else {
        // Check if the selected time slot is available
        $sql = "SELECT * FROM tblappointment WHERE Doctor = :doctorlist AND AppointmentDate = :appdate AND AppointmentTime = :aaptime";
        $query = $dbh->prepare($sql);
        $query->bindParam(':doctorlist', $doctorlist, PDO::PARAM_STR);
        $query->bindParam(':appdate', $appdate, PDO::PARAM_STR);
        $query->bindParam(':aaptime', $aaptime, PDO::PARAM_STR);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            // Appointment already exists for the selected time slot
            echo '<script>alert("This time slot is already booked. Please select another time.")</script>';
        } else {
            // Time slot is available, proceed with appointment booking
            $sql = "INSERT INTO tblappointment (AppointmentNumber, Name, MobileNumber, Email, AppointmentDate, AppointmentTime, Specialization, Doctor, Message) VALUES (:aptnumber, :name, :mobnum, :email, :appdate, :aaptime, :specialization, :doctorlist, :message)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':aptnumber', $aptnumber, PDO::PARAM_STR);
            $query->bindParam(':name', $name, PDO::PARAM_STR);
            $query->bindParam(':mobnum', $mobnum, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':appdate', $appdate, PDO::PARAM_STR);
            $query->bindParam(':aaptime', $aaptime, PDO::PARAM_STR);
            $query->bindParam(':specialization', $specialization, PDO::PARAM_STR);
            $query->bindParam(':doctorlist', $doctorlist, PDO::PARAM_STR);
            $query->bindParam(':message', $message, PDO::PARAM_STR);
            $query->execute();
            $LastInsertId = $dbh->lastInsertId();
            if ($LastInsertId > 0) {
                echo '<script>alert("Your Appointment Request Has Been Sent. We Will Contact You Soon.")</script>';
                echo "<script>window.location.href ='index.php'</script>";
            } else {
                echo '<script>alert("Something Went Wrong. Please try again.")</script>';
            }
        }
    }
}

// Then, execute the SELECT query
$sql = "SELECT start_time, end_time FROM tbldoctor WHERE ID = :ID";
$query = $dbh->prepare($sql);
$query->bindParam(':ID', $ID, PDO::PARAM_INT);
$query->execute();

// Fetch the result
$result = $query->fetch(PDO::FETCH_ASSOC);
if ($result) {
    // Start time and end time retrieved successfully
    $start_time = $result['start_time'];
    $end_time = $result['end_time'];
    // Now $startTime and $endTime contain the start_time and end_time of the doctor with the specified ID
} else {
    // Doctor with the specified ID not found
    // Handle the error as needed
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Reservation</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
     /* Body */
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

        /* Back to Home Button */
        #back-to-home {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        #back-to-home .btn {
            display: inline-block;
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

        /* Container */
        .container {
            max-width: 960px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Booking Form */
        .booking-form {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .booking-form h2 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Input Fields */
        .form-control {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        /* Select */
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="%23444" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M6.4 9.6l3.8 3.8c.2.2.5.2.7 0l3.8-3.8c.2-.2.2-.5 0-.7l-.7-.7c-.2-.2-.5-.2-.7 0l-3 3-3-3c-.2-.2-.5-.2-.7 0l-.7.7c-.2.2-.2.5 0 .7zm0-4l3.8 3.8c.2.2.5.2.7 0l3.8-3.8c.2-.2.2-.5 0-.7l-.7-.7c-.2-.2-.5-.2-.7 0l-3 3-3-3c-.2-.2-.5-.2-.7 0l-.7.7c-.2.2-.2.5 0 .7z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px top 50%;
        }

        /* Textarea */
        textarea.form-control {
            resize: vertical;
        }

        /* Submit Button */
        #submit-button {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
            font-size: 18px;
        }

        #submit-button:hover {
            background-color: #0056b3;
        }

        /* Time Slots */
        .time-slots {
            display: flex;
            justify-content: space-between;
        }

        .time-slots div {
            flex: 1;
            padding: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .time-slots {
                flex-direction: column;
            }
        }

    </style>

     <script>
function getdoctors(val) {
  //  alert(val);
$.ajax({

type: "POST",
url: "get_doctors.php",
data:'sp_id='+val,
success: function(data){
$("#doctorlist").html(data);
}
});
}
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        // Function to fetch start and end time of the selected doctor
        $('#doctorlist').on('change', function(){
            var doctorId = $(this).val(); // Get the selected doctor's ID
            // Make an AJAX request to fetch the start and end time of the selected doctor
            $.ajax({
                type: 'POST',
                url: 'get_doctor_time.php',
                data: {doctorlist: doctorId},
                dataType: 'json',
                success: function(response) {
                    // Extract hour and minute part without seconds
                    var start_time = response.start_time.split(':').slice(0, 2).join(':');
                    var end_time = response.end_time.split(':').slice(0, 2).join(':');
                    // Assign values to global variables
                    st_time = start_time;
                    en_time = end_time;
                    // Populate the text areas with the retrieved start and end time
                    $('#start_time').val(start_time);
                    $('#end_time').val(end_time);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    // You can handle errors here
                }
            });
        });
    });

</script>
</head>
<body>
<div id="back-to-home">
        <a href="index.php" class="btn btn-outline btn-default">Home</a>
    </div>
<section class="section-padding" id="booking">
                <div class="container">
                    <div class="row">
                    
                        <div class="col-lg-8 col-12 mx-auto">
                            <div class="booking-form">
                                
                                <h2 class="text-center mb-lg-3 mb-2">Book an appointment</h2>
                            
                                <form role="form" method="post">
                                    <div class="row">
                                        <div class="col-lg-6 col-12">
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Full name" required='true'>
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <input type="email" name="email" id="email" pattern="[^ @]*@[^ @]*" class="form-control" placeholder="Email address" required='true'>
                                        </div>
                                   
                                        <div class="col-lg-6 col-12">
                                            <input type="telephone" name="phone" id="phone" class="form-control" placeholder="Enter Phone Number" maxlength="10">
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <input type="date" name="date" id="date" value="" class="form-control">
                                            
                                        </div>

                                            
    <div class="col-lg-6 col-12">
<select onChange="getdoctors(this.value);"  name="specialization" id="specialization" class="form-control" required>
<option value="">Select specialization</option>
<!--- Fetching States--->
<?php
$sql="SELECT * FROM tblspecialization";
$stmt=$dbh->query($sql);
$stmt->setFetchMode(PDO::FETCH_ASSOC);
while($row =$stmt->fetch()) { 
  ?>
<option value="<?php echo $row['ID'];?>"><?php echo $row['Specialization'];?></option>
<?php }?>
</select>
</div>


    <div class="col-lg-6 col-12">
<select name="doctorlist" id="doctorlist" class="form-control">
<option value="">Select Doctor</option>
</select>
</div>
<div class="row mt-3">
            <div class="col-md-6">
                <label for="start_time">Start Time:</label>
                <textarea class="form-control" id="start_time" rows="1" readonly></textarea>
            </div>
            <div class="col-md-6">
                <label for="end_time">End Time:</label>
                <textarea class="form-control" id="end_time" rows="1" readonly></textarea>
            </div>
            <div class="col-lg-6 col-12">
                                    <select name="time" id="time" class="form-control" required>
                                        <option value="">Select Time</option>
                                       
                                    </select>
                                </div>
                                <div class="col-12">
                                            <textarea class="form-control" rows="5" id="message" name="message" placeholder="Additional Message"></textarea>
                                        </div>

                                        <div class="col-lg-3 col-md-4 col-6 mx-auto">
                                            <button type="submit" class="form-control" name="submit" id="submit-button">Book Now</button>
                                        </div>
        </div>
    </div>



                                       
                                    </div>
                              

                            </div>
                        </div>

                    </div>
                </div>
                <p id="start_time"></p>
<p id="end_time"></p>


<script>
    
    var start_time = ''; // Global variable to store the doctor's first name
    var end_time = ''; // Global variable to store the doctor's last name
    var selectedOption
    
    
    function fetchTime() {
    var id = document.getElementById('doctorlist').value;
    if (id !== '') {
        // Retrieve start time and end time from the selected option's data attributes
         selectedOption = document.getElementById('doctorlist').options[document.getElementById('doctorlist').selectedIndex];
         start_time = selectedOption.getAttribute('data-start');
         end_time = selectedOption.getAttribute('data-end');

        // Display start time and end time
        document.getElementById('start_time').innerText = "Start Time: " + start_time;
        document.getElementById('end_time').innerText = "End Time: " + end_time;
    } else {
        // Reset start time and end time if no doctor is selected
        document.getElementById('start_time').innerText = '';
        document.getElementById('end_time').innerText = '';
    }
}


function generateTimeSlots(start_time, end_time) {
    var select = document.getElementById("time");
    select.innerHTML = ""; // Clear existing options

    var currentTime = new Date("01/01/2024 " + start_time); // Use a common date for comparison
    var endTimeObj = new Date("01/01/2024 " + end_time); // Use a common date for comparison

    // Loop until the current time exceeds the end time
    while (currentTime <= endTimeObj) {
        // Create an option element for each time slot
        var option = document.createElement("option");
        var timeString = currentTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        option.text = timeString;
        option.value = timeString;
        select.add(option);

        // Increment the current time by 30 minutes
        currentTime.setMinutes(currentTime.getMinutes() + 30);
    }
    }
    function clearTimeSlots() {
    var select = document.getElementById("time");
    select.innerHTML = ""; // Clear existing options
}

    // Call the function with start time and end time values
    generateTimeSlots(start_time, end_time); // Example: 8:00 AM to 5:00 PM
</script>

            
           </section>
           <script src="js/jquery.min.js"></script>
           <script>
$(document).ready(function(){
    // Function to fetch start and end time of the selected doctor
    $('#doctorlist').on('change', function(){
        var doctorId = $(this).val(); // Get the selected doctor's ID
        // Make an AJAX request to fetch the start and end time of the selected doctor
        $.ajax({
            type: 'POST',
            url: 'get_doctor_time.php',
            data: {doctorlist: doctorId},
            dataType: 'json',
            success: function(response) {
                // Extract hour and minute part without seconds
                var start_time = response.start_time.split(':').slice(0, 2).join(':');
                var end_time = response.end_time.split(':').slice(0, 2).join(':');
                // Assign values to global variables
                st_time = start_time;
                en_time = end_time;
                // Populate the text areas with the retrieved start and end time
                $('#start_time').val(start_time);
                $('#end_time').val(end_time);

                // Call the function to generate time slots, passing the selected time as an argument
                generateTimeSlots(start_time, end_time, $('#time').val());
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                // You can handle errors here
            }
        });
    });
});

</script>

</body>
</html>
