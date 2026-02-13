<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get approved leaves
if ($role == 'manager') {
    $sql = "SELECT lr.*, u.name FROM leave_requests lr 
            JOIN users u ON lr.user_id = u.id 
            WHERE lr.status='approved'";
} else {
    $sql = "SELECT lr.*, u.name FROM leave_requests lr 
            JOIN users u ON lr.user_id = u.id 
            WHERE lr.user_id=$user_id AND lr.status='approved'";
}

$result = mysqli_query($conn, $sql);
$events = [];

while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'title' => $row['name'] . ' - ' . ucfirst($row['leave_type']),
        'start' => $row['start_date'],
        'end' => date('Y-m-d', strtotime($row['end_date'] . ' +1 day'))
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave Calendar</title>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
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
            background: <?php echo $role == 'manager' ? '#09183dba' : '#2980b9'; ?>;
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
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h2 {
            margin-bottom: 30px;
            color: #333;
        }
        
        #calendar {
            max-width: 100%;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Leave Calendar</h2>
        <div>
            <?php if($role == 'employee'): ?>
                <a href="employee_dashboard.php">Dashboard</a>
                <a href="request_leave.php">New Request</a>
            <?php else: ?>
                <a href="manager_dashboard.php">Dashboard</a>
                <a href="approve_leave.php">Pending</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <h2>Employee Leave Schedule</h2>
        <div id="calendar"></div>
    </div>
    
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: <?php echo json_encode($events); ?>,
                height: 'auto'
            });
            
            calendar.render();
        });
    </script>
</body>
</html>