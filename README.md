# Doctor Reservation

Web application for booking medical appointments online. Patients choose a specialty and a doctor, pick an available time slot and send a booking request; doctors manage their appointments from a dedicated back-office.

> Academic project (Licence en Informatique) built with PHP, MySQL and JavaScript.


## Features

**Patients**
- Browse the list of doctors by specialty
- Book an appointment: specialty → doctor → date → time slot
- Time slots follow the doctor's working hours; already-booked slots are rejected
- Past dates and times are refused
- Automatic appointment number for each booking
- Check an appointment's status with its number
- Rate and review doctors

**Doctors (back-office, `/doctor1`)**
- Sign up / log in (PHP sessions)
- Dashboard with counters: new, approved, cancelled and total appointments
- View, approve or cancel appointments
- Search appointments
- Report of appointments between two dates
- Profile management and password change

## Tech stack

| Layer | Technologies |
|---|---|
| Back end | PHP 8, PDO (prepared statements), PHP sessions |
| Database | MySQL (managed with phpMyAdmin) |
| Front end | HTML5, CSS3, JavaScript, jQuery (AJAX), Fetch API |
| Data exchange | JSON (loading doctors and time slots dynamically) |
| Local environment | XAMPP / WAMP (Apache + MySQL) |

## Database

Database name: `damsmsdb` (script: `damsmsdb.sql`). Main tables:

- `tbldoctor`: doctors, specialty, working hours, credentials
- `tblspecialization`: medical specialties
- `tblappointment`: appointments (number, patient, date, time, doctor, status)
- `reviews`: patient ratings and comments
- `tblpage`: static page content

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8+ and MySQL).
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Open `http://localhost/phpmyadmin`, create a database named `damsmsdb` and import `damsmsdb.sql`.
5. Check the connection settings in `dbconnection.php` and `doctor1/includes/dbconnection.php` (default: host `localhost`, user `root`, empty password).
6. Open `http://localhost/<project-folder>/` for the patient site.
7. Create a doctor account at `http://localhost/<project-folder>/doctor1/signup.php`, then log in at `/doctor1/login.php`.

## Project structure

```
├── index.php                  # Home page
├── doctors.php                # Doctors list
├── book_appointment.php       # Booking form (AJAX slots)
├── check_appointment.php      # Appointment status lookup
├── get_doctors.php            # JSON: doctors by specialty
├── get_doctor_time.php        # JSON: doctor's available times
├── reviews/                   # Doctor reviews and ratings
├── doctor1/                   # Doctor back-office
├── includes/ , dbconnection.php
└── damsmsdb.sql               # Database script
```

## Possible improvements

- Replace MD5 password hashing with `password_hash()` / `password_verify()`
- Use prepared statements and output escaping in the reviews module
- Email or SMS notification when an appointment is approved or cancelled
- Patient accounts and appointment history
- Docker Compose setup (PHP + MySQL/PostgreSQL)

## Author

BeharNacereddine(https://github.com/BeharNacereddine) · Master 2 ISIL, Université Akli Mohand Oulhadj, Bouira
