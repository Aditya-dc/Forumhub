<?php
session_start();
include("dbconfig.php");
$_SESSION['commentdeleted']="deleted";
$_post_id=$_REQUEST['_post_id'];

$commentdelete=$_REQUEST['deletecomment'];
$delete="DELETE FROM replies WHERE reply_id=$commentdelete";
mysqli_query($conn,$delete);

header("location:post_click.php?post_id='$_post_id'");
?>

