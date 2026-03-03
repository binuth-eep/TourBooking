<?php 
include_once "../DBconnection.php";
if(!isset($conn)){
    die("Database connection failed. Check DBconnection.php");  
}

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["register"])){
    $name= $_POST["reg_name"];
    $username=$_POST["reg_username"];
    $password=password_hash($_POST["reg_password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare ("INSERT INTO user (username, name, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $name, $password);
     if($stmt->execute()){
        echo "Registration successful!";
        header("Location: ../Backend/index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
        header ("Location:Login.php");
    }

}
?>