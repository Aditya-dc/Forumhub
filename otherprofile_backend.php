<?php

include("dbconfig.php");
// if(isset($_REQUEST['reply_user'])){
//     $profileuser=$_REQUEST['reply_user'];
// }
//else{
  //  $profileuser=$_REQUEST['user'];
//}
$profileuser=$_REQUEST['user'];
$othersposts="SELECT* FROM post WHERE user='$profileuser'";
$otherspostresult=mysqli_query($conn,$othersposts);
echo'<div class="box-container">
<h2>Posts</h2>';
while($othersposts_data=mysqli_fetch_assoc( $otherspostresult)){

   
    echo' <div class="post-box">
    <a href="post_click.php?post_id=' . $othersposts_data['post_id'] . '">
    <img src="assets/profile.png" alt="">
    <h4>',$othersposts_data['title'],'</h4>
    </a>
    </div>';
}
'</div>';
?>