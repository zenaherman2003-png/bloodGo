<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


require_once "../config/database.php";


$database = new Database();
$db = $database->connect();



$sql = "SELECT donors.*, blood_groups.group_name 
        FROM donors 
        LEFT JOIN blood_groups 
        ON donors.blood_group_id = blood_groups.id
        ORDER BY donors.id DESC";


$stmt = $db->prepare($sql);

$stmt->execute();


$donors = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>


<!DOCTYPE html>
<html>

<head>

<title>blooGo Donors</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>



<div class="header">


<h1>
🩸 blooGo
</h1>


<a href="dashboard.php">
Dashboard
</a>


</div>




<div class="container">


<h2>
Blood Donors
</h2>



<a class="btn" href="add_donor.php">
+ Add Donor
</a>




<table>


<tr>

<th>Name</th>
<th>Gender</th>
<th>Age</th>
<th>Phone</th>
<th>Address</th>
<th>Blood Group</th>

</tr>



<?php foreach($donors as $donor){ ?>


<tr>


<td>
<?php echo $donor['full_name']; ?>
</td>


<td>
<?php echo $donor['gender']; ?>
</td>


<td>
<?php echo $donor['age']; ?>
</td>


<td>
<?php echo $donor['phone']; ?>
</td>


<td>
<?php echo $donor['address']; ?>
</td>


<td>
<?php echo $donor['group_name']; ?>
</td>



</tr>



<?php } ?>


</table>



</div>



</body>


</html>
