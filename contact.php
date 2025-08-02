<?php
if(isset($_POST['send']))
{
    require("connection.php");
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $email=$_POST['email'];
    $msg=$_POST['msg'];

    $sql="insert into contact (name,phone,email,message) values ('$name','$phone','$email','$msg')";
    mysqli_query($conn,$sql);

    echo"<script>alert('Thank You For Contacting Us!!!')</script>";
}
?>
<html>
    <head>
        <title>Contact Us</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
        <link rel="stylesheet" href="contact.css">
        <link rel="stylesheet" href="style.css">
        <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    </head>

    <body>
        <nav>
            <div class="logo"><h1>Student Activity Calender</h1></div>
            <div class="nav-links">
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="contact.php"><b>CONTACT US</b></a></li>
                    <li><a href="about.php">ABOUT US</a></li>
                    <li><a href="login.php">LOGIN</a></li>
                    </ul>
            </div> 
        </nav>
        <section class="sub2header">
        <div class="contact">
            <div class="content-contact">
              <div class="left-side">
                <div class="address details">
                  <i class="fas fa-home"></i>
                <li><div class="topic">Head Office</div></li>
                <li><div class="text-one">Gujarat Colony</div>
                  <div class="text-two">Kothrud</div></li>
                </div> <br>
                <div class="phone details">&nbsp;
                  <i class="fas fa-phone"></i>
                <li><div class="topic">Phone No.</div></li>
                  <li><div class="text-one">+91 9130390562</div>
                  <div class="text-two">+91 9359534023</div></li>
                </div><br>
                <div class="email details">
                  <i class="fas fa-envelope"></i>
                <li> <div class="topic">Email ID.</div></li>
            <li> <div class="text-one"> atharva_phdadake</div>
                  <div class="text-two">akanksha_bothe</div></li>
                </div>
              </div>
              <div class="right-side">
                <div class="topic-text"><h3 id="contact">Send us a message</h3></div><br>
              <form action="" onsubmit="return validate()" method="POST" autocomplete="off"><br>
                <div class="input-box">
                  <p id="nError" class="error" ></p> 
                  <input type="text" placeholder="Enter your Name." id="name" name="name">
                  
                </div>
                <div class="input-box">
                  <p id="pError" class="error"></p>
                    <input type="text" placeholder="Enter your Phone Number" id="phone" name="phone">
                    
                  </div>
                <div class="input-box">
                  <p id="eError" class="error"></p>
                  <input type="text" placeholder="Enter your Email ID" id="email" name="email">
                  
                </div>
                <div class="input-box message-box">
                  <p id="mError" class="error"></p>
                  <input type="text" placeholder="Enter your Message" id="msg" name="msg">
                  
        
                </div>
                <div class="button">
                  <input type="submit" value="Send Now" name="send">
                </div>
              </form>
            </div>
            </div>
          </div>
        </section>


        
              
          
  

        <script>
          let flag = 1;
          let username = document.getElementById("username");
          let phone = document.getElementById("phone");
          let email= document.getElementById("email");
          var e= /@/
          let message = document.getElementById("message");
          function validate()
          {
            if(username.value == "" )
            {
              document.getElementById("nError").innerHTML = "Userame is empty";
              flag=0;
            }
            else if(username.value.length < 2)
            {
              document.getElementById("nError").innerHTML = "Please use at least three characters";
              flag=0;
            }
            else
            {
              document.getElementById("nError").innerHTML = "";
              flag=1;
            }

            if(phone.value == "")
            {
              document.getElementById("pError").innerHTML = "Phone Number is empty";
              flag=0;
            }
            else if(phone.value.length < 9)
            {
              document.getElementById("pError").innerHTML = "Number is less than 10 digits";
              flag=0;
            }
            else
            {
              document.getElementById("pError").innerHTML = "";
              flag=1;
            }
            if(email.value.match(e))
            {
              document.getElementById("eError").innerHTML = "";
              flag=1;
            }
            else
            {
              document.getElementById("eError").innerHTML = "Invalid email addres";
              flag=0;
            }
            if(message.value == "")
            {
              document.getElementById("mError").innerHTML = "Message is empty";
              flag=0;
            }
            else
            {
              document.getElementById("pError").innerHTML = "";
              flag=1;
            }
            if(flag==1)
            {
              return true;
              
            }
            else
            {
              return false;
            }
          }
          

        </script>
            
        
    </body>
</html>