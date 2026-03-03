<?php
include "../DBconnection.php";

//add tourist
if($_SERVER["REQUEST_METHOD"] == "POST"){
mysqli_query($conn,"INSERT INTO tourist(name,passport_id,guide_name,slot,status) VALUES('$_POST[name]','$_POST[passport_id]','$gname','$_POST[slot]','Available')");
};

?>