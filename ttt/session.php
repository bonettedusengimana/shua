<?php
session_start();

echo "<h2>"."You are logged in as  ".$_SESSION['Username']."<br>";

if(!isset($_SESSION['Username'])){
    //Redirect to login
    header("location:index.php");
    
}
?>