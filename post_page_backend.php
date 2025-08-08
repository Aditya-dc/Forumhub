<?php

include("dbconfig.php");
if(isset($_GET['search'])){
    $userInput = $_GET['search']; // Assuming you're using a POST request
    // Split the sentence into individual words
    $words = explode(" ", $userInput);
    // Construct the SQL query to select rows containing any of the words
    $post = "SELECT * FROM post WHERE ";
    foreach ($words as $index => $word) {
        if ($index > 0) {
            $post .= "OR ";
        }
        $post .= "title LIKE '%$word%' ";
    }
 $result=mysqli_query($conn,$post);
while($content=mysqli_fetch_assoc($result)){
   
    echo'<div class="box">
    <a href="post_click.php?post_id=' . $content['post_id'] . '">
    <img src="assets/profile.png" alt="">
    <h4>',$content['title'],'</h4>
    </a>
    </div>';

}

}
else{
    $post="SELECT *FROM post";

$result=mysqli_query($conn,$post);
while($content=mysqli_fetch_assoc($result)){
   
    echo'<div class="box">
    <a href="post_click.php?post_id=' . $content['post_id'] . '">
    <img src="assets/profile.png" alt="">
    <h4>',$content['title'],'</h4>
    </a>
    </div>';
}}
?>