<?php
session_start();
include('dbconfig.php');

$login_username=$_POST['login_username'];
$login_password=$_POST['login_password'];

$confirm="SELECT * FROM accounts WHERE username='$login_username'";
$result=mysqli_query($conn,$confirm);
$num3=mysqli_num_rows($result);
if($num3==1){
$row=mysqli_fetch_assoc($result);
if(password_verify($login_password, $row['password'])){
    $_SESSION['user']=$login_username;
    $_SESSION['success']="YOU HAVE LOGGED IN";
    header("location:home.php");
}
else{
    $_SESSION['login_password_fail']="Invalid password";
    header("location:login.php");
}
}
else{
    $_SESSION['login_username_fail']="Invalid username";
    header("location:login.php");
}
?>