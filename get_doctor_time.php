<?php
// Include the database connection file
include('includes/dbconnection.php');

// Check if the doctor ID is received via POST method
if(isset($_POST['doctorlist'])) {
    // Get the selected doctor's ID
    $doctorId = $_POST['doctorlist'];

    // Prepare and execute the SQL query to fetch the start and end time of the selected doctor
    $sql = "SELECT start_time, end_time FROM tbldoctor WHERE ID = :doctorId";
    $query = $dbh->prepare($sql);
    $query->bindParam(':doctorId', $doctorId, PDO::PARAM_INT);
    $query->execute();

    // Fetch the result
    $result = $query->fetch(PDO::FETCH_ASSOC);

    // Check if the result is obtained
    if ($result) {
        // Return the start and end time separately
        $startTime = $result['start_time'];
        $endTime = $result['end_time'];
        echo json_encode(array("start_time" => $startTime, "end_time" => $endTime));
    } else {
        // If the doctor's information is not found, return an error message
        echo "Doctor information not found";
    }
} else {
    // If the doctor ID is not received, return an error message
    echo "Doctor ID not received";
}
?>
