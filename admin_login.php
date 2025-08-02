<?php
include("connection.php");
session_start();
if(isset($_POST['adm']))
{
  $username=$_POST['username'];
  $password=$_POST['password'];

  $query="SELECT * from admin where a_username='$username' and a_password='$password'";
  
  if(mysqli_num_rows(mysqli_query($conn,$query)))
  {
    $fetch_id="SELECT a_id from admin where a_username='$username'";
    $res=mysqli_query($conn,$fetch_id);
    $row=mysqli_fetch_array($res);
    $_SESSION['admin']=$row['a_id'];
    header("location:admin.php");
  }
  else
  {
    echo "<script>alert('Something is wrong!')</script>";
  }
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin LogIn</title>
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
            <input type="submit" name="adm" value="LOGIN" class="inp" style="cursor:pointer">
          </div>
        </form>
      </div>
</body>
</html>