<?php
session_start();
if(!isset($_SESSION['stu']))
{
    header('location:student_login.php');
}
unset($_SESSION['stu']);
header('location:index.php');