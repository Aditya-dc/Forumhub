<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer\src\Exception.php';
require 'phpmailer\src\PHPMailer.php';
require 'phpmailer\src\SMTP.php';

include('dbconfig.php');
session_start();
$email=$_POST['email'];
$username=$_POST['username'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];

$sql="SELECT* FROM accounts WHERE username='$username'";
$result=mysqli_query($conn,$sql);
$num=mysqli_num_rows($result);
$sql2="SELECT* FROM accounts WHERE email='$email'";
$result2=mysqli_query($conn,$sql2);
$num2=mysqli_num_rows($result2);
if($num>0){
    
    $_SESSION['username_fail']="Username already exists";
    header("location:sign_up.php");
}
elseif($num2>0){
    $_SESSION['email_fail']="Email already exists";
    header("location:sign_up.php");
}
elseif($password==$cpassword){
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $insert="INSERT INTO accounts(`user_id`, `email`, `username`, `password`, `date_time`) VALUES (NULL, '$email', '$username', '$hash', current_timestamp())";    
    mysqli_query($conn,$insert);
    $_SESSION['user']=$username;
    $_SESSION['success2']="YOUR ACCOUNT HAS BEEN CREATED";
    
        $mail = new PHPMailer(true);
        
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'forumhubb@gmail.com';
        $mail->Password = 'tuifboskajvbeqle';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
    
        $mail->setFrom('forumhubb@gmail.com');
    
        $mail->addAddress($email);
        
        $mail->isHTML(true);
    
        $mail->Subject =" Thank You for Joining ForumHub!";
        $mail->Body = "Dear ". $username .",<br><br>

        Thank you for choosing ForumHub! We appreciate your decision to join our vibrant community. Your presence adds value to our platform. Engage in meaningful discussions, share knowledge, and connect with like-minded individuals. Together, let's make ForumHub a hub of knowledge and friendship. Feel free to explore, contribute, and reach out to our support team with any questions. Welcome to ForumHub!<br><br>
        
        Best regards,<br>
        ForumHub Team";
    
        $mail->send();
       
    
    header("location:home.php");
}
else{
    $_SESSION['password_fail']="Passwords do not match";
    header("location:sign_up.php");
}
?>
