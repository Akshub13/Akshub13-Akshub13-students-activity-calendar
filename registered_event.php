<?php
include("connection.php");
session_start();
if (!isset($_SESSION['stu'])) {
    header("location:index.php");
}

// Fetch student data
$q = "SELECT * FROM student WHERE s_id = $_SESSION[stu]";
$r = mysqli_query($conn, $q);
$d = mysqli_fetch_array($r);
$i_id = $d['i_id']; // Institute ID for the logged-in student

$student_id = $_SESSION['stu'];  // Assuming student is logged in

// Fetch registered events
$query_registered = "SELECT e.* FROM event e 
                     JOIN student_reg sr ON e.e_id = sr.e_id
                     WHERE sr.s_id = $student_id";
$result_registered = mysqli_query($conn, $query_registered);

// Check if query was successful
if (!$result_registered) {
    die("Error in query: " . mysqli_error($conn));
}

// Fetch not-registered events
$query_not_registered = "SELECT e.* FROM event e 
                         LEFT JOIN student_reg sr ON e.e_id = sr.e_id AND sr.s_id = $student_id
                         WHERE sr.e_id IS NULL";
$result_not_registered = mysqli_query($conn, $query_not_registered);

// Check if query was successful
if (!$result_not_registered) {
    die("Error in query: " . mysqli_error($conn));
}
?>

<!-- HTML code to display the tables -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Events</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="student.css">
    <style>
        /* Add your existing table CSS */
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Styling for disabled rows */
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

        /* Show event details on hover */
        .event-name:hover + .event-details {
            display: block;
        }

        .event-details {
            display: none;
            font-size: 12px;
            color: #777;
            margin-top: 5px;
        }

        /* Styling for register link */
        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        a i {
            margin-right: 5px;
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

    <h2 style="text-align:center;">Registered Events</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result_registered)): ?>
            <tr>
                <td class="event-name"><?php echo htmlspecialchars($row['e_name']); ?>
                    <div class="event-details">
                        <?php echo htmlspecialchars($row['e_desc']); ?><br>
                        Date: <?php echo htmlspecialchars($row['e_date']); ?><br>
                        Time: <?php echo htmlspecialchars($row['e_time']); ?>
                    </div>
                </td>
                <td><?php echo htmlspecialchars($row['e_desc']); ?></td>
                <td><?php echo htmlspecialchars($row['e_date']); ?></td>
                <td><?php echo htmlspecialchars($row['e_time']); ?></td>
                <td>Registered</td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2 style="text-align:center;">Not Registered Events</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result_not_registered)): ?>
            <?php
                $event_date = new DateTime($row['e_date']);
                $current_date = new DateTime();
                $is_disabled = ($event_date < $current_date);  // If event date is past, disable
            ?>
            <tr class="<?php echo $is_disabled ? 'disabled' : ''; ?>">
                <td class="event-name"><?php echo htmlspecialchars($row['e_name']); ?>
                    <div class="event-details">
                        <?php echo htmlspecialchars($row['e_desc']); ?><br>
                        Date: <?php echo htmlspecialchars($row['e_date']); ?><br>
                        Time: <?php echo htmlspecialchars($row['e_time']); ?>
                    </div>
                </td>
                <td><?php echo htmlspecialchars($row['e_desc']); ?></td>
                <td><?php echo htmlspecialchars($row['e_date']); ?></td>
                <td><?php echo htmlspecialchars($row['e_time']); ?></td>
                <td>
                    <?php if (!$is_disabled): ?>
                        <a href="event_reg.php?eid=<?php echo $row['e_id']; ?>&sid=<?php echo $student_id; ?>">
                            <i class="fas fa-check-circle"></i> Register
                        </a>
                    <?php else: ?>
                        <span>Completed</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
