<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
    if (!isset($_SESSION["user"])) {
        header("Location: gdulogin.php");
        exit();
    }
}
include "database.php";

if (isset($_POST["submit"])) {
    $firstName = $_POST['firstName'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $email = $_POST['email'] ?? '';
    $state = $_POST['state'] ?? '';
    $country = $_POST['country'] ?? '';
    $services = isset($_POST['services']) ? $_POST['services'] : []; 
    $number = $_POST['number'] ?? '';

    $errors = [];

    // Validation
    if (empty($firstName) || empty($lastName) || empty($gender) || empty($email) || empty($state) || empty($country) || empty($services) || empty($number)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (!preg_match('/^\d{10}$/', $number)) {
        $errors[] = "Phone number must be 10 digits.";
    }
    if (!is_array($services) || empty($services)) {
        $errors[] = "At least one service must be selected.";
    }

    if (empty($errors)) {
        $servicesString = implode(',', $services); 
        $sql = "INSERT INTO register (firstName, lastName, gender, email, state, country, services, number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt1 = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt1, $sql)) {
            mysqli_stmt_bind_param($stmt1, "ssssssss", $firstName, $lastName, $gender, $email, $state, $country, $servicesString, $number);
            if (mysqli_stmt_execute($stmt1)) {
                $regId = mysqli_insert_id($conn);  // Use the registration ID for the user
                $_SESSION['regid'] = $regId; 
                $_SESSION['firstName'] = $firstName;
                $_SESSION['lastName'] = $lastName;
                $_SESSION['email'] = $email;
                $_SESSION['country'] = $country;

                // Insert each service into the reg_services table
                if (!empty($services)) {
                    $sqlService = "INSERT INTO reg_services (reg_id, ser_id) VALUES (?, ?)";
                    $stmtService = mysqli_stmt_init($conn);

                    if (mysqli_stmt_prepare($stmtService, $sqlService)) {
                        foreach ($services as $serviceId) {
                            mysqli_stmt_bind_param($stmtService, "ii", $regId, $serviceId);
                            mysqli_stmt_execute($stmtService);
                        }
                        mysqli_stmt_close($stmtService);
                    }
                }

                // Redirect to home.html after successful submission
                header("Location: home.html");
                exit();
            } else {
                echo "Failed to insert registration: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt1);
        } else {
            echo "Something went wrong: " . mysqli_error($conn);
        }
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Booking | Professional Services</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        /* Page Background and Base Styling */
        body {
            background-color: #f4f7f6;
            font-family: 'Arial', sans-serif;
        }

        /* Hero Section */
        .hero {
            background: url('https://via.placeholder.com/1500x500') no-repeat center center/cover;
            color: #5a4979;
            padding: 80px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
        }

        /* Main container for services and form */
        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            margin-top: -50px;
            max-width: 1000px;
            margin-bottom: 50px;
        }

        /* Content Section */
        .content-section {
            margin-bottom: 50px;
        }

        h2 {
            color: #5a4979 ;
            font-size: 2rem;
            margin-bottom: 30px;
        }

        .lead {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 30px;
        }

        ul {
            list-style-type: none;
            padding-left: 0;
            color: #343a40;
            font-size: 1rem;
        }

        ul li {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }

        ul li:last-child {
            border-bottom: none;
        }

        /* Form Styling */
        .form-section {
            margin-top: 50px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            font-weight: bold;
            color: #343a40;
        }

        input[type="text"],
        input[type="email"],
        select,
        input[type="number"] {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 10px;
            font-size: 1rem;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: #007bff;
            box-shadow: none;
        }

        .radio-inline input,
        .form-check-input {
            margin-right: 10px;
        }

        .form-check-label {
            font-weight: normal;
        }

        /* Submit Button */
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 12px 24px;
            font-size: 1rem;
            border-radius: 4px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
          /* Responsive design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .container {
                padding: 20px;
                margin-top: -20px;
            }

            h2 {
                font-size: 1.75rem;
            }

            ul li {
                font-size: 0.9rem;
            }
        }
        
    
    </style>
</head>
<body>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Welcome to Our  Services</h1>
            <p>Your trusted partner for a smooth transition to your destination.</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Service Details Section -->
        <section class="content-section">
            <h2>Our Available Services</h2>
            <p class="lead">We provide various services to assist you in your journey, from visa guidance to helping you find part-time jobs. Below are the services we offer along with their respective prices:</p>

            <ul>
                <li>Airport Pickup and Accommodation - <strong>$25000</strong></li>
                <li>Loan Assistance - <strong>$35000</strong></li>
                <li>Visa and Guidance - <strong>$20000</strong></li>
                <li>Course and University Selection - <strong>$20000</strong></li>
                <li>Part-Time Job Assistance - <strong>$40000</strong></li>
                <li>Personal Guidance for Disabled Persons - <strong>$30000</strong></li>
            </ul>
        </section>
    
        <!-- Booking Form Section -->
        <section class="form-section">
            <h2>Book Our Services</h2>
            <p>Please fill out the form below to register for the services of your choice. We will get in touch with you shortly.</p>

            <form action="" method="post">
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" required />
                </div>

                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" required />
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <div>
                        <label for="male" class="radio-inline">
                            <input type="radio" name="gender" value="m" id="male" required /> Male
                        </label>
                        <label for="female" class="radio-inline">
                            <input type="radio" name="gender" value="f" id="female" /> Female
                        </label>
                        <label for="others" class="radio-inline">
                            <input type="radio" name="gender" value="o" id="others" /> Others
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required />
                </div>

                <div class="form-group">
             <label for="state">Where Are You From?</label>
             <select class="form-control" id="state" name="state" required>
                 <option value="">Select State</option>
                 <option value="Andhra Pradesh">Andhra Pradesh</option>
        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
        <option value="Assam">Assam</option>
        <option value="Bihar">Bihar</option>
        <option value="Chhattisgarh">Chhattisgarh</option>
        <option value="Goa">Goa</option>
        <option value="Gujarat">Gujarat</option>
        <option value="Haryana">Haryana</option>
        <option value="Himachal Pradesh">Himachal Pradesh</option>
        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
        <option value="Jharkhand">Jharkhand</option>
        <option value="Karnataka">Karnataka</option>
        <option value="Kerala">Kerala</option>
        <option value="Madhya Pradesh">Madhya Pradesh</option>
        <option value="Maharashtra">Maharashtra</option>
        <option value="Manipur">Manipur</option>
        <option value="Meghalaya">Meghalaya</option>
        <option value="Mizoram">Mizoram</option>
        <option value="Nagaland">Nagaland</option>
        <option value="Odisha">Odisha</option>
        <option value="Punjab">Punjab</option>
        <option value="Rajasthan">Rajasthan</option>
        <option value="Sikkim">Sikkim</option>
        <option value="Tamil Nadu">Tamil Nadu</option>
        <option value="Telangana">Telangana</option>
        <option value="Tripura">Tripura</option>
        <option value="Uttar Pradesh">Uttar Pradesh</option>
        <option value="Uttarakhand">Uttarakhand</option>
        <option value="West Bengal">West Bengal</option>
        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
        <option value="Chandigarh">Chandigarh</option>
        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
        <option value="Lakshadweep">Lakshadweep</option>
        <option value="Delhi">Delhi</option>
        <option value="Puducherry">Puducherry</option>
        <option value="Ladakh">Ladakh</option>
        </select>
           </div>


                <div class="form-group">
                    <label for="country">Choose Your Destination</label>
                    <select class="form-control" id="country" name="country" required>
                        <option value="">Select Country</option>
                        <option value="Australia">Australia</option>
                        <option value="Canada">Canada</option>
                        <option value="Germany">Germany</option>
                        <option value="Ireland">Ireland</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="services">Choose Our Services</label>
                    <div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="service1" name="services[]" value="21">
                            <label class="form-check-label" for="service1">Airport Pickup and Accommodation </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="service2" name="services[]" value="22">
                            <label class="form-check-label" for="service2">Assist with Loans </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="service3" name="services[]" value="23">
                            <label class="form-check-label" for="service3">Visa and Guidance </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="service4" name="services[]" value="24">
                            <label class="form-check-label" for="service4">Choosing Courses and University </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="service5" name="services[]" value="25">
                            <label class="form-check-label" for="service5">Part-time Job </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="service6" name="services[]" value="26">
                            <label class="form-check-label" for="service6">Personal Guidance for Disabled Persons </label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="number">Phone Number</label>
                    <input type="text" class="form-control" id="number" name="number" required />
                </div>

                <div class="text-center">
                    <input type="submit" class="btn btn-primary" value="Register" name="submit">
                </div>
            </form>
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
