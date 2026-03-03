<?php 
include "../DBconnection.php";
include "Navigation.html";


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Document</title>
    <style>
        .slide-show{
            width: 100%;
            height: 100%;
            display: flex;
            overflow: hidden;
        }
        .slide-show img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            animation: slide 15s infinite;
        }
        @keyframes slide {
            0% { transform: translateX(0); }
            33% { transform: translateX(-100%); }
            66% { transform: translateX(-200%); }
            100% { transform: translateX(0); }
        }
        
    </style>
</head>
<body>
    
<div class="parent">
    <div class="div1">
        <div class="slide-show">
        <img src="../image/image.png" alt="Image 1">
        <img src="../image/image2.png" alt="Image 2">
        <img src="../image/image1.png" alt="Image 3">
        </div>
    </div>

    <div class="div2">2</div>
    <div class="div3">3</div>
</div>
    
</body>
</html>