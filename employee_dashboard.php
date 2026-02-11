


<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Get leave balance
$balance_sql = "SELECT * FROM leave_balance WHERE user_id=$user_id";
$balance_result = mysqli_query($conn, $balance_sql);
$balance = mysqli_fetch_assoc($balance_result);

// Get recent requests
$requests_sql = "SELECT * FROM leave_requests WHERE user_id=$user_id ORDER BY created_at DESC LIMIT 5";
$requests = mysqli_query($conn, $requests_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        
        .navbar {
            background: #2980b9;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h2 {
            font-size: 20px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .balance-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .card .number {
            font-size: 40px;
            font-weight: bold;
            color: #2980b9;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .btn:hover {
            background: #1e8449;
        }
        
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        th {
            background: #2980b9;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        
        .status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .approved {
            background: #d4edda;
            color: #155724;
        }
        
        .rejected {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .balance-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Employee Dashboard</h2>
        <div>
            <a href="request_leave.php">Request Leave</a>
            <a href="view_requests.php">My Requests</a>
            <a href="calendar.php">Calendar</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome">
            <h1>Welcome, <?php echo $name; ?>!</h1>
            <p>Manage your leave requests here</p>
            <a href="request_leave.php" class="btn">Request New Leave</a>
        </div>
        
        <div class="balance-cards">
            <div class="card">
                <h3>Vacation Days</h3>
                <div class="number"><?php echo $balance['vacation_days']; ?></div>
                <p>Available</p>
            </div>
            <div class="card">
                <h3>Sick Days</h3>
                <div class="number"><?php echo $balance['sick_days']; ?></div>
                <p>Available</p>
            </div>
            <div class="card">
                <h3>Personal Days</h3>
                <div class="number"><?php echo $balance['personal_days']; ?></div>
                <p>Available</p>
            </div>
        </div>
        
        <h2 style="margin-bottom: 20px;">Recent Requests</h2>
        <table>
            <tr>
                <th>Leave Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Days</th>
                <th>Status</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($requests)): ?>
            <tr>
                <td><?php echo ucfirst($row['leave_type']); ?></td>
                <td><?php echo date('d M Y', strtotime($row['start_date'])); ?></td>
                <td><?php echo date('d M Y', strtotime($row['end_date'])); ?></td>
                <td><?php echo $row['days']; ?></td>
                <td><span class="status <?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>