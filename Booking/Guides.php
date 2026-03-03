<?php
include '../DBconnection.php';
include 'Navigation.html';


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .Guides-List {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }

        .Guide-Card {
            background-color: #f0f0f0;
            border-radius: 10px;
            padding: 15px;
            width: 200px;
            text-align: center;
        }

        .Book-Button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .Book-Button:hover {
            background-color: #45a049;
        }
        </style>
</head>

<body>
    <div class="Guides-List">
        <?php
        $sql = "SELECT*FROM Guides";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
               
                $name = $row["name"];
                $rate = $row["rate"];
             
                echo "<div class='Guide-Card'>
                <h3>$name</h3>
                <p>Rate: $rate</p>
       
                <button class='Book-Button' onclick='bookGuide(\"$name\")'>Book $name</button>
            </div>";
            }
        }
        ?>
         
    </div>
</body>
<script>
function bookGuide(name){
    window.location.href="Guide.php?name="+name;
}
</script>
</html>