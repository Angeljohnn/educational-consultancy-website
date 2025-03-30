<?php
session_start();
if (!isset($_SESSION["user"])) {
   header("Location:login.php");
   exit(); // It's good practice to exit after a redirect.
}

require_once "database.php";

// Get the registered user ID from session
$regid = isset($_SESSION['regid']) ? $_SESSION['regid'] : null;

if ($regid) {
    // Query to fetch the services chosen by the user and calculate the total amount
    $sql = "SELECT price FROM services s 
            JOIN reg_service rs ON rs.ser_id = s.s_id 
            WHERE rs.reg_id = ?";

    $stmt = mysqli_stmt_init($conn);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        // Bind the regid parameter to the SQL query
        mysqli_stmt_bind_param($stmt, "i", $regid); // 'i' because reg_id is an integer
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $totalAmount = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            // Add the amount of each service to the total
            $totalAmount += (float)$row['price']; // Cast to float to ensure correct addition
        }

        // Store total amount in session
        $_SESSION['tamount'] = $totalAmount;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 class="heading">Interact with our Experts</h2>
        <?php
        if (isset($_POST["submit"])) {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
            $email = $_POST['email'];
            $state = $_POST['state'];
            $country = $_POST['country'];
            $services = isset($_POST['services']) ? $_POST['services'] : [];  // Array of service IDs
            $number = $_POST['number'];

            $errors = array();

            // Validation
            if (empty($firstName) || empty($lastName) || empty($gender) || empty($email) || empty($state) || empty($country) || empty($number)) {
                array_push($errors, "All fields are required.");
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                array_push($errors, "Invalid email format.");
            } elseif (!preg_match('/^\d{10}$/', $number)) {
                array_push($errors, "Phone number must be 10 digits.");
            }

            if (count($errors) == 0) {
                // Insert into the registration table
                $sql = "INSERT INTO registration (firstName, lastName, gender, email, state, country, number) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt1 = mysqli_stmt_init($conn);

                if (mysqli_stmt_prepare($stmt1, $sql)) {
                    mysqli_stmt_bind_param($stmt1, "sssssss", $firstName, $lastName, $gender, $email, $state, $country, $number);
                    mysqli_stmt_execute($stmt1);

                    // Get the ID of the last inserted row (the user ID)
                    $userId = mysqli_insert_id($conn);
                    $_SESSION['regid'] = $userId;
                // Insert booking details into booking table
                $servicesString = implode(',', $services); // Convert the services array to a comma-separated string
                $stmt2 = $conn->prepare("INSERT INTO booking (firstName, lastName, email, country, services, amount, r_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt2->bind_param("sssssii", $firstName, $lastName, $email, $country, $servicesString, $_SESSION['tamount'], $_SESSION['regid']);
                $stmt2->execute();
                $stmt2->close();
                echo "<p>Booking successful!</p>";

                    // Insert each service into the reg_service table
                    $sqlService = "INSERT INTO reg_service (reg_id, ser_id) VALUES (?, ?)";
                    $stmtService = mysqli_stmt_init($conn);
 
                    if (mysqli_stmt_prepare($stmtService, $sqlService)) {
                        foreach ($services as $serviceId) {
                            mysqli_stmt_bind_param($stmtService, "ii", $userId, $serviceId);
                            mysqli_stmt_execute($stmtService);
                        }
                    }

                    mysqli_stmt_close($stmtService);
                } else {
                    die("Something went wrong: " . mysqli_error($conn));
                }
            }
        }
        ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="firstName">First Name</label>
                <input type="text" class="form-control" id="firstName" name="firstName" />
            </div>
            <div class="form-group">
                <label for="lastName">Last Name</label>
                <input type="text" class="form-control" id="lastName" name="lastName" />
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <div>
                    <label for="male" class="radio-inline">
                        <input type="radio" name="gender" value="m" id="male" /> Male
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
                <input type="text" class="form-control" id="email" name="email" />
            </div>
            <div class="form-group">
                <label for="state">Where Are You From</label>
                <select class="form-control" id="state" name="state">
                    <option value="">Select State</option>
                    <option value="AP">Andhra Pradesh</option>
                    <option value="AR">Arunachal Pradesh</option>
                    <option value="AS">Assam</option>
                    <option value="BR">Bihar</option>
                    <option value="CG">Chhattisgarh</option>
                    <option value="GA">Goa</option>
                    <option value="GJ">Gujarat</option>
                    <option value="HR">Haryana</option>
                    <option value="HP">Himachal Pradesh</option>
                    <option value="JK">Jammu and Kashmir</option>
                    <option value="JH">Jharkhand</option>
                    <option value="KA">Karnataka</option>
                    <option value="KL">Kerala</option>
                    <option value="MP">Madhya Pradesh</option>
                    <option value="MH">Maharashtra</option>
                    <option value="MN">Manipur</option>
                    <option value="ML">Meghalaya</option>
                    <option value="MZ">Mizoram</option>
                    <option value="NL">Nagaland</option>
                    <option value="OR">Odisha</option>
                    <option value="PB">Punjab</option>
                    <option value="RJ">Rajasthan</option>
                    <option value="SK">Sikkim</option>
                    <option value="TN">Tamil Nadu</option>
                    <option value="TS">Telangana</option>
                    <option value="TR">Tripura</option>
                    <option value="UP">Uttar Pradesh</option>
                    <option value="UK">Uttarakhand</option>
                    <option value="WB">West Bengal</option>
                    <option value="AN">Andaman and Nicobar Islands</option>
                    <option value="CH">Chandigarh</option>
                    <option value="DN">Dadra and Nagar Haveli and Daman and Diu</option>
                    <option value="LD">Lakshadweep</option>
                    <option value="DL">Delhi</option>
                    <option value="PY">Puducherry</option>
                    <option value="LA">Ladakh</option>
                </select>
            </div>
            <div class="form-group">
                <label for="country">Choose Your Destination</label>
                <select class="form-control" id="country" name="country">
                    <option value="">Select Country</option>
                    <option value="Australia">Australia</option>
                    <option value="Canada">Canada</option>
                    <option value="Germany">Germany</option>
                    <option value="Ireland">Ireland</option>
                </select>
            </div>
            <div class="form-group">
                <label for="services">Choose our Services</label>
                <div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="service1" name="services[]" value="21">
                        <label class="form-check-label" for="service1">Airport pickup and accommodation</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="service2" name="services[]" value="22">
                        <label class="form-check-label" for="service2">Assist with loans</label>
                    </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="service3" name="services[]" value="23">
                        <label class="form-check-label" for="service3">
                          Visa and guidance
                     </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="service4" name="services[]" value="24">
            <label class="form-check-label" for="service4">
                Choosing courses and university
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="service5" name="services[]" value="25">
            <label class="form-check-label" for="service5">
                Part-time job
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="service6" name="services[]" value="26">
            <label class="form-check-label" for="service6">
                Personal guidance for disabled persons
            </label>
         </div>
            <div class="form-group">
                <label for="number">Phone Number</label>
                <input type="text" class="form-control" id="number" name="number" />
            </div>
            <input type="submit" class="btn btn-primary" value="Register" name="submit">
        </form>
    </div>
</body>
</html>
