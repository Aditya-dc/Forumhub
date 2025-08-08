<?php 
$servername="localhost";
$username="root";
$password="";
$database="forumhub";

$conn=mysqli_connect($servername,$username,$password,$database);

if(!$conn){
    echo"SERVER NOT CONNECTED";
}
?>