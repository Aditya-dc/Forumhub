<?php
session_start();
include('dbconfig.php');
if(isset($_SESSION['user'])){
$creator=$_SESSION['user'];
$title=$_POST['title'];
$desc=$_POST['description'];

$newpost="INSERT INTO post (`post_id`, `user`, `title`, `content`, `time_stamp`) VALUES (NULL, '$creator', '$title', '$desc', current_timestamp())";
mysqli_query($conn,$newpost);
$_SESSION['newpost']="created";
header("location:post_page.php");
}

else{
    header("location:login.php");
}
?>