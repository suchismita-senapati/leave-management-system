<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'manager') {
    header("Location: login.php");
    exit();
}

include 'db.php';

$success = "";
$error = "";

// Handle approve/reject
if (isset($_POST['action'])) {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];
    $comment = $_POST['comment'];
    
    $status = ($action == 'approve') ? 'approved' : 'rejected';
    
    // Get request details
    $request_sql = "SELECT lr.*, lb.vacation_days, lb.sick_days, lb.personal_days 
                    FROM leave_requests lr 
                    JOIN leave_balance lb ON lr.user_id = lb.user_id 
                    WHERE lr.id=$request_id";
    $request_result = mysqli_query($conn, $request_sql);
    $request = mysqli_fetch_assoc($request_result);
    
    // Update request
    $update_sql = "UPDATE leave_requests SET status='$status', manager_comment='$comment' WHERE id=$request_id";
    
    if (mysqli_query($conn, $update_sql)) {
        // If approved, deduct balance
        if ($status == 'approved') {
            $leave_type = $request['leave_type'];
            $days = $request['days'];
            $user_id = $request['user_id'];
            
            if ($leave_type == 'vacation') {
                $new_balance = $request['vacation_days'] - $days;
                mysqli_query($conn, "UPDATE leave_balance SET vacation_days=$new_balance WHERE user_id=$user_id");
            } elseif ($leave_type == 'sick') {
                $new_balance = $request['sick_days'] - $days;
                mysqli_query($conn, "UPDATE leave_balance SET sick_days=$new_balance WHERE user_id=$user_id");
            } elseif ($leave_type == 'personal') {
                $new_balance = $request['personal_days'] - $days;
                mysqli_query($conn, "UPDATE leave_balance SET personal_days=$new_balance WHERE user_id=$user_id");
            }
        }
        
        $success = "Request " . $status . " successfully!";
    } else {
        $error = "Failed to process request!";
    }
}

// Get pending requests
$pending_sql = "SELECT lr.*, u.name as employee_name, u.email 
                FROM leave_requests lr 
                JOIN users u ON lr.user_id = u.id 
                WHERE lr.status='pending' 
                ORDER BY lr.created_at ASC";
$pending_requests = mysqli_query($conn, $pending_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Approve Leave</title>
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
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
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
        
        .request-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .request-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .request-header h3 {
            color: #333;
        }
        
        .request-details {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .detail-item strong {
            display: block;
            color: #666;
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .reason {
            background: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        textarea {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
        }
        
        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .approve {
            background: #27ae60;
            color: white;
        }
        
        .reject {
            background: #e74c3c;
            color: white;
        }
        
        .no-requests {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 10px;
            color: #999;
        }

        @media (max-width: 768px) {
            .request-details {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Pending Leave Requests</h2>
        <div>
            <a href="manager_dashboard.php">Dashboard</a>
            <a href="calendar.php">Calendar</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <h1 style="margin-bottom: 30px;">Review Leave Requests</h1>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (mysqli_num_rows($pending_requests) > 0): ?>
            <?php while($request = mysqli_fetch_assoc($pending_requests)): ?>
                <div class="request-card">
                    <div class="request-header">
                        <div>
                            <h3><?php echo $request['employee_name']; ?></h3>
                            <p style="color: #666;"><?php echo $request['email']; ?></p>
                        </div>
                        <p style="color: #999;">Requested on: <?php echo date('d M Y', strtotime($request['created_at'])); ?></p>
                    </div>
                    
                    <div class="request-details">
                        <div class="detail-item">
                            <strong>Leave Type</strong>
                            <?php echo ucfirst($request['leave_type']); ?>
                        </div>
                        <div class="detail-item">
                            <strong>Start Date</strong>
                            <?php echo date('d M Y', strtotime($request['start_date'])); ?>
                        </div>
                        <div class="detail-item">
                            <strong>End Date</strong>
                            <?php echo date('d M Y', strtotime($request['end_date'])); ?>
                        </div>
                        <div class="detail-item">
                            <strong>Total Days</strong>
                            <?php echo $request['days']; ?> days
                        </div>
                    </div>
                    
                    <div class="reason">
                        <strong style="display: block; margin-bottom: 10px; color: #555;">Reason:</strong>
                        <?php echo $request['reason']; ?>
                    </div>
                    
                    <form method="POST">
                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                        <div class="actions">
                            <textarea name="comment" placeholder="Add your comment (optional)"></textarea>
                            <button type="submit" name="action" value="approve" class="approve">Approve</button>
                            <button type="submit" name="action" value="reject" class="reject">Reject</button>
                        </div>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-requests">
                <h2>No Pending Requests</h2>
                <p>All requests have been reviewed!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>