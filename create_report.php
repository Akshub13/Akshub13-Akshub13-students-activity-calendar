<?php
include("connection.php");
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['ins'])) {
    header("location:index.php");
}

// Fetch institute details using the session's institute ID
$iid=$_GET['iid'];
$eid=$_GET['eid'];

$s="SELECT * from event where i_id=$iid and e_id=$eid";
$r=$conn->query($s);
$row=$r->fetch_assoc();
$ename=$row['e_name'];
$edesc=$row['e_desc'];
$edate=$row['e_date'];
$etime=$row['e_time'];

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


// creating pdf-----------------------------------

if (isset($_POST['report'])) {
    $rname = $_POST['rname'];
    $rdes = $_POST['rdes'];
    $rdate = $_POST['rdate'];
    $rtime = $_POST['rtime'];
    
    // Include FPDF library for PDF generation
    require('C:\xampp\htdocs\Student Activity Calender\fpdf186\fpdf.php');
    
    // Create PDF instance
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    
    // Add content to PDF
    $pdf->Cell(40, 10, "Event Report");
    $pdf->Ln(10);
    $pdf->Cell(40, 10, "Event Name: $ename");
    $pdf->Ln(10);
    $pdf->Cell(40, 10, "Description: $edesc");
    $pdf->Ln(10);
    $pdf->Cell(40, 10, "Date: $edate");
    $pdf->Ln(10);
    $pdf->Cell(40, 10, "Time: $etime");
    
    // Output PDF to a string
    $pdfOutput = $pdf->Output('S'); // S means output to a string
    
    // Insert report data into database
    $insert = "INSERT INTO report(i_id, e_id, re_name, re_desc, re_date, re_time, re_report) 
               VALUES ('$iid', '$eid', '$rname', '$rdes', '$rdate', '$rtime', ?)";
    $stmt = $conn->prepare($insert);
    $stmt->bind_param("s", $pdfOutput); // Bind PDF as string to insert
    $stmt->execute();

    echo "<script>alert('Report Created!');</script>";
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Events</title>
  <link rel="stylesheet" href="ins_all_events.css">
  <link rel="stylesheet" href="create_report.css">
  <script src="https://cdn.tailwindcss.com"></script>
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
                        👋 <?php echo $show['i_name']; ?>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-gray-500" style="font:bold;color:white;">
                    <?php echo $dis['i_address']; ?>
                </div>
            <div class="text-gray-500" style="font:bold;color:white">
                <?php $current_day = date('l')."\n"; echo $current_day; echo date("d-m-y");?>
            </div>
        </div>
    </div>
    <div class="all_events">
        <h3>Create Report</h3>

        <div class="form-container">

        <form id="eventReportForm" method="POST">
            <div class="form-row">
                <label for="eventName">Event Name:</label>
                <input type="text" id="eventName" name="rname" required value="<?php echo $ename?>">
            </div>

            <div class="form-row">
                <label for="eventDescription">Description:</label>
                <textarea id="eventDescription" name="rdes" required><?php echo htmlspecialchars($edesc); ?></textarea>
            </div>
            <div class="form-row">
                <label for="eventDate">Date:</label>
                <input type="date" id="eventDate" name="rdate" required value="<?php echo $edate?>">

                <label for="eventTime">Time:</label>
                <input type="time" id="eventTime" name="rtime" required value="<?php echo $etime?>">
            </div>

            <button type="submit" class='btn' name="report">Submit Report</button>
        </form>
        <div id="formMessage"></div>
    </div>
    </div>
    </div>
</body>
</html>
