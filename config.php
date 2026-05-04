<?php
$host= "localhost";
$user="root";
$db = "electromart_store";
$pass = "";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("Connection failed: " .$conn->connect_error);
}
?>