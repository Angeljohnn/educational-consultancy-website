<?php
session_start();
if (!isset($_SESSION["user"])) {
   header("Location:home.html");
   exit(); // It's good practice to exit after a redirect.
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>logout</title>
</head>
<body>
    <div class="container">
        <script>
            if (confirm("Do you want to logout?")) {
                window.location.href = "logout.php";
            }
        </script>
        <!-- This part will only be visible if the user cancels the logout confirmation -->
      <!--  <a href="logout.php" >Logout</a> -->
    </div>
</body>
</html>

// Display booking details
           <!-- $stmt6 = $conn->prepare("SELECT residents_name, bookingdate, place, no_of_stay, gender, amount FROM booking WHERE booking_id = ?");
            $stmt6->bind_param("i", $b_id);
            $stmt6->execute();
            $result6 = $stmt6->get_result();

             if ($row6 = $result6->fetch_assoc()) {
                echo '<div class="booking-details">';
                echo '<h2>Booking Details</h2>';
                  echo '<p><strong>Booking id:</strong> ' . htmlspecialchars($b_id) . '</p>';
                echo '<p><strong>Resident Name:</strong> ' . htmlspecialchars($row6['residents_name']) . '</p>';
                echo '<p><strong>Booking date:</strong> ' . htmlspecialchars($row6['bookingdate']) . '</p>';
                echo '<p><strong>Place:</strong> ' . htmlspecialchars($row6['place']) . '</p>';
                echo '<p><strong>Number of Days:</strong> ' . htmlspecialchars($row6['no_of_stay']) . '</p>';
                echo '<p><strong>Gender:</strong> ' . htmlspecialchars($row6['gender']) . '</p>';
                echo '<p><strong>Total Amount:</strong> ₹' . htmlspecialchars($row6['amount']) . '</p>';
                echo '</div>';
            }
            $stmt6->close();



                   <!--     if (count($errors) == 0) {
                require_once "database.php";
                $sql = "INSERT INTO registration (firstName, lastName, gender, email, state,country,services,number) VALUES (?, ?, ?, ?, ?, ?,?,? )";
                $stmt = mysqli_stmt_init($conn);
                if (mysqli_stmt_prepare($stmt, $sql)) {
                    mysqli_stmt_bind_param($stmt, "ssssssss", $firstName, $lastName, $gender, $email,$state, $country, $services, $number);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='alert alert-success'>You are registered successfully.</div>";
                } else {
                    die("Something went wrong: " . mysqli_error($conn));
                }
            } else {
                foreach ($errors as $error) {
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            }
        }
          -->



          function validateIfsc() {
    var ifsc = document.getElementById('ifsc').value;
    var errorDiv = document.getElementById('ifscError');
    if (ifsc === '') {
        errorDiv.textContent = 'IFSC code cannot be empty.';
    } else if (!/^[A-Za-z0-9]{7}$/.test(ifsc)) {
        errorDiv.textContent = 'Invalid IFSC code. Please enter exactly 7 characters (alphabets and numbers).';
    } else {
        errorDiv.textContent = '';
    }
}


<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location:contact.php");
   exit;
}
?>
