<?php

session_start();

if(!isset($_SESSION['username'])){

    header("Location: ../login.php");
    exit();

}


require_once "../config/database.php";


$database = new Database();
$db = $database->connect();



$sql = "SELECT blood_requests.*, blood_groups.group_name
        FROM blood_requests
        LEFT JOIN blood_groups
        ON blood_requests.blood_group_id = blood_groups.id
        ORDER BY blood_requests.id DESC";


$stmt = $db->prepare($sql);

$stmt->execute();


$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>


<!DOCTYPE html>
<html>


<head>

<title>blooGo Requests</title>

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
Blood Requests
</h2>




<a class="btn" href="add_request.php">
+ Add Request
</a>





<table>



<tr>

<th>Patient Name</th>
<th>Hospital</th>
<th>Blood Group</th>
<th>Quantity</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>

</tr>





<?php foreach($requests as $request){ ?>


<tr>


<td>
<?php echo $request['patient_name']; ?>
</td>


<td>
<?php echo $request['hospital']; ?>
</td>


<td>
<?php echo $request['group_name']; ?>
</td>


<td>
<?php echo $request['quantity']; ?>
</td>


<td>
<?php echo $request['request_date']; ?>
</td>


<td>
<?php echo $request['status']; ?>
</td>



<td>


<form method="POST" action="update_request.php">


<input type="hidden" 
name="id" 
value="<?php echo $request['id']; ?>">



<select name="status">


<option value="<?php echo $request['status']; ?>">

<?php echo $request['status']; ?>

</option>


<option value="Pending">
Pending
</option>


<option value="Approved">
Approved
</option>


<option value="Completed">
Completed
</option>



</select>



<button type="submit" name="update">
Update
</button>



</form>



</td>



</tr>



<?php } ?>



</table>




</div>



</body>


</html>
