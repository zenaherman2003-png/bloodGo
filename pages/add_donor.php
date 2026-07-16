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


    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $blood_group = $_POST['blood_group'];



    $sql = "INSERT INTO donors
    (full_name, gender, age, phone, address, blood_group_id)
    VALUES (?, ?, ?, ?, ?, ?)";



    $stmt = $db->prepare($sql);



    if($stmt->execute([

        $full_name,
        $gender,
        $age,
        $phone,
        $address,
        $blood_group

    ])){


        echo "

        <script>

        alert('Donor added successfully');

        window.location='donors.php';

        </script>

        ";


    }else{


        echo "

        <script>

        alert('Failed to add donor');

        </script>

        ";


    }


}


?>



<!DOCTYPE html>
<html>


<head>

<title>Add Donor - blooGo</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>



<div class="header">


<h1>
🩸 blooGo
</h1>


<a href="donors.php">
Back
</a>


</div>




<div class="container">



<h2>
Add New Donor
</h2>




<form method="POST">



<input 
type="text"
name="full_name"
placeholder="Full Name"
required>



<select name="gender" required>


<option value="">
Select Gender
</option>


<option value="Male">
Male
</option>


<option value="Female">
Female
</option>


</select>




<input 
type="number"
name="age"
placeholder="Age"
required>



<input 
type="text"
name="phone"
placeholder="Phone Number"
required>



<input 
type="text"
name="address"
placeholder="Address">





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





<button type="submit" name="save">

Save Donor

</button>



</form>




</div>



</body>


</html>
