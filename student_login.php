<?php
include("connection.php");
session_start();

if (isset($_POST['student'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM student WHERE s_username='$username' AND s_password='$password'";

    if (mysqli_num_rows(mysqli_query($conn, $query))) {
        $fetch_id = "SELECT s_id FROM student WHERE s_username='$username'";
        $res = mysqli_query($conn, $fetch_id);
        $row = mysqli_fetch_array($res);
        $_SESSION['stu'] = $row['s_id'];
        header("location:student.php");
        exit();
    } else {
        echo "<script>alert('Wrong credentials!')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student LogIn</title>
    <link rel="stylesheet" href="student_login.css">
    <link rel="stylesheet" href="style.css">
    <script>
        function validateInput(input) {
            const maxLength = 10;
            const warningMessage = document.getElementById(`${input.name}Warning`);
            if (input.value.length > maxLength) {
                warningMessage.textContent = `${input.name.charAt(0).toUpperCase() + input.name.slice(1)} cannot exceed ${maxLength} characters!`;
                input.value = input.value.slice(0, maxLength); // Trim the input to max length
            } else {
                warningMessage.textContent = ''; // Clear warning if valid
            }
        }
    </script>
</head>
<body style="background-image:url('loginbg.jpeg');">
    <div class="wrapper">
        <div class="title"><span>LOGIN FORM</span></div>
        <form action="#" method="POST" autocomplete="off">
            <div class="row">
                <input type="text" name="username" placeholder="Username" required oninput="validateInput(this)">
                <div id="usernameWarning" style="color: red;"></div>
            </div>
            <div class="row">
                <input type="password" name="password" placeholder="Password" required oninput="validateInput(this)">
                <div id="passwordWarning" style="color: red;"></div>
            </div>
            
            <div class="row button">
                <input type="submit" name="student" value="LOGIN" class="inp" style="cursor:pointer">
            </div>
            <div class="signup-link">New To This? <a href="stu.php">Sign Up Now</a></div>
        </form>
    </div>
</body>
</html>
