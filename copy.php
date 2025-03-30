<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit; // Important to call exit after a header redirect
}

require_once "database.php"; // Include your database connection

// Ensure userId is set
if (isset($_SESSION['user'])) {
    $userId = $_SESSION['user'];
} else {
    echo "<div class='alert alert-danger'>User ID is not set.</div>";
    exit;
}

$regid = $_SESSION['regid'];

// Query to fetch the services chosen by the user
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

    // Output the total amount
    echo "<h4>Total Amount for " . htmlspecialchars($userId) . ": ₹" . number_format($totalAmount, 2) . "</h4>";
} else {
    echo "<div class='alert alert-danger'>Failed to prepare SQL statement.</div>";
}

mysqli_stmt_close($stmt); // Close the statement, not the connection

// Payment Form Processing
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accountholdername = $_POST['accountholdername'];
    $accountno = $_POST['accountno'];
    $ifsc = $_POST['ifsc'];
    $cvv = $_POST['cvv'];
    $expirydate = $_POST['expirydate'];

    // Get the user ID from the session
    $stmt1 = $conn->prepare("SELECT id FROM registration WHERE email = ?");
    $stmt1->bind_param("s", $_SESSION['login_user']);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    if ($row1 = $result1->fetch_assoc()) {
        $u_id = $row1['id']; 
    }
    $stmt1->close();

    // Check if the entered details match any record in the 'bank' table
    $stmt2 = $conn->prepare("SELECT balance FROM bank WHERE account_holder_name = ? AND accountno = ? AND ifsc = ? AND cvv = ? AND expirydate = ?");
    $stmt2->bind_param("sssss", $accountholdername, $accountno, $ifsc, $cvv, $expirydate);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if ($row2 = $result2->fetch_assoc()) {
        $amt = $row2['balance']; 
        
        // Check if the balance is sufficient
        if ($amt >= $_SESSION['tamount']) {
            // Balance is sufficient, proceed with booking and transaction
            $currentDate = date("Y-m-d");
           
            // Insert booking details
            $services_string = implode(", ", $_SESSION['services']);

            $stmt3 = $conn->prepare("INSERT INTO booking ( firstName, lastName, email,country, services, amount,r_id) VALUES (?, ?, ?, ?, ?,?,?)");
            $stmt3->bind_param("sssssii", $_SESSION['firstName'], $_SESSION['lastName'],$_SESSION['email'], $_SESSION['country'],$services_string , $_SESSION['tamount'],$_SESSION['regid']);
            $stmt3->execute();
            $stmt3->close();

            // Insert transaction details
            $id = mysqli_insert_id($conn);
            $stmt5 = $conn->prepare("INSERT INTO orgtransaction (booking_id, transaction_date, credited_amount, name) VALUES (?, ?, ?, ?)");
            $stmt5->bind_param("isis", $id, $currentDate, $_SESSION['tamount'], $accountholdername);
            $stmt5->execute();
            $stmt5->close();

            // Update the balance in the bank table
            $newamt = $amt - $_SESSION['tamount'];
            $stmt7 = $conn->prepare("UPDATE bank SET balance = ? WHERE account_holder_name = ? AND accountno = ? AND ifsc = ? AND cvv = ? AND expirydate = ?");
            $stmt7->bind_param("isssss", $newamt, $accountholdername, $accountno, $ifsc, $cvv, $expirydate);
            $stmt7->execute();
            $stmt7->close();

            // Confirm the payment success
            echo '<div id="paymentMessage" class="message">Payment Successful! Booking Confirmed.</div>';
        } else {
            // Handle insufficient balance
            echo '<div id="paymentMessage" class="message">Insufficient balance! Please check your balance and try again.</div>';
        }
    } else {
        // Handle invalid payment details
        echo '<div id="paymentMessage" class="message">Invalid payment details! Please check your information and try again.</div>';
    }

    $stmt2->close();
}

