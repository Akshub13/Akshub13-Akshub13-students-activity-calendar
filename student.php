<?php
include("connection.php");
session_start();
if (!isset($_SESSION['stu'])) {
    header("location:index.php");
    exit();
}

// Fetch student data
$q = "SELECT * FROM student WHERE s_id = $_SESSION[stu]";
$r = mysqli_query($conn, $q);
$d = mysqli_fetch_array($r);
$i_id = $d['i_id']; // Institute ID for the logged-in student

// Today's date
$today = date('Y-m-d');  
$q = "SELECT count(*) AS event_count FROM event WHERE e_date = '$today' AND i_id = $i_id";
$r = mysqli_query($conn, $q);
$event_count = 0;  // Default value if no events found
if ($r && $row = mysqli_fetch_assoc($r)) {
    $event_count = $row['event_count'];
}

// Monthly events
$currentMonth = date('m');
$currentYear = date('Y');   
$query = "SELECT count(*) AS monthly_count FROM event WHERE MONTH(e_date) = $currentMonth AND YEAR(e_date) = $currentYear AND i_id = $i_id";
$result = mysqli_query($conn, $query);
$monthly_count = 0;
if ($result && $rows = mysqli_fetch_assoc($result)) {
    $monthly_count = $rows['monthly_count'];
}

// Registered events count
$count = "SELECT COUNT(sr.e_id) AS reg_count FROM student_reg sr JOIN student stu ON sr.s_id = stu.s_id WHERE stu.s_id = $_SESSION[stu] AND stu.i_id = $i_id";
$c_result = mysqli_query($conn, $count);
$reg_count = 0;
if ($c_result && $rows = mysqli_fetch_assoc($c_result)) {
    $reg_count = $rows['reg_count'];
}

// Not registered events count
$not = "SELECT COUNT(e.e_id) AS not_registered_count FROM event e LEFT JOIN student_reg sr ON e.e_id = sr.e_id AND sr.s_id = $_SESSION[stu] WHERE sr.e_id IS NULL AND e.i_id = $i_id";
$n_result = mysqli_query($conn, $not);
$not_registered_count = 0;
if ($n_result && $r = mysqli_fetch_assoc($n_result)) {
    $not_registered_count = $r['not_registered_count'];
}

// Upcoming events in the current week
$currentWeek = date('W');  // Current week number
$currentYear = date('Y');  // Current year
$today = date('Y-m-d');    // Current date in 'YYYY-MM-DD' format
$query = "SELECT * FROM event 
          WHERE WEEK(e_date, 1) = $currentWeek 
          AND YEAR(e_date) = $currentYear 
          AND i_id = $i_id 
          AND e_date >= '$today'";  // Exclude events with dates before today

$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="student.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        button {
            cursor: pointer;
            padding: 10px 15px;
            border: none;
            background-color: #007BFF;
            color: white;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .email-input {
            display: none; 
            margin-top: 10px;
        }

        .success-message {
            color: green;
            margin-top: 10px;
        }

        .logout-button {
            display: inline-block;
            margin-left: 10px; 
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="header">
            <div class="header-content">
                <span class="calendar-title"><b>Student Activity Calendar</b></span>
            </div>
            <div class="user-info">
                <span id="usernameDisplay" style="cursor: pointer;"><?php echo htmlspecialchars($d['s_name']); ?></span> 
                <a href="s_logout.php"><h1>LOGOUT</h1></a> 
            </div>
        </div>
        <div class="dashboard">
            <h2>Dashboard</h2>
            <div class="metrics">
                <div class="metric">
                    <h3>Today's Total Events</h3>
                    <div class="value" id="totalEvents"><?php echo $event_count > 0 ? $event_count : "No Events Today!"; ?></div> 
                </div>
                <div class="metric">
                    <a href="monthly_events.php">
                    <h3>Total Events in the Month</h3>
                    <div class="value" id="totalEventsInMonth"><?php echo $monthly_count > 0 ? $monthly_count : "No Events In This Month!"; ?></div></a>
                </div>
                <div class="metric">
                    <a href="registered_event.php">
                    <h3>Registered Events</h3>
                    <div class="value"><?php echo $reg_count > 0 ? $reg_count : "Not Registered For Any Event"; ?></div></a>
                </div>
            </div>
            <div class="recent-activity">
                <h3>Upcoming Events</h3>
                <?php
if ($result && mysqli_num_rows($result) > 0) {
    // Start the table
    echo "<table border='1' style='border-collapse: collapse;' class='t1'>";
    echo "<tr><th>Name</th><th>Description</th><th>Date</th><th>Time</th><th>Action</th></tr>";

    // Loop through the events
    while ($row = mysqli_fetch_assoc($result)) {
        // Check if the event date is greater than or equal to today's date
        $event_date = $row['e_date'];
        if ($event_date >= $today) {  // Only show events happening today or in the future
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['e_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['e_desc']) . "</td>";
            echo "<td>" . htmlspecialchars($row['e_date']) . "</td>";
            echo "<td>" . htmlspecialchars($row['e_time']) . "</td>";
            echo "<td><a href='event_reg.php?eid=" . $row['e_id'] . "&sid=" . $d['s_id'] . "'>Register</a></td>";
            echo "</tr>";
        }
    }

    // End the table
    echo "</table>";
} else {
    echo "No events found for the current week.";
}
?>
            </div>
        </div>
    </div>
</body>
</html>
