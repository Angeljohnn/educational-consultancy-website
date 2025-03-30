<?php
// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $query = $_POST['query'];

    // Validate input
    require_once "database.php";
    $sql = "INSERT INTO help (first_name, last_name, email, query) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_stmt_init($conn);
    $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
    if ($prepareStmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $firstname, $lastname, $email, $query);
        mysqli_stmt_execute($stmt);
        echo "<div class='alert alert-success'>Thank you, $firstname $lastname! Your query has been submitted successfully.</div>";
    } else {
        die("Something went wrong");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Help Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
         body {
            font-family: 'Poppins', sans-serif;
            background-color: #F5F5F5;
            margin: 0;
            padding: 0;
            color: #444;
        }

        .container {
            width: 60%;
            margin: 40px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #6d69aa;
            font-weight: 600;
        }
        h3{
            color:#6d69aa;
        }
        .contact-details {
            background-color: #F0F0F0;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }

        .contact-details p {
            margin: 5px 0;
            color:#6d69aa;
            font-size: 1.1em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            color:black;
        }

        input, textarea {
            width: calc(100% - 24px);
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #F9F9F9;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        input:focus, textarea:focus {
            background-color: #fff;
            border-color: #333;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45A049;
        }

        .success-message {
            color: #28a745;
            text-align: center;
            margin-top: 20px;
        }

        .error-message {
            color: #e74c3c;
            text-align: center;
            margin-top: 20px;
        }
    </style>
    <script>
        function validateForm() {
            // Get form field values
            const firstname = document.getElementById('firstname').value.trim();
            const lastname = document.getElementById('lastname').value.trim();
            const email = document.getElementById('email').value.trim();
            const query = document.getElementById('query').value.trim();
            
            // Check for empty fields
            if (!firstname || !lastname || !email || !query) {
                alert("Please fill in all fields.");
                return false;
            }
            
            // Name validation: only alphabets
            const nameRegex = /^[A-Za-z]+$/;
            if (!nameRegex.test(firstname)) {
                alert("First name should contain only alphabets.");
                return false;
            }
            if (!nameRegex.test(lastname)) {
                alert("Last name should contain only alphabets.");
                return false;
            }
            
            // Email format validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h1>How Can We Help You?</h1>

    <div class="contact-details">
        <h3>Contact Details</h3>
        <p>Email: support@eduguide.com</p>
        <p>Phone: +1 234 567 890</p>
        <p>Address: EduGuide Educational Consultancy, 123 Main Street, Cityville</p>
    </div>

    <form action="" method="POST" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="firstname">Your Firstname</label>
            <input type="text" id="firstname" name="firstname" required>
        </div>
        <div class="form-group">
            <label for="lastname">Your Lastname</label>
            <input type="text" id="lastname" name="lastname" required>
        </div>
        <div class="form-group">
            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="query">Your Query</label>
            <textarea id="query" name="query" rows="5" required></textarea>
        </div>
        <button type="submit">Submit Query</button>
    </form>
</div>

</body>
</html>
