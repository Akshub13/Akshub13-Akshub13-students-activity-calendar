<?php
session_start();
if(!isset($_SESSION['ins']))
{
    header('location:institute_login.php');
}
unset($_SESSION['ins']);
header('location:index.php');