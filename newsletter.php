<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer\src\Exception.php';
require 'phpmailer\src\PHPMailer.php';
require 'phpmailer\src\SMTP.php';
if(isset($_POST['send'])){
    $mail = new PHPMailer(true);
    
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'forumhubb@gmail.com';
    $mail->Password = 'tuifboskajvbeqle';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('forumhubb@gmail.com');

    $mail->addAddress($_POST['email']);
    
    $mail->isHTML(true);

    $mail->Subject ="Join our Newsletter and Stay Connected with our Forum Community!";
    $mail->Body = "<p>Dear". $_SESSION['user'] ."</p>
    <p>We hope this email finds you well. We are excited to invite you to join our newsletter and become a valued member of our vibrant forum community.</p>
    <p>By subscribing to our newsletter, you will receive regular updates straight to your inbox. Stay informed about the latest discussions, events, and valuable insights happening on our thriving forum website. Be the first to know about new topics, featured threads, and community announcements.</p>
    <p>Joining our newsletter is simple! Just visit our website [website URL] and look for the subscription form on the homepage. Enter your email address, hit subscribe, and voila! You'll be all set to receive our exciting updates.</p>
    <p>By being part of our newsletter, you'll never miss a beat. Stay connected with our dynamic forum community and be an active participant in shaping the conversations that matter to you.</p>
    <p>Thank you for considering joining our newsletter. We look forward to keeping you informed and engaged.</p>
    <p>Warm regards,</p>
    <p>ForumHub Team</p>";

    $mail->send();

    //echo "email sent";


}
?>