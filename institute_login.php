<?php
include("connection.php");
session_start();
if(isset($_POST['inst']))
{
  $username=$_POST['username'];
  $password=$_POST['password'];
  $query="SELECT * from institute where i_username='$username' and i_password='$password'";
  
  if(mysqli_num_rows(mysqli_query($conn,$query)))
  {
    $fetch_id="SELECT i_id from institute where i_username='$username'";
    $res=mysqli_query($conn,$fetch_id);
    $row=mysqli_fetch_array($res);
    $_SESSION['ins']=$row['i_id'];
    header("location:institute.php");
  }
  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute LogIn</title>
    <link rel="stylesheet" href="institute_login.css">
    <link rel="stylesheet" href="style.css">
</head>
<body >
    <div class="wrapper">
        <div class="title"><span>LOGIN FORM</span></div>
        <form action="#" method="POST" autocomplete="off">
          <div class="row">
            <input type="text" name="username" id="" placeholder="Username" required>
          </div>
          <div class="row">
            <input type="password" name="password" id="" placeholder="Password" required>
          </div>
          
          <div class="row button">
            <input type="submit" name="inst" value="LOGIN" class="inp" style="cursor:pointer">
          </div>
          <div class="signup-link">New To This? <a href="ins.php">Sign Up Now</a></div>
        </form>
      </div>
</body>
</html>