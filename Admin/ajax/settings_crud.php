<?php 

    require('../req/db_connection.php');  
    require('../req/essentials.php');
    adminLogin();

    if(isset($_POST['get_general']))
    {
        $query = "SELECT * FROM `settings` WHERE `s_id`=?";
        $values = [1];
        $res = select($query,$values,"i");
        $data = mysqli_fetch_assoc($res);
        $json_data = json_encode($data);
        echo $json_data;
    }

?>