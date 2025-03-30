
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Guidance</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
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
            background-color: #6d69aa;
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

        /* Main Content and Form Layout */
        .container {
            display: flex;
            justify-content: center; /* Center align items */
            padding: 2rem;
        }

        .main-content {
            flex: 2; /* Take 2 parts of the flexbox */
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-right: 20px; /* Space between content and form */
        }

        .form-container {
            flex: 1; /* Take 1 part of the flexbox */
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Footer */
        .footer {
            background-color: #6d69aa;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            flex-wrap: wrap;
            margin-top: 50px;
            border-top: 4px solid #5a4979;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            margin: 5px;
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
            font-size: 1rem;
            line-height: 1.5rem;
        }

        .footer-social {
            display: flex;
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

        /* Responsive Styles */
        @media (max-width: 768px) {
            .nav1 {
                flex-direction: column;
            }

            .menu-links,
            .auth {
                flex-direction: column;
                align-items: center;
            }

            .footer {
                flex-direction: column;
                align-items: center;
            }

            .container {
                flex-direction: column; /* Stack columns on small screens */
            }

            .main-content {
                margin-right: 0; /* Remove margin on small screens */
                margin-bottom: 20px; /* Add space between stacked items */
            }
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
        </style>
          <script>
        function validateForm() {
            const firstName = document.forms["contactForm"]["firstname"].value.trim();
            const lastName = document.forms["contactForm"]["lastname"].value.trim();
            const email = document.forms["contactForm"]["email"].value.trim();
            const phone = document.forms["contactForm"]["phno"].value.trim();
            const message = document.forms["contactForm"]["message"].value.trim();

            // Regular expressions for validation
            const nameRegex = /^[A-Za-z]+$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phoneRegex = /^\d{10}$/;

            // Check if all fields are filled
            if (!firstName || !lastName || !email || !phone || !message) {
                alert("All fields must be filled out.");
                return false;
            }

            // Validate first name
            if (!nameRegex.test(firstName)) {
                alert("First Name should contain only alphabets.");
                return false;
            }

            // Validate last name
            if (!nameRegex.test(lastName)) {
                alert("Last Name should contain only alphabets.");
                return false;
            }

            // Validate email
            if (!emailRegex.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            // Validate phone number
            if (!phoneRegex.test(phone)) {
                alert("Phone Number should contain exactly 10 digits.");
                return false;
            }

            // Validate message
            if (message.length === 0) {
                alert("Please enter your message.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
<script src="https://kit.fontawesome.com/7a241e819f.js" crossorigin="anonymous"></script>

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

<div class="container">
    <div class="main-content">
        <h3>EduGuide CONSULTANCY LLP is seeking highly motivated and skilled individuals for the following posts.</h3>
        
        <section>
            <h2>About Career Guidance Counseling</h2>
            <p>Career guidance counseling is a process that helps individuals understand their strengths, interests, and values to make informed career decisions. It involves personalized assessments and consultations with experienced counselors who provide expert advice tailored to each student's needs.</p>
        </section>

        <div class="counselors">
            <div class="counselor">
                <h2><i class="fa-solid fa-user-tie"></i> Counselor 1</h2>
                <p><strong>Name:</strong> Jane Doe</p>
                <p><strong>Experience:</strong> 10 years</p>
                <p><strong>Email:</strong> jane.doe@example.com</p>
                <p><strong>Specialization:</strong> Career Transition, Resume Building</p>
            </div>
            <div class="counselor">
                <h2><i class="fa-solid fa-user-tie"></i> Counselor 2</h2>
                <p><strong>Name:</strong> John Smith</p>
                <p><strong>Experience:</strong> 8 years</p>
                <p><strong>Email:</strong> john.smith@example.com</p>
                <p><strong>Specialization:</strong> Interview Preparation, Career Planning</p>
            </div>
        </div>
    </div>

    <div class="form-container">
        <h2>Get in Touch</h2>
        <form name="contactForm" action="" method="post" onsubmit="return validateForm();">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="tel" name="phno" placeholder="Phone Number" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit" name="submit">Submit</button>
        </form>
        <?php
        if (isset($_POST['submit'])) {
            $errors = [];
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $email = $_POST['email'];
            $phno = $_POST['phno'];
            $message = $_POST['message'];

            if (empty($errors)) {
                require_once "database.php";
                $stmt = mysqli_prepare($conn, "INSERT INTO career (first_name, last_name, email, phno, messages) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sssss", $firstname, $lastname, $email, $phno, $message);
                if (mysqli_stmt_execute($stmt)) {
                    echo "<div class='alert alert-success'>You are registered successfully.</div>";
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
        ?>
    </div>
</div>

<footer class="footer">
    <div class="footer-links">
        <h4>Links</h4>
        <a href="home.html">Home</a>
        <a href="display.php">Services</a>
        <a href="help.php">Contact Us</a>
        <a href="help.php">Help</a>
        <a href="#">Privacy Policy</a>
    </div>
    <div class="footer-address">
        <p>123 EduGuide St,<br>Learning City,<br>Knowledge State, 12345</p>
        <p>&copy; 2024 Study Abroad Destinations</p>
    </div>
    <div class="footer-social">
        <h3>Follow Us</h3>
        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
        <a href="#" class="social-icon"><i class="fab fa-facebook-square"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-square-twitter"></i></a>
    </div>
</footer>
</body>
</html>