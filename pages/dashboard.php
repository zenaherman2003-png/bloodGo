<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


require_once "../config/database.php";


$database = new Database();
$db = $database->connect();


// Total donors
$donors = $db->query("SELECT COUNT(*) FROM donors")->fetchColumn();


// Total requests
$requests = $db->query("SELECT COUNT(*) FROM blood_requests")->fetchColumn();


// Total blood groups
$groups = $db->query("SELECT COUNT(*) FROM blood_groups")->fetchColumn();


// Recent donors
$recentDonors = $db->query("
SELECT donors.*, blood_groups.group_name
FROM donors
LEFT JOIN blood_groups
ON donors.blood_group_id = blood_groups.id
ORDER BY donors.id DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);



// Recent requests
$recentRequests = $db->query("
SELECT blood_requests.*, blood_groups.group_name
FROM blood_requests
LEFT JOIN blood_groups
ON blood_requests.blood_group_id = blood_groups.id
ORDER BY blood_requests.id DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);



?>


<!DOCTYPE html>
<html>

<head>

<title>blooGo Dashboard</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>


<div class="header">

<h1>
🩸 blooGo
</h1>


<a href="../logout.php">
Logout
</a>


</div>



<div class="container">


<h2>
Welcome <?php echo $_SESSION['username']; ?>
</h2>


<p>
Blood Donation Management System
</p>




<div class="cards">


<div class="card">

<h3>
<?php echo $donors; ?>
</h3>

<p>
Total Donors
</p>

</div>




<div class="card">

<h3>
<?php echo $requests; ?>
</h3>

<p>
Blood Requests
</p>

</div>




<div class="card">

<h3>
<?php echo $groups; ?>
</h3>

<p>
Blood Groups
</p>

</div>



</div>





<h2>
Recent Donors
</h2>


<table>

<tr>

<th>Name</th>
<th>Blood Group</th>
<th>Phone</th>

</tr>


<?php foreach($recentDonors as $donor){ ?>

<tr>

<td>
<?php echo $donor['full_name']; ?>
</td>


<td>
<?php echo $donor['group_name']; ?>
</td>


<td>
<?php echo $donor['phone']; ?>
</td>


</tr>

<?php } ?>


</table>






<h2>
Recent Blood Requests
</h2>


<table>


<tr>

<th>Patient</th>
<th>Blood Group</th>
<th>Hospital</th>
<th>Status</th>

</tr>



<?php foreach($recentRequests as $request){ ?>


<tr>


<td>
<?php echo $request['patient_name']; ?>
</td>


<td>
<?php echo $request['group_name']; ?>
</td>


<td>
<?php echo $request['hospital']; ?>
</td>


<td>
<?php echo $request['status']; ?>
</td>


</tr>



<?php } ?>



</table>






<h2>
Quick Actions
</h2>


<a class="btn" href="add_donor.php">
+ Add Donor
</a>


<a class="btn" href="add_request.php">
+ Add Request
</a>




</div>


</body>

</html>
