<?php
include("connection.php");
session_start();
if(!isset($_SESSION['admin']))
{
  header("location:admin_login.php");
}
error_reporting(0);

// Fetch admin data
$q = "SELECT * FROM admin WHERE a_id = $_SESSION[admin]";
$r = mysqli_query($conn, $q);
$d = mysqli_fetch_array($r);

// Fetch institute data
$i = "SELECT count(*) as ins_count FROM institute";
$ir = mysqli_query($conn, $i);
$ins_count = 0;
if ($ir && $rows = mysqli_fetch_assoc($ir)) {
    $ins_count = $rows['ins_count'];
}

// Fetch student data
$s = "SELECT count(*) as stud_count FROM student";
$sr = mysqli_query($conn, $s);
$stud_count = 0;
if ($sr && $rows = mysqli_fetch_assoc($sr)) {
    $stud_count = $rows['stud_count'];
}

// Fetch event data
$e = "SELECT count(*) as event_count FROM event";
$er = mysqli_query($conn, $e);
$event_count = 0;
if ($er && $rows = mysqli_fetch_assoc($er)) {
    $event_count = $rows['event_count'];
}

if(isset($_POST['display']))
{
$id=$_POST['institute'];

$sql="SELECT * from event where i_id=$id";
$res=mysqli_query($conn,$sql);

$student="SELECT * from student where i_id=$id";
$output=mysqli_query($conn,$student);

}

$contact="SELECT * from contact";
$c=mysqli_query($conn,$contact);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <a href="a_logout.php">LOGOUT</a>
        </div>
        <div class="card">
            <h2>Welcome <?php echo $d['a_name']?></h2>
            <p>Your one-stop solution for managing connections and overseeing operations.</p>
        </div>
        <div class="mini-tabs">
            <div class="mini-tab">
                All Institutes
                <div class="count"><?php echo $ins_count;?></div>
            </div>
            <div class="mini-tab">
                All Students
                <div class="count"><?php echo $stud_count;?></div>
            </div>
            <div class="mini-tab">
                All Events
                <div class="count"><?php echo $event_count;?></div>
            </div>
        </div>
        
        <div class="mini-tabs">
            <form  method="POST" class="search">
            <select name="institute" class="search">
            <?php
              include("connection.php");
              $query="select * from institute";
              $result=mysqli_query($conn,$query);
              foreach($result as $out)
              {
                echo "<option value=$out[i_id] class='search_field'>$out[i_name]</option>";
              }
              
            ?>
            </select>
            <button type="submit" name="display" class="btn">Search</button>
            </form>
            <?php
            
            ?>
        </div>

        <div class="mini-tabs" style="padding:20px;">
            <div class="recent-activity">
                <h3>All Events</h3>
                <?php
                
                if ($res && mysqli_num_rows($res) > 0) {
                    echo "<table border='1' style='border-collapse: collapse;' class='t1'>";
                    echo "<tr><th>Name</th><th>Description</th><th>Date</th><th>Time</th></tr>";

                    // Loop through the events
                    while ($row = mysqli_fetch_assoc($res)) {
                        
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['e_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['e_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['e_desc']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['e_time']) . "</td>";
                        echo "</tr>";
                    }
                }else
                echo "No Events Found!";
                echo "</table>";
                ?>
            </div>

            <div class="recent-activity">
                <h3>All Students</h3>
                <?php
                if (mysqli_num_rows($output) > 0) {
                    echo "<table border='1' style='border-collapse: collapse;' class='t1'>";
                    echo "<tr><th>Name</th><th>Course</th><th>Address</th><th>Mobile</th><th>Email</th></tr>";
                    while ($row1 = mysqli_fetch_assoc($output)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row1['s_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['s_course']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['s_address']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['s_email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row1['s_mobile']) . "</td>";
                        echo "</tr>";
                    }
                }
                else
                echo "No Students Found!";
                echo "</table>";
                ?>
            </div>
        </div>

        
        <div class="mini-tabs">
            <div class="recent-activity"  style="padding:20px;">
                <h3>Customer Contact Entries</h3>
                <?php
                
                if ($c && mysqli_num_rows($c) > 0) {
                    echo "<table border='1' style='border-collapse: collapse;' class='t1'>";
                    echo "<tr><th>Name</th><th>Phone No.</th><th>Email</th><th>Message</th></tr>";

                    // Loop through the events
                    while ($display = mysqli_fetch_assoc($c)) {
                        
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($display['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($display['phone']) . "</td>";
                        echo "<td>" . htmlspecialchars($display['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($display['message']) . "</td>";
                        echo "</tr>";
                    }
                }else
                echo "No Entries Found!";
                echo "</table>";
                ?>

            </div>
        </div>

    </div>
</body>
</html>