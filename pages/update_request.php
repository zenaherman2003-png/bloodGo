<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


require_once "../config/database.php";


$database = new Database();
$db = $database->connect();



if(isset($_POST['update'])){


    $id = $_POST['id'];
    $status = $_POST['status'];



    $sql = "UPDATE blood_requests 
            SET status = ?
            WHERE id = ?";


    $stmt = $db->prepare($sql);


    $stmt->execute([
        $status,
        $id
    ]);



    header("Location: requests.php");

    exit();

}


?>
