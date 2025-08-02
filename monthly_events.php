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


$currentMonth = date('m');  // Current month
$currentYear = date('Y');   // Current year
$today = date('Y-m-d');     // Today's date
// Query to get events for the current month and year
$query = "SELECT * FROM event 
          WHERE MONTH(e_date) = $currentMonth 
          AND YEAR(e_date) = $currentYear 
          AND i_id = $i_id"; // Assuming $i_id is the institute ID

$result = mysqli_query($conn, $query);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Events</title>
    <link rel="stylesheet" href="student.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .logout-button {
            display: inline-block;
            margin-left: 10px; 
        }
        table {
    width: 80%;
    max-width: 1000px; 
    margin: 50px 0px 50px 250px;  
    border-collapse: collapse;  
    background-color: white;  
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);  
    border-radius: 8px;  }

th {
    padding: 12px 15px;
    text-align: left; 
    background-color: #007bff; 
    color: black;
    font-size: 16px;
}

td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd; 
}

tr:hover {
    background-color: #f1f1f1;
}

a {
    color: #007bff;
    text-decoration: none; 
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

.disabled {
    background-color: #f9f9f9;
    color: #aaa;
}

.disabled td {
    text-decoration: line-through;
}

.disabled a {
    pointer-events: none;
    color: #ccc;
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
        
        <?php
if ($result && mysqli_num_rows($result) > 0) {
    // Start the table
    echo "<table border='1' style='border-collapse: collapse;' class='t1'>";
    echo "<tr><th>Name</th><th>Description</th><th>Date</th><th>Time</th><th>Action</th></tr>";

    // Loop through the events
    while ($row = mysqli_fetch_assoc($result)) {
        // Check if the event date is in the past
        $event_date = $row['e_date'];
        $is_event_past = ($event_date < $today);  // Check if event date is in the past
        
        // If the event is in the past, add the 'disabled' CSS class
        $disabled_class = $is_event_past ? 'disabled' : '';
        
        // Start the table row
        echo "<tr class='$disabled_class'>";  // Add the class if event is past
        echo "<td>" . htmlspecialchars($row['e_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['e_desc']) . "</td>";
        echo "<td>" . htmlspecialchars($row['e_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['e_time']) . "</td>";
        
        // If the event is not past, show the "Register" link, else show "Completed"
        if ($is_event_past) {
            echo "<td>Completed</td>";
        } else {
            echo "<td><a href='event_reg.php?eid=" . $row['e_id'] . "&sid=" . $d['s_id'] . "'>Register</a></td>";
        }
        
        // End the table row
        echo "</tr>";
    }

    // End the table
    echo "</table>";
} else {
    echo "No events found for this month.";
}
?>

    </div>
</body>
</html>
