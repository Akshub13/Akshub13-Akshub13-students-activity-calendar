<?php
session_start();
if(!isset($_SESSION['admin']))
{
    header('location:admin_login.php');
}
unset($_SESSION['admin']);
header('location:index.php');