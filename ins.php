<?php
include("connection.php");
if(isset($_POST['reg']))
{
    require("connection.php");
    $name=$_POST['instituteName'];
    $add=$_POST['instituteaddress'];
    $username=$_POST['instituteusername'];
    $password=$_POST['institutepassword'];

    $sql="insert into institute (i_,name,i_address,i_username,i_password) values ('$name','$add','$username','$password')";
    mysqli_query($conn,$sql);

    echo"<script>alert('Regestered Successfully!')</script>";
    heder("loaction:institute_login.php");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("adminbg.jpeg");
            background-size: 70%, auto; 
            background-position: center; 
            background-repeat: no-repeat; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Full height of the viewport */
            margin: 0;
            color: #fff;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #28a745;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            text-align: left;
        }
        input[type="text"], input[type="password"] {
            width: 90%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #28a745;
            outline: none;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        @media (max-width: 400px) {
            .container {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Institute Registration</h2>
        <form action="/submit_registration" method="POST">
            <label for="instituteName">Institute Name:</label>
            <input type="text" id="instituteName" name="instituteName" required>
            
            <label for="address">Address:</label>
            <input type="text" id="address" name="instituteaddress" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="instituteusername" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="institutepassword" required>
            
            
            
            <input type="submit" value="Register" name="reg">
        </form>
    </div>
</body>
</html>