// Close the connection at the very end
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Payment</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Add your styles here */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F5F5F5;
            margin: 0;
            padding: 0;
            color: #444;
            position: relative;
        }

        .side-image {
            position: absolute;
            top: 0;
            width: 15%;
            height: 100%;
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .left-image {
            left: 0;
            background-image: url('pic5.jpg');
        }

        .right-image {
            right: 0;
            background-image: url('right-image.jpg');
        }

        .container {
            width: 40%;
            margin: 40px auto;
            background: #FFFFFF;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
            border: 1px solid #E0E0E0;
            margin-bottom: 100px; /* Add space for the back button */
        }

        h1 {
            text-align: center;
            color: #1E1E1E;
            font-weight: 600;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
        }

        input {
            width: calc(100% - 24px);
            padding: 12px;
            margin-bottom: 5px;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            background-color: #F9F9F9;
            color: #333;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        input:focus {
            border-color: #1E1E1E;
            background-color: #FFFFFF;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #CF6679;
            color: #121212;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        button:hover {
            background-color: #B00020;
            transform: translateY(-3px);
        }

        .message {
            text-align: center;
            font-size: 1.2em;
            color: #1E1E1E;
            margin-top: 20px;
        }

        .error {
            color: #B00020;
            font-size: 0.9em;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .amount-section {
            font-size: 1.2em;
            font-weight: bold;
            color: #1E1E1E;
            margin-bottom: 20px;
            text-align: center;
        }

        .booking-details {
            margin-top: 30px;
            padding: 20px;
            background-color: #F0F0F0;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .booking-details h4 {
            font-size: 1.1em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .back-button {
            display: block;
            position: fixed;
            left: 20px;
            bottom: 20px;
            padding: 10px 20px;
            background-color: #CF6679;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .back-button:hover {
            background-color: #B00020;
        }
    </style>
</head>
<body>

    <div class="side-image left-image"></div>
    <div class="side-image right-image"></div>

    <div class="container">
        <h1>Payment Form</h1>
        <form action="" method="POST">
            <label for="accountholdername">Account Holder Name</label>
            <input type="text" id="accountholdername" name="accountholdername" required>

            <label for="accountno">Account Number</label>
            <input type="text" id="accountno" name="accountno" required>

            <label for="ifsc">IFSC Code</label>
            <input type="text" id="ifsc" name="ifsc" required>

            <label for="cvv">CVV</label>
            <input type="text" id="cvv" name="cvv" required>

            <label for="expirydate">Expiry Date:</label>
            <input type="date" id="expirydate" name="expirydate" oninput="validateExpiryDate()"  required>
            <div id="expirydateError" class="error"></div>

            <button type="submit" name="submit">Submit Payment</button>
        </form>
        <div id="paymentMessage" class="message"></div>
    

        <div class="back-button-container">
       <a href="home.html" class="back-button">Back</a>
       </div>

    </div>
    </div>
    <script>
        // JavaScript validation functions
        function validateAccountHolderName() {
            var accountholdername = document.getElementById('accountholdername').value;
            var errorDiv = document.getElementById('accountholdernameError');
            if (accountholdername === '') {
                errorDiv.textContent = 'Account name should be in letters.';
            } else {
                errorDiv.textContent = '';
            }
        }

        function validateAccountNo() {
            var accountno = document.getElementById('accountno').value;
            var errorDiv = document.getElementById('accountnoError');
            if (accountno === '') {
                errorDiv.textContent = 'Account number should be 10 digits.';
            } else if (!/^\d{9,18}$/.test(accountno)) {
                errorDiv.textContent = 'Invalid account number. Please enter a valid number.';
            } else {
                errorDiv.textContent = '';
            }
        }

    

        function validateCvv() {
            var cvv = document.getElementById('cvv').value;
            var errorDiv = document.getElementById('cvvError');
            if (cvv === '') {
                errorDiv.textContent = 'CVV cannot be empty.';
            } else if (!/^\d{3}$/.test(cvv)) {
                errorDiv.textContent = 'Invalid CVV. Please enter a valid 3-digit CVV.';
            } else {
                errorDiv.textContent = '';
            }
        }

        function validateExpiryDate() {
            var expirydate = document.getElementById('expirydate').value;
            var errorDiv = document.getElementById('expirydateError');
            if (expirydate === '') {
                errorDiv.textContent = 'Expiry date cannot be empty.';
            } else {
                errorDiv.textContent = '';
            }
        }
    </script>

</body>
</html>