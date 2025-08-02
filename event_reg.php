<?php
include("connection.php");
session_start();
if(!isset($_SESSION['stu']))
{
  header("location:index.php");
}

$q = "SELECT * FROM student WHERE s_id = $_SESSION[stu]";
$r = mysqli_query($conn, $q);
$d = mysqli_fetch_array($r);

$eid=$_GET['eid'];
$sid=$_GET['sid'];

if(isset($_POST['reg']))
{
    require("connection.php");
    $email=$_POST['email'];
    $sql="insert into student_reg (e_id,s_id,sr_mail) values ('$eid','$sid','$email')";
    mysqli_query($conn,$sql);

    echo"<script>alert('Registered Successfully!')</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
    <link rel="stylesheet" href="student.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
.popup {
  position: relative;
  width: 320px;
  padding: 30px;
  height: fit-content;
  background: #FFFFFF;
  box-shadow: 0px 187px 75px rgba(0, 0, 0, 0.01), 0px 105px 63px rgba(0, 0, 0, 0.05), 0px 47px 47px rgba(0, 0, 0, 0.09), 0px 12px 26px rgba(0, 0, 0, 0.1), 0px 0px 0px rgba(0, 0, 0, 0.1);
  border-radius: 13px;
  margin:auto;
  margin-top:10%;
}

.form {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  padding: 20px;
  gap: 20px;
}

.note {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.title {
  font-style: normal;
  font-weight: 700;
  font-size: 23px;
  line-height: 24px;
  color: #2B2B2F;
}

.subtitle {
  font-style: normal;
  font-weight: 600;
  font-size: 17px;
  line-height: 18px;
  color: #5F5D6B;
}

.input_field {
  width: 100%;
  height: 42px;
  padding: 0 0 0 12px;
  border-radius: 5px;
  outline: none;
  border: 1px solid #e5e5e5;
  filter: drop-shadow(0px 1px 0px #efefef)
    drop-shadow(0px 1px 0.5px rgba(239, 239, 239, 0.5));
  transition: all 0.3s cubic-bezier(0.15, 0.83, 0.66, 1);
}

.input_field:focus {
  border: 1px solid transparent;
  box-shadow: 0px 0px 0px 1px #2B2B2F;
  background-color: transparent;
}

.form button.submit {
  display: flex;
  flex-direction: row;
  justify-content: center;
  align-items: center;
  padding: 10px 18px;
  gap: 10px;
  width: 100%;
  height: 42px;
  background: linear-gradient(180deg, #4480FF 0%, #115DFC 50%, #0550ED 100%);
  box-shadow: 0px 0.5px 0.5px #EFEFEF, 0px 1px 0.5px rgba(239, 239, 239, 0.5);
  border-radius: 5px;
  border: 0;
  font-style: normal;
  font-weight: 600;
  font-size: 12px;
  line-height: 15px;
  color: #ffffff;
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
                <span id="usernameDisplay" style="cursor: pointer;"><?php echo $d['s_name'];?></span> 
                <a href="s_logout.php"><h1>LOGOUT</h1></a> 
            </div>
        </div>

        <div class="popup">
            <form class="form" method="POST">
                <div class="note">
                    <label class="title">Register Here</label>
                    <span class="subtitle">Enter your correct Mail to register in the event.</span>
                </div>
                <input placeholder="Enter your e-mail" title="Enter your e-mail" name="email" type="email" class="input_field">
                <button class="submit" name="reg" style="cursor:pointer">Register</button>
            </form>
        </div>
    </div>
</body>
</html>