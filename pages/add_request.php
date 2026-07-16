<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


require_once "../config/database.php";


$database = new Database();
$db = $database->connect();



$groups = $db->query("SELECT * FROM blood_groups")
             ->fetchAll(PDO::FETCH_ASSOC);




if(isset($_POST['save'])){


    $patient_name = $_POST['patient_name'];
    $hospital = $_POST['hospital'];
    $blood_group = $_POST['blood_group'];
    $quantity = $_POST['quantity'];



    $sql = "INSERT INTO blood_requests
    (patient_name, hospital, blood_group_id, quantity)
    VALUES (?, ?, ?, ?)";



    $stmt = $db->prepare($sql);



    if($stmt->execute([

        $patient_name,
        $hospital,
        $blood_group,
        $quantity

    ])){


        echo "

        <script>

        alert('Blood request added successfully');

        window.location='requests.php';

        </script>

        ";


    }else{


        echo "

        <script>

        alert('Failed to add request');

        </script>

        ";


    }


}


?>



<!DOCTYPE html>
<html>


<head>

<title>Add Request - blooGo</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>



<div class="header">


<h1>
🩸 blooGo
</h1>


<a href="requests.php">
Back
</a>


</div>




<div class="container">



<h2>
Add Blood Request
</h2>




<form method="POST">



<input 
type="text"
name="patient_name"
placeholder="Patient Name"
required>




<input 
type="text"
name="hospital"
placeholder="Hospital Name"
required>





<select name="blood_group" required>


<option value="">
Select Blood Group
</option>



<?php foreach($groups as $group){ ?>


<option value="<?php echo $group['id']; ?>">

<?php echo $group['group_name']; ?>

</option>



<?php } ?>



</select>





<input 
type="number"
name="quantity"
placeholder="Blood Quantity"
required>





<button type="submit" name="save">

Save Request

</button>




</form>




</div>



</body>


</html>
