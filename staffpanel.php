<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Staff Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        
        /* Navbar styling */
        .navbar {
            width: 100%;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        /* Admin Panel text on the left */
        .navbar .admin-dashboard {
            font-size: 35px;
            font-weight: bold;
        }

        /* Title and subtitle styling */
        .navbar .title-container {
            display: flex;
            flex-direction: column;
            text-align: center;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .navbar h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .navbar h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 300;
            color: #ecf0f1;
            font-style: italic;
        }

        /* Sidebar styling */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            height: 100vh;
            padding-top: 90px;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 15px;
            margin: 10px 0;
            text-align: center;
            background-color: #34495e;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            font-size: 18px;
        }

        /* Hover effect */
        .sidebar ul li:hover {
            background-color: #1abc9c;
            cursor: pointer;
        }

        /* Main content styling */
        .main-content {
            margin-left: 260px;
            padding: 20px;
            padding-top: 80px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        /* Chart container */
        .chart-container {
            width: 80%;
            height: 600px;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
        }

        /* Customer Satisfaction Pie Chart */
        .pie-chart-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .pie-chart-container canvas {
            width: 500px !important;
            height: 500px !important;
            margin: 0 auto;
        }

        .pie-chart-container h3 {
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="admin-dashboard">Staff Dashboard</div>
        <div class="title-container">
            <h1>EduGuide</h1>
            <h2>Achieving Excellence Together</h2>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <li><a href="http://localhost:8012/miniproject/staffservice.php">Service Management</a></li>
            <li><a href="http://localhost:8012/miniproject/userdetails.php">Request Management</a></li>
            <li><a href="http://localhost:8012/miniproject/query.php">View Queries</a></li>
            <li><a href="http://localhost:8012/miniproject/staffreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/transaction.php">Transaction History</a></li>
            <li><a href="stafflogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Customer Interaction Chart -->
        <div class="chart-container">
            <canvas id="interactionChart"></canvas>
        </div>

        <!-- Customer Satisfaction Pie Chart -->
        <div class="pie-chart-container">
            <h3>Customer Satisfaction with Staff Services</h3>
            <canvas id="satisfactionChart"></canvas>
        </div>
    </div>

    <script>
        // Customer Interaction Chart (Bar)
        const interactionCtx = document.getElementById('interactionChart').getContext('2d');
        const interactionChart = new Chart(interactionCtx, {
            type: 'bar',
            data: {
                labels: ['Service 1', 'Service 2', 'Service 3', 'Service 4', 'Service 5'],
                datasets: [{
                    label: 'Interactions',
                    data: [100, 150, 80, 200, 130],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Customer Satisfaction Pie Chart
        const satisfactionCtx = document.getElementById('satisfactionChart').getContext('2d');
        const satisfactionChart = new Chart(satisfactionCtx, {
            type: 'pie',
            data: {
                labels: ['Very Satisfied', 'Satisfied', 'Neutral', 'Dissatisfied', 'Very Dissatisfied'],
                datasets: [{
                    label: 'Customer Satisfaction',
                    data: [50, 30, 10, 5, 5],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(153, 102, 255, 0.2)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 1
                }]
            }
        });
    </script>
</body>

</html>