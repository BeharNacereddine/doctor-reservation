<?php
// Get form data
$doctor_id = $_POST['doctor_id']
$username = $_POST['username'];

$comment = $_POST['comment'];
$rating = $_POST['rating'];

// Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "damsmsdb");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert review into the database
$sql = "INSERT INTO reviews (doctor_id,username,  comment, rating) VALUES ( '$doctor_id','$username', '$comment', $rating)";

if ($conn->query($sql) === TRUE) {
    echo "Review submitted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close MySQL connection
$conn->close();
?>
