<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'manager') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$name = $_SESSION['name'];

// Get pending count
$pending_sql = "SELECT COUNT(*) as count FROM leave_requests WHERE status='pending'";
$pending_result = mysqli_query($conn, $pending_sql);
$pending_count = mysqli_fetch_assoc($pending_result)['count'];

// Get all requests
$requests_sql = "SELECT lr.*, u.name as employee_name FROM leave_requests lr 
                 JOIN users u ON lr.user_id = u.id 
                 ORDER BY lr.created_at DESC LIMIT 10";
$requests = mysqli_query($conn, $requests_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard</title>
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
            background: #09183dba;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 40px;
            font-weight: bold;
            color: #3e3526ba;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #09183dba;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        th {
            background: #09183dba;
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
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Manager Dashboard</h2>
        <div>
            <a href="approve_leave.php">Pending Requests</a>
            <a href="calendar.php">Calendar</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome">
            <h1>Welcome, <?php echo $name; ?>!</h1>
            <p>Manage employee leave requests</p>
            <a href="approve_leave.php" class="btn">Review Requests (<?php echo $pending_count; ?> Pending)</a>
        </div>
        
        <h2 style="margin-bottom: 20px;">Recent Activities</h2>
        <table>
            <tr>
                <th>Employee</th>
                <th>Leave Type</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Days</th>
                <th>Status</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($requests)): ?>
            <tr>
                <td><?php echo $row['employee_name']; ?></td>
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