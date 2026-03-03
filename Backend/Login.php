<?php
require_once "../DBconnection.php";
include "Navigation.html";
session_start();
if(!isset($conn)){
    die("Database connection failed. Check DBconnection.php");
}
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])){

    $username = $_POST["login_username"];
    $password = $_POST["login_password"];

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row["password"])){
            $_SESSION["username"] = $username;
            echo "Login Successful!";
        } else {
            echo "Invalid Password!";
        }
    } else {
        echo "User Not Found!";
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register"])){

    $name = $_POST["reg_name"];
    $username = $_POST["reg_username"];
    $password = password_hash($_POST["reg_password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO user (username, name, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $name, $password);

    if($stmt->execute()){
        echo "Registration Successful!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<head>
    <style>
        
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 800px;
            margin: 50px auto;
        }
        input {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<!-- Login Form -->
<form action="../Logic/Login.loc.php" method="post">
    <h1>Login Form</h1>
    <input type="text" name="login_username" placeholder="Username" required>
    <input type="password" name="login_password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

<!-- Register Form -->
<form action="../Logic/Register.php" method="post">
    <h1>Register Form</h1>
    <input type="text" name="reg_name" placeholder="Enter Name" required>
    <input type="text" name="reg_username" placeholder="Enter Username" required>
    <input type="password" name="reg_password" placeholder="Enter Password" required>
    <button type="submit" name="register">Register</button>
</form>