<?php
include_once "../DBconnection.php";
if(!isset($conn)){
    die("Database connection failed. Check DBconnection.php");  
}
if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["login"])){
    $username=$_POST["username"];
    $password=password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare ("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
     if($stmt->execute()){
        echo "Login successful!";
        header("Location: ../Backend/ticket.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
        header ("Location:Login.php");
    }

}
