<?php
include("dbconfig.php");
    if(isset($_SESSION['user'])){
    $user= $_SESSION['user'];
    $myposts="SELECT* FROM post WHERE user='$user'";
    $mypostresult=mysqli_query($conn,$myposts);
    $num_posts=mysqli_num_rows($mypostresult);
    if($num_posts>0){
        echo'<div class="box-container">
            <h2>My Posts</h2>';
    while($myposts_data=mysqli_fetch_assoc( $mypostresult)){

   
        echo' <div class="post-box">
        <a href="post_click.php?post_id=' . $myposts_data['post_id'] . '">
        <img src="assets/profile.png" alt="">
        <h4>',$myposts_data['title'],'</h4>
        </a>
        </div>';
    }
    '</div>';}
    else{
        echo'<div class="box-container">
        <h2>My Posts</h2>
        <div class="post-box">
        <a href="post_page.php"><p>CREATE A POST<p></a>
        </div>
        </div>';



    }
}
else{

}



?>