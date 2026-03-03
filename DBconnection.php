<?php
$conn = mysqli_connect("localhost", "root", "", "travel_agency");
if(!$conn){
    die("connection Faild".mysqli_connect_error());
}
?>