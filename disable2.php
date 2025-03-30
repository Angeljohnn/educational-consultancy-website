<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educational Consultancy - Services for Disabled People</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f7f9fc;
        }
 /* Header Section */
 .header1 {
            background-color:  #5a4979;
            color: #fff;
            padding: 20px 0;
            display: flex;
            flex-direction: column; /* Stack title and subtitle */
            align-items: center; /* Center align items */
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .header1 h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: bold;
            padding: 0;
        }

        .header1 h2 {
            margin: 5px 0 0; /* Adjust margin */
            font-size: 1.5rem; /* Font size for subtitle */
            font-weight: normal; /* Normal weight for subtitle */
            color: #dcdcdc; /* Lighter color for subtitle */
            opacity: 0; /* Start hidden */
            transform: translateY(20px); /* Slide from below */
            transition: opacity 0.3s ease, transform 0.3s ease; /* Smooth transition */
        }

        /* Navigation Bar */
        .nav1 {
            display: flex;
            justify-content: space-between;
            background-color:#6d69aa;
            padding: 10px 20px;
        }

        .nav1 a {
            color: #fff;
            text-align: center;
            padding: 10px 15px;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
        }

        .nav1 a:hover {
            background-color: #ddd;
            color: #5a4979;
        }

        .menu-links {
            display: flex;
            gap: 15px;
        }

        .auth {
            display: flex;
            gap: 20px;
        }


        header {
            background: #3e497a;
            color: #fff;
            padding: 40px 0;
            text-align: center;
        }

        header h1 {
            font-size: 2.5rem;
            margin: 0;
        }

        #main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            max-width: 1200px;
            margin: 70px auto 0;
        }

        #services {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-bottom: 30px;
            width: 100%;
        }
        #services h2{
            color:#3e497a;
        }


        #services p {
            text-align: justify;
            color: #555;
            font-size: 1.1rem;
        }

        .service-images {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .service-image {
            width: 30%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .service-image:hover {
            transform: scale(1.05);
        }

        #contact {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        input[type="text"], input[type="email"], input[type="tel"], select, textarea {
            width: 100%;
            padding: 12px;
            margin: 5px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        input[type="submit"] {
            display: block;
            width: 100%;
            padding: 12px;
            background: #3e497a;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        input[type="submit"]:hover {
            background: #2c3458;
        }

        #staff-section {
            width: 100%;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 40px;
        }

        .staff-card {
            width: 250px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .staff-card:hover {
            transform: translateY(-10px);
        }

        .staff-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .footer {
            background-color: #3e497a;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            flex-wrap: wrap;
        }

        .footer-links,
        .footer-address,
        .footer-social {
            flex: 1;
            margin: 10px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            margin-bottom: 5px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #7FA1C3;
        }

        .footer-address {
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.5rem;
        }

        .footer-social {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .social-icon {
            color: white;
            font-size: 1.5rem;
            margin-left: 15px;
            transition: color 0.3s;
        }

        .social-icon:hover {
            color: #7FA1C3;
        }
        h3{
            color:#3e497a;
            font-style:normal;
            font-size:1.9rem;
        }
    </style>
     <script>
        function validateForm() {
            let firstName = document.getElementById("first_name").value;
            let lastName = document.getElementById("last_name").value;
            let email = document.getElementById("email").value;
            let phone = document.getElementById("phone").value;
            let disability = document.getElementById("disability").value;

            // First and Last Name Validation: Alphabets only
            if (!/^[A-Za-z]+$/.test(firstName)) {
                alert("First Name should contain only alphabets.");
                return false;
            }
            if (!/^[A-Za-z]+$/.test(lastName)) {
                alert("Last Name should contain only alphabets.");
                return false;
            }

            // Email Format Validation
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            // Phone Validation: Numbers only, 10 digits
            if (!/^\d{10}$/.test(phone)) {
                alert("Phone number should be exactly 10 digits.");
                return false;
            }

            // Disability Validation: No numbers allowed
            if (/\d/.test(disability)) {
                alert("Disability field should not contain numbers.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
<header>
        <h1> EduGuide - Your Study Abroad Partner</h1>
    </header>


    <div class="nav1">
        <div class="menu-links">
            <a href="http://localhost:8012/miniproject/aboutus.html">About Us</a>
            <a href="http://localhost:8012/miniproject/display.php">Services</a>
            <a href="http://localhost:8012/miniproject/country.html">Country</a>
            <a href="http://localhost:8012/miniproject/career.php">Career</a>
            <a href="http://localhost:8012/miniproject/disable2.php">Disability Friendly</a>
            <a href="http://localhost:8012/miniproject/userreview.php">Reviews</a>
            <a href="http://localhost:8012/miniproject/request.php">Status View</a>
        </div>
        <div class="auth">
            <a href="http://localhost:8012/miniproject/gdulogin.php">Sign In</a>
            <a href="logout.php" class="btn btn-warning" id="logoutBtn">Logout</a>
        </div>
    </div>

    <div id="main-content">
        <section id="services">
        <h2>Ensuring a Smooth Abroad Journey for Disabled Individuals</h2>
            <p>We provide personalized support for disabled individuals seeking education abroad. From course selection to accessible travel and accommodation arrangements, we ensure a smooth and supportive experience throughout.</p>
            <div class="service-images">
                <img src="pic1.jpg" alt="Help for Disabled People" class="service-image">
                <img src="pic3.jpg" alt="Support for Disabled People" class="service-image">
                <img src="pic4.jpg" alt="Guidance for Disabled People" class="service-image">
            </div>
        </section>

        <section id="contact">
            <h3>Interact with our Experts</h3>
            <form action="disable2.php" method="post" onsubmit="return validateForm()">
            <table>
                    <tr>
                        <td><label for="first_name">First Name:</label></td>
                        <td><input type="text" id="first_name" name="first_name" required></td>
                    </tr>
                    <tr>
                        <td><label for="last_name">Last Name:</label></td>
                        <td><input type="text" id="last_name" name="last_name" required></td>
                    </tr>
                    <tr>
                        <td><label for="gender">Gender:</label></td>
                        <td>
                            <select id="gender" name="gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td><input type="email" id="email" name="email" required></td>
                    </tr>
                    <tr>
                        <td><label for="phone">Phone NO:</label></td>
                        <td><input type="tel" id="phone" name="phone" required></td>
                    </tr>
                    <tr>
                        <td><label for="disability">Disability:</label></td>
                        <td><input type="text" id="disability" name="disability"></td>
                    </tr>
                    <tr>
                        <td><label for="msg">Message:</label></td>
                        <td><textarea name="msg" id="msg" rows="9" cols="45" required></textarea></td>
                    </tr>
                </table>
                </table>
                <input type="submit" value="Submit">
            </form>
        </section>

        <section id="staff-section">
            <div class="staff-card">
                <img src="s2.jpg" alt="Staff Member 1" class="staff-image">
                <h4>John Doe</h4>
                <p>Study Abroad Advisor</p>
                <p>Phone: +91 9967335209</p>
            </div>
            <div class="staff-card">
                <img src="s1.jpg" alt="Staff Member 2" class="staff-image">
                <h4>Jane Smith</h4>
                <p>Disability Support Officer</p>
                <p>Phone: +91 9048222542</p>
            </div>
        </section>
    </div>

    <footer class="footer">
        <div class="footer-links">
            <h4>Links</h4>
            <a href="home.html">Home</a>
            <a href="display.php">Services</a>
            <a href="#">Contact Us</a>
            <a href="help.php">Help</a>
            <a href="#">Privacy Policy</a>
        </div>
        <div class="footer-address">
            <p>123 EduGuide St,<br>
                Learning City,<br>
                Knowledge State, 12345</p>
            <p>Contact Us: <br> +91 9876543210<br> +91 8765432109<br> +91 7654321098</p>
            <p>&copy; 2024 Study Abroad Destinations</p>
        </div>
        <div class="footer-social">
            <h2>Follow Us</h2>
            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-facebook-square"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
        </div>
    </footer>



<?php
    if (isset($_POST["submit"])) {
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $disability = $_POST['disability'];
        $msg = $_POST['msg'];

        $errors = array();

        // Validation
        if (empty($firstName) || empty($lastName) || empty($gender) || empty($email) || empty($phone)||empty($disability)) {
            array_push($errors, "All fields are required.");
        

        if (count($errors) == 0) {
            require_once "database.php"; // Ensure this file is correctly set up
            $sql = "INSERT INTO d_user (first_name, last_name, gender, email, phone, disability,msg) VALUES (?, ?, ?, ?, ?, ?,?)";
            $stmt = mysqli_stmt_init($conn);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, "sssssss", $firstName, $lastName, $gender, $email, $phone, $disability,$msg);
                if (mysqli_stmt_execute($stmt)) {
                    echo "<div class='alert alert-success'>You are registered successfully.</div>";
                } else {
                    echo "<div class='alert alert-error'>Something went wrong: " . mysqli_error($conn) . "</div>";
                }
            } else {
                echo "<div class='alert alert-error'>Something went wrong: " . mysqli_error($conn) . "</div>";
            }
            mysqli_stmt_close($stmt);
        } else {
            foreach ($errors as $error) {
                echo "<div class='alert alert-error'>$error</div>";
            }
        }
    }
}
    ?>
</body>
</html>

