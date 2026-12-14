<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Reservation</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
    body {
    background: url('Docimg.jpg') no-repeat center center fixed; /* Replace 'background-image.jpg' with the path to your background image */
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
    flex: 1;
    padding: 32px;
    color: #333;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 90%;
    max-width: 1200px;
    margin: auto;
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

.btn {
    display: inline-block;
    padding: 12px 24px;
    background-color:white;
    color:#0077b6;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
}

.btn:hover {
    background-color: #005a8e;
}

.search-input {
    display: flex;
    align-items: center;
}

.search-input input {
    padding: 8px 16px;
    border: none;
    border-radius: 4px 0 0 4px;
    font-size: 16px;
    flex-grow: 1;
}

.search-input button {
    border-radius: 0 4px 4px 0;
}

.doctor-profiles {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    margin: 20px;
}

.doctor-card {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 300px;
    margin: 20px;
    text-align: center;
    text-decoration: none;
    color: #333;
    transition: transform 0.3s, box-shadow 0.3s;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.doctor-image {
    height: 200px;
    overflow: hidden;
}

.doctor-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}

.doctor-info {
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex-grow: 1;
}

.doctor-info h3 {
    margin-top: 0;
    font-size: 1.5rem;
    font-weight: bold;
}

.doctor-details {
    margin: 10px 0;
    color: #666;
    flex-grow: 1;
}

.doctor-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 16px;
}

.doctor-actions .btn {
    flex-grow: 1;
    margin: 0 8px;
}

.btn-view-profile {
    background-color: #f5f5f5;
    color: #0077b6;
}

.btn-view-profile:hover {
    background-color: #e0e0e0;
}

.map-container {
    width: 100%;
    height: 400px;
    margin-top: 32px;
}

footer {
    background-color: #0077b6;
    color: white;
    text-align: center;
    padding: 16px 0;
    flex-shrink: 0;
}
  /* New styles for the hero section */
  .hero {
            text-align: center;
            margin-top: 50px;
            padding: 50px 20px;
            background-color: #0077b6;
            color: white;
            border-radius: 10px;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        /* New styles for the main content */
        .features {
            display: flex;
            justify-content: space-around;
            margin-top: 50px;
        }

        .feature {
            text-align: center;
            padding: 20px;
            width: 30%;
            background-color: #f5f5f5;
            border-radius: 10px;
        }

        .feature h2 {
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .feature p {
            font-size: 1.1rem;
        }
        .btn-out-doctors {
            display: inline-block;
            padding: 12px 24px;
            background-color: #0077b6;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 20px;
        }

        .btn-out-doctors:hover {
            background-color: #005a8e;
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

    <main>
        <div class="container">
            <section class="hero">
                <h1>Welcome to Doctor Reservation</h1>
                <p>Book your appointments with ease and convenience.</p>
                <p>Our platform allows you to select your preferred doctor, date, and time for consultation.</p>
                <a href="book_appointment.php" class="btn">Make an Appointment</a>
                <a href="check_appointment.php" class="btn">Check Appointment</a>
            </section>
          
            <a href="doctors.php" class="btn-out-doctors">View All Doctors</a>
            <!-- New section for features -->
            <section class="features">
                <div class="feature">
                    <h2>Easy Booking</h2>
                    <p>Book appointments in just a few clicks.</p>
                </div>
                <div class="feature">
                    <h2>Wide Selection</h2>
                    <p>Choose from a variety of doctors and specialties.</p>
                </div>
                <div class="feature">
                    <h2>Convenient Consultation</h2>
                    <p>Consult with doctors at your preferred time.</p>
                </div>
            </section>
           

            
        </div>
      
    </main>

    <footer>
        <p>&copy; 2024 All rights reserved.</p>
    </footer>
</body>
</html>