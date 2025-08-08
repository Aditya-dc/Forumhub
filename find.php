<?php
include("dbconfig.php");
// Get the user's input from a form or any other method
$userInput = $_POST['search']; // Assuming you're using a POST request

// Split the sentence into individual words
$words = explode(" ", $userInput);

// Construct the SQL query to select rows containing any of the words
$query = "SELECT * FROM post WHERE ";
foreach ($words as $index => $word) {
    if ($index > 0) {
        $query .= "OR ";
    }
    $query .= "title LIKE '%$word%' ";
}

// Execute the query
$result = $conn->query($query);

//Check if any results were found
if ($result->num_rows > 0) {
    //Output the data for each row
    while ($content = $result->fetch_assoc()) {
        echo'<div class="box">
        <a href="post_click.php?post_id=' . $content['post_id'] . '">
        <img src="assets/profile.png" alt="">
        <h4>',$content['title'],'</h4>
        </a>
        </div>';
        //  
    }
} else {
    echo "No results found.";
    }

$_SESSION['find']="find";


// Close the database connection
?>
