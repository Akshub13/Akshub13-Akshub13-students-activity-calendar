<?php
include("connection.php");
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['ins'])) {
    header("location:index.php");
}




$name = "SELECT i_name FROM institute WHERE i_id = $_SESSION[ins]";
$res = mysqli_query($conn, $name);
$show = mysqli_fetch_array($res);

$address = "SELECT i_address FROM institute WHERE i_id = $_SESSION[ins]";
$exe= mysqli_query($conn, $address);
$dis = mysqli_fetch_array($exe);

$today = date('Y-m-d');  // Format: 2024-12-14
$today_event = "SELECT * FROM event WHERE e_date = '$today' AND i_id = $_SESSION[ins]";
$x=mysqli_query($conn,$today_event);

$currentMonth = date('m');
$currentYear = date('Y');   
$query = "SELECT * FROM event WHERE MONTH(e_date) = $currentMonth AND YEAR(e_date) = $currentYear and i_id = $_SESSION[ins]";
$result=mysqli_query($conn,$query);

$query="SELECT i_id from event where i_id=$_SESSION[ins]";
$res = mysqli_query($conn, $query);
$d = mysqli_fetch_array($res);


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Events</title>
  <link rel="stylesheet" href="ins_all_events.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- FullCalendar -->
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="flex justify-center items-center min-h-screen" style="background-image:url('institutebg.jpeg');backdrop-filter: blur(10px);">
    <div class="bg-white w-full max-w-6xl p-8 rounded-lg shadow-lg" style="background-color: rgba(255, 255, 255, 0.5);">
    <div class="flex justify-between items-center mb-6">
            <div class="text-xl font-bold">
                Student Activity Calender
            </div>

            <div class="text-xl font-bold">
                <a href="i_logout.php">LOGOUT</a>
            </div>
        </div>
        <div class="flex justify-between items-center mb-6" style="background:black;color:white;border-radius:15px;padding:10px">
            <div class="flex items-center">
                <div>
                    <div class="text-lg font-bold">
                        👋 <?php echo $show['i_name'];?>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-gray-500" style="font:bold;color:white;">
                    <?php echo $dis['i_address'];?>
                </div>
            <div class="text-gray-500" style="font:bold;color:white">
                <?php $current_day = date('l')."\n"; echo $current_day; echo date("d-m-y");?>
            </div>
        </div>
    </div>
    <div class="all_events">
    <table class="min-w-full bg-white border border-gray-300">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2 font-semibold text-sm text-gray-700">Event Name</th>
                <th class="px-4 py-2 font-semibold text-sm text-gray-700">Event Description</th>
                <th class="px-4 py-2 font-semibold text-sm text-gray-700">Event Date</th>
                <th class="px-4 py-2 font-semibold text-sm text-gray-700">Event Time</th>
                <th class="px-4 py-2 font-semibold text-sm text-gray-700">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query="SELECT * from event where i_id=$_SESSION[ins]";
            $data=mysqli_query($conn,$query);

            // Check if any events were found
            if ($data->num_rows > 0) {
                // Loop through each event and display it in a table row
                while ($row = $data->fetch_assoc()) {
                    ?>
                    <tr>
                        <td class="px-4 py-2 border-b"><?php echo htmlspecialchars($row['e_name']); ?></td>
                        <td class="px-4 py-2 border-b"><?php echo htmlspecialchars($row['e_desc']); ?></td>
                        <td class="px-4 py-2 border-b"><?php echo date('d/m/Y', strtotime($row['e_date'])); ?></td>
                        <td class="px-4 py-2 border-b"><?php echo date('g:i A', strtotime($row['e_time'])); ?></td>
                        <td class="px-4 py-2 border-b">
                            <a href="create_report.php?eid=<?php echo $row['e_id']; ?>&iid=<?php echo $d['i_id']?>" class="text-blue-500 hover:text-blue-700">Create</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                // If no events were found, display a message
                echo "<tr><td colspan='3' class='px-4 py-2 text-center'>No events found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
    </div>
</body>
</html>
