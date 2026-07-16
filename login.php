<?php

session_start();

require_once "config/database.php";


if(isset($_POST['login'])){


    $username = $_POST['username'];
    $password = $_POST['password'];


    $database = new Database();
    $db = $database->connect();


    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $username,
        $password
    ]);


    $user = $stmt->fetch(PDO::FETCH_ASSOC);



    if($user){


        $_SESSION['username'] = $user['username'];


        echo "
        <script>
        alert('Successfully Login');
        window.location='pages/dashboard.php';
        </script>
        ";


    }else{


        echo "
        <script>
        alert('Invalid username or password');
        </script>
        ";


    }


}


?>


<!DOCTYPE html>
<html>

<head>

<title>blooGo Login</title>

<style>


*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}



body{

    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(
        135deg,
        #8b0000,
        #ff4d4d,
        #ffffff
    );

}



/* Login box */

.login-box{

    width:350px;

    background:white;

    padding:35px;

    border-radius:15px;

    text-align:center;

    box-shadow:0 0 25px rgba(0,0,0,0.3);

}



.logo{

    font-size:60px;

}



h1{

    color:#b30000;

    margin-bottom:20px;

}



input{

    width:100%;

    padding:12px;

    margin:10px 0;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:16px;

}



button{

    width:100%;

    padding:12px;

    margin-top:15px;

    background:#b30000;

    color:white;

    border:none;

    border-radius:8px;

    font-size:16px;

    cursor:pointer;

}



button:hover{

    background:#800000;

}


</style>


</head>



<body>


<div class="login-box">


<div class="logo">
🩸
</div>


<h1>
blooGo
</h1>



<form method="POST">


<input 
type="text" 
name="username"
placeholder="Enter Username"
required>



<input 
type="password"
name="password"
placeholder="Enter Password"
required>



<button type="submit" name="login">
Login
</button>



</form>



</div>



</body>


</html>
