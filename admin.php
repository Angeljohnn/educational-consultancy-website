<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGuide Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            background-color: #f4f6f9;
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
            padding-top: 100px;
            width: calc(100% - 260px);
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Chart container */
        .chart-container {
            width: 80%;
            height: 400px;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
        }

        /* Widget container */
        .widget-container {
            display: flex;
            justify-content: space-around;
            width: 100%;
            margin-top: 30px;
        }

        /* Individual Widget */
        .widget {
            width: 30%;
            background-color: #f1f1f1;
            border-radius: 10px;
            margin: 10px;
            padding: 20px;
            text-align: center;
            color: white;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, background-color 0.3s ease;
            cursor: pointer;
        }

        /* Specific Widget Colors */
        .widget.red {
            background-color: #e74c3c;
        }

        .widget.green {
            background-color: #2ecc71;
        }

        /* Hover Effect */
        .widget:hover {
            transform: translateY(-5px);
        }

        /* Widget Content */
        .widget .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .widget .title {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .widget .info {
            font-size: 20px;
        }

        /* Monthly Earnings Widget */
        .earnings-widget {
            width: 60%;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            text-align: center;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
        }

        .earnings-widget h3 {
            margin-bottom: 20px;
        }

        .earnings-widget .stats {
            margin-top: 20px;
            text-align: left;
            color: #333;
        }

        .earnings-widget .stats p {
            font-size: 18px;
            margin: 5px 0;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="admin-dashboard">Admin Panel</div>
        <div class="title-container">
            <h1>EduGuide</h1>
            <h2>Achieving Excellence Together</h2>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <li><a href="http://localhost:8012/miniproject/staffdata.php">Staff Management</a></li>
            <li><a href="http://localhost:8012/miniproject/adminreview.php">Service Management</a></li>
            <li><a href="http://localhost:8012/miniproject/adminreview.php">Reviews</a></li>
            <li><a href="http://localhost:8012/miniproject/admintran.php">Transaction History</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="chart-container">
            <canvas id="myChart"></canvas>
        </div>

        <!-- Widget Container -->
        <div class="widget-container">
            <div class="widget red">
                <i class="fa fa-users icon"></i>
                <div class="title">Staff</div>
                <div class="info">10 Total Staff</div>
            </div>
            <div class="widget green">
                <i class="fa fa-briefcase icon"></i>
                <div class="title">Services</div>
                <div class="info">6 Active Services</div>
            </div>
            <div class="widget green">
                <i class="fa fa-dollar icon"></i>
                <div class="title">Revenue</div>
                <div class="info">$10,000</div>
            </div>
        </div>

        <!-- Monthly Earnings Widget -->
        <div class="earnings-widget">
            <h3>Earnings in Month</h3>
            <canvas id="monthlyEarningsChart"></canvas>
            <div class="stats">
                <p>Total Revenue: $10,000</p>
                <p>Services: 5</p>
                <p>Staff: 10</p>
            </div>
        </div>

    </div>

    <script>
        // Chart.js initialization
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June','July','August','September'],
                datasets: [{
                    label: 'Revenue',
                    data: [12000, 19000, 3000, 5000, 4000, 8000,8000,12000,18000],
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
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


        const monthlyCtx = document.getElementById('monthlyEarningsChart').getContext('2d');
        const monthlyEarningsChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Earnings',
                    data: [2000, 3000, 4000, 5000],
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderColor: 'rgba(255, 99, 132, 1)',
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
    </script>
</body>

</html>
