<?php
include '../DBconnection.php';
include 'Navigation.html';
//Identify Guide
$name = $_GET['name'];
$sql = "SELECT*FROM Guides WHERE name='$name'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$gname = $row['name'];



//Save Tourist
include "save_tourist.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .addTourist {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            background-color: #f8fff9;
            border-radius: 10px;
            padding: 60px;
        }

        .T {
            width: 50px;
            height: 50px;
            background-color: #4CAF50;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding:60px;
            
        }

        .T button {
            background-color: transparent;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        .Tourist-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .guide-name h1 {
            text-align: center;
            margin-top: 20px;
            color: white;
        }
    </style>
</head>

<body>
    <?php echo "<div class='guide-name'><h1>Selected Guide: $gname</h1></div>"; ?>
    <div class="addTourist">
        <div id=slot_1 class="T"><button onclick="slot(1)">+</button></div>
        <div id=slot_2 class="T"><button onclick="slot(2)">+</button></div>
        <div id=slot_3 class="T"><button onclick="slot(3)">+</button></div>
        <div id=slot_4 class="T"><button onclick="slot(4)">+</button></div>
        <div id=slot_5 class="T"><button onclick="slot(5)">+</button></div>
        <div id=slot_6 class="T"><button onclick="slot(6)">+</button></div>
        <div id=slot_7 class="T"><button onclick="slot(7)">+</button></div>
    </div>

    <div class="Tourist-form" id="Tourist-form" style="display:none;">
        <form action="" method="post">
            
             <input type="Number" name="slot" id="slot">
            <input type="text" name="name" placeholder="Tourist Name">
            <input type="Number" name="passport_id" placeholder="Tourist Passport ID" required>

            <button type="submit">Save Tourist</button>
        </form>
    </div>
</body>
<script>
    const addButtons = document.querySelectorAll('.T button');
    const form = document.getElementById('Tourist-form');
    addButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (form.style.display === 'block') {
                form.style.display = 'none';
            } else {
                form.style.display = 'block';
            }
        })
    })

    function slot(slot) {
        //after click hide selected + button
        const selectedButton = document.querySelector(`#slot_${slot} button`);
        selectedButton.style.display = 'none';
        if($gname)
        document.getElementById(`slot_${slot}`).innerHTML = `<?php echo $_GET['name']; ?>`;
    }


    ;
</script>

</html>