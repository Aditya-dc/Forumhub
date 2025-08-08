<?php
include("dbconfig.php");

$postdelete=$_REQUEST['delete'];
$delete1="DELETE FROM post WHERE post_id=$postdelete";
mysqli_query($conn,$delete1);

$delete2="DELETE FROM replies WHERE post_id=$postdelete";
mysqli_query($conn,$delete2);
session_start();
$_SESSION['postDeleted'] = "deleted";
header("location:post_page.php");
?>