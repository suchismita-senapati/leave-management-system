<!-- <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

/* Handle Approve / Reject */
if (isset($_POST['action'])) {

    $request_id = intval($_POST['request_id']);
    $comment = mysqli_real_escape_string($conn, $_POST['manager_comment']);
    $action = $_POST['action'];

    // Get leave request (only pending)
    $request_result = mysqli_query($conn,
        "SELECT * FROM leave_requests WHERE id=$request_id AND status='Pending'"
    );

    if ($request_result && mysqli_num_rows($request_result) == 1) {

        $leave = mysqli_fetch_assoc($request_result);

        $user_id = $leave['user_id'];
        $leave_type = $leave['leave_type'];
        $start = strtotime($leave['start_date']);
        $end = strtotime($leave['end_date']);

        // Calculate number of days (inclusive)
        $days = ($end - $start) / (60 * 60 * 24) + 1;

        // Get leave balance
        $balance_result = mysqli_query($conn,
            "SELECT * FROM leave_balance WHERE user_id=$user_id"
        );

        if ($balance_result && mysqli_num_rows($balance_result) == 1) {

            $balance = mysqli_fetch_assoc($balance_result);

            if ($action == "Approve") {

                if ($leave_type == "Vacation") {

                    if ($balance['vacation'] >= $days) {

                        $new_balance = $balance['vacation'] - $days;

                        mysqli_query($conn,
                            "UPDATE leave_balance 
                             SET vacation=$new_balance 
                             WHERE user_id=$user_id"
                        );

                    } else {
                        echo "<p style='color:red;'>Not enough Vacation balance!</p>";
                        goto end;
                    }

                } elseif ($leave_type == "Sick") {

                    if ($balance['sick'] >= $days) {

                        $new_balance = $balance['sick'] - $days;

                        mysqli_query($conn,
                            "UPDATE leave_balance 
                             SET sick=$new_balance 
                             WHERE user_id=$user_id"
                        );

                    } else {
                        echo "<p style='color:red;'>Not enough Sick balance!</p>";
                        goto end;
                    }
                }

                // Update leave request
                mysqli_query($conn,
                    "UPDATE leave_requests 
                     SET status='Approved', manager_comment='$comment'
                     WHERE id=$request_id"
                );

                echo "<p style='color:green;'>Leave Approved Successfully!</p>";

            } elseif ($action == "Reject") {

                mysqli_query($conn,
                    "UPDATE leave_requests 
                     SET status='Rejected', manager_comment='$comment'
                     WHERE id=$request_id"
                );

                echo "<p style='color:red;'>Leave Rejected.</p>";
            }

        } else {
            echo "<p style='color:red;'>Leave balance record not found!</p>";
        }
    }
}

end:

/* Fetch all leave requests */
$result = mysqli_query($conn, "SELECT * FROM leave_requests");
?>

<h2>Manager Dashboard</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Leave Type</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Manager Comment</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo $row['leave_type']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['end_date']; ?></td>
    <td><?php echo $row['reason']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['manager_comment']; ?></td>
    <td>

        <?php if ($row['status'] == "Pending") { ?>

        <form method="post" style="margin:0;">
            <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
            <textarea name="manager_comment" placeholder="Add comment" required></textarea><br><br>
            <button type="submit" name="action" value="Approve">Approve</button>
            <button type="submit" name="action" value="Reject">Reject</button>
        </form>

        <?php } else { ?>
            No Action
        <?php } ?>

    </td>
</tr>
<?php } ?>
</table> -->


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
            background: #e74c3c;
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
            color: #e74c3c;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #e74c3c;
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
            background: #e74c3c;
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