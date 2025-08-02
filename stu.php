<?php
include("connection.php");


if(isset($_POST['reg']))
{
    require("connection.php");
    $name=$_POST['name'];
    $course=$_POST['course'];
    $address=$_POST['address'];
    $mobile=$_POST['mobile'];
    $email=$_POST['email'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    $institute=$_POST['institute'];

    $sql="insert into student (s_name,s_course,s_address,s_mobile,s_email,s_username,s_password,i_id) values ('$name','$course','$address','$mobile','$email','$username','$password','$institute')";
    mysqli_query($conn,$sql);

    if(mysqli_num_rows(mysqli_query($conn,$sql)))
   {
    header("location:student_login.php");
  }
    else
    {
      echo "<script>alert('Cant regester!')</script>";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("https://img.freepik.com/premium-vector/training-business-school-concepts-with-character_269730-326.jpg?w=2000");
            background-size: 80%,contain; 
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh; 
            margin: 0;
            display: flex;
            justify-content: center; 
            align-items: right; 
            }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 90%; 
            max-width: 400px; 
            text-align: center;
            }


        @media (max-width: 600px) {
        body {
            background-size: cover;
    }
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
        input[type="text"], input[type="password"], input[type="email"], input[type="tel"], select {
            width: 95%; 
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="password"]:focus, input[type="email"]:focus, input[type="tel"]:focus, select:focus {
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <form method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            
            <label for="course">Course:</label>
            <input type="text" id="course" name="course" required>
            
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>
            
            <label for="mobile">Mobile No:</label>
            <input type="tel" id="mobile" name="mobile" required pattern="[0-9]{10}" placeholder=" ">
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="institute">Institute:</label>
            <select name="institute" class="input-feild">
            <?php
              include("connection.php");
              $query="select * from institute";
              $result=mysqli_query($conn,$query);
              foreach($result as $out)
              {
                echo "<option value=$out[i_id]>$out[i_name]</option>";
              }
              
            ?>
          </select>
            <input type="submit" value="Register" name="reg">
        </form>
    </div>
</body>
</html