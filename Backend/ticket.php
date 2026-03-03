<?php 
require_once "../DBconnection.php";
include "Navigation.html";

// Verify that $conn is defined
if (!isset($conn)) {
    die("Database connection failed. Check DBconnection.php");
}
$User = "Sauuman";
$Ticket_Price = 100;
$Guide_Price = 50;

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $NoOfTourists = intval($_POST["NoOfTourists"]);

    if($NoOfTourists > 0){

        // Guide calculation
        $NoOfGuides = ceil($NoOfTourists / 7);

        // Commission calculations
        $Local_Guide_comi = $Ticket_Price * 0.10;
        $Marketing = $Ticket_Price * 0.10;
        $Travel_Pack = $Ticket_Price * 0.10;

        $Cost_Per_Ticket = $Local_Guide_comi + $Marketing + $Travel_Pack;
        $Profit_Per_Ticket = $Ticket_Price - $Cost_Per_Ticket;

        $Total_Profit = $Profit_Per_Ticket * $NoOfTourists;
        $Total_Guide_Comi = $NoOfGuides * $Local_Guide_comi;

        $Grand_Total = ($Ticket_Price * $NoOfTourists) + ($NoOfGuides * $Guide_Price);

        // Insert into database
        mysqli_query($conn,"INSERT INTO tickets_booking
        (User,NoOfTourists,NoOfGuides,grand_total,profit,cost,no_of_travel_pack,total_guide_comi)
        VALUES
        ('$User','$NoOfTourists','$NoOfGuides','$Grand_Total',
         '$Total_Profit','$Cost_Per_Ticket','$Travel_Pack','$Total_Guide_Comi')");

        echo "No of Guides: $NoOfGuides <br>";
        echo "Grand Total: $Grand_Total <br>";
        echo "Total Profit: $Total_Profit <br>";
    }
    else{
        echo "Please enter a valid number!";
    }
}
?>

<form action="" method="post">
    <input type="number" name="NoOfTourists" placeholder="Number of Tourists" required>
    <button type="submit">Calculate</button>
</form>