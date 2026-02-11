<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Get balance
$balance_sql = "SELECT * FROM leave_balance WHERE user_id=$user_id";
$balance_result = mysqli_query($conn, $balance_sql);
$balance = mysqli_fetch_assoc($balance_result);

if (isset($_POST['submit'])) {
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];
    
    // Calculate days
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $days = $end->diff($start)->days + 1;
    
    // Check balance
    $available = 0;
    if ($leave_type == 'vacation') $available = $balance['vacation_days'];
    if ($leave_type == 'sick') $available = $balance['sick_days'];
    if ($leave_type == 'personal') $available = $balance['personal_days'];
    
    if ($days > $available) {
        $error = "Not enough leave balance! You have only $available days.";
    } else {
        $sql = "INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, days, reason) 
                VALUES ($user_id, '$leave_type', '$start_date', '$end_date', $days, '$reason')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Leave request submitted successfully!";
        } else {
            $error = "Failed to submit request!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Leave</title>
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
        
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h2 {
            margin-bottom: 30px;
            color: #333;
        }
        
        .balance-info {
            background: #e8f4f8;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .balance-info p {
            margin: 5px 0;
            color: #2980b9;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        
        button:hover {
            background: #1e8449;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Request Leave</h2>
        <div>
            <a href="employee_dashboard.php">Dashboard</a>
            <a href="view_requests.php">My Requests</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <h2>Submit Leave Request</h2>
        
        <div class="balance-info">
            <p><strong>Your Leave Balance:</strong></p>
            <p>Vacation: <?php echo $balance['vacation_days']; ?> days</p>
            <p>Sick: <?php echo $balance['sick_days']; ?> days</p>
            <p>Personal: <?php echo $balance['personal_days']; ?> days</p>
        </div>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Leave Type *</label>
            <select name="leave_type" required>
                <option value="">Select Type</option>
                <option value="vacation">Vacation</option>
                <option value="sick">Sick Leave</option>
                <option value="personal">Personal</option>
            </select>
            
            <label>Start Date *</label>
            <input type="date" name="start_date" required min="<?php echo date('Y-m-d'); ?>">
            
            <label>End Date *</label>
            <input type="date" name="end_date" required min="<?php echo date('Y-m-d'); ?>">
            
            <label>Reason *</label>
            <textarea name="reason" rows="4" required placeholder="Enter reason for leave..."></textarea>
            
            <button type="submit" name="submit">Submit Request</button>
        </form>
    </div>
</body>
</html>