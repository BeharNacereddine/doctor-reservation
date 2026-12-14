<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST['username']) || empty($_POST['comment']) || empty($_POST['rating']) || empty($_POST['doctor_id'])) {
            echo "<div class='error-message'>Please fill in all fields.</div>";
        } else {
            $conn = mysqli_connect("localhost", "root", "", "damsmsdb");
    
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
    
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $comment = mysqli_real_escape_string($conn, $_POST['comment']);
            $rating = mysqli_real_escape_string($conn, $_POST['rating']);
            $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']); // Retrieve doctor_id from form data
    
            $sql = "INSERT INTO reviews (doctor_id, username, comment, rating) VALUES ('$doctor_id', '$username', '$comment', $rating)";
    
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Review submitted successfully');</script>";
                echo "<script>window.location.replace('{$_SERVER['PHP_SELF']}');</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
    
            $conn->close();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors Review</title>
  
    <style>
      body {
            background: url('../Docimg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Roboto', Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .content, .review-form {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
            margin: 20px auto;
        }

        h1, h2 {
            text-align: center;
            color: #333;
        }

        .reviews {
            margin-bottom: 20px;
        }

        .review {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 10px;
            background-color: #fff;
        }

        .review p {
            margin: 0;
        }

        .rating {
            color: #FFD700; /* Gold color */
        }

        .rating span {
            font-size: 20px;
        }

        .review-form input[type="text"],
        .review-form textarea,
        .review-form select,
        .review-form input[type="submit"] {
            width: 100%;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }

        .review-form input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .review-form input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }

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
<body>
<div id="back-to-home">
		<a href="../doctors.php" class="btn btn-outline btn-default">Back</i></a>
	</div>
    <div class="review-form">
        <h2>Add Your Review</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <input type="text" name="username" placeholder="Your Name" required><br>
            <textarea name="comment" placeholder="Your Review" required></textarea><br>
            <label for="rating">Rating:</label>
            <select name="rating" id="rating" required>
                <option value="">Select Rating</option>
                <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                ?>
            </select><br>
            <input type="hidden" name="doctor_id" value="<?php echo isset($_GET['doctor_id']) ? $_GET['doctor_id'] : ''; ?>">
            <input type="submit" value="Submit Review">
        </form>
    </div>
        
    <div class="content">
        <h1>Product Name</h1>
        <div class="reviews">
           <?php
                $conn = mysqli_connect("localhost", "root", "", "damsmsdb");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Assuming you have the doctor_id stored in a variable named $doctor_id
                if(isset($_GET['doctor_id'])) {
                    $doctor_id = $_GET['doctor_id'];

                    $sql = "SELECT * FROM reviews WHERE doctor_id = '$doctor_id'";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<div class='review'>";
                            echo "<p><strong>" . $row['username'] . "</strong> - " . $row['comment'] . "</p>";
                            echo "<div class='rating'>";
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $row['rating']) {
                                    echo "<span>&#9733;</span>"; // Full star
                                } else {
                                    echo "<span>&#9734;</span>"; // Empty star
                                }
                            }
                            echo "</div>";
                            //echo "<p><strong>Doctor:</strong> " . $row['doctor_name'] . "</p>"; // Display doctor's name
                            echo "</div>";
                        }
                    } else {
                        echo "<div class='review'>";
                        echo "<p>No reviews yet for this doctor.</p>";
                        echo "</div>";
                    }
                }

                $conn->close();
            ?>
        </div>
    </div>
</body>
</html>