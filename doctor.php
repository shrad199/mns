<?php
$conn = new mysqli("localhost","root","","mns_hospital");

if($conn->connect_error){
    die("Connection failed");
}

$sql = "SELECT * FROM appointments ORDER BY booked_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Dashboard</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

h1{
    text-align:center;
    color:#0a7b7b;
}

.table-box{
    width:100%;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

th, td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #ddd;
}

th{
    background:#0a7b7b;
    color:white;
}

tr:hover{
    background:#f1f1f1;
}
</style>

</head>

<body>

<h1>📋 Doctor Appointment Dashboard</h1>

<div class="table-box">

<table>

<tr>
    <th>Patient Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Doctor</th>
    <th>Speciality</th>
    <th>Time</th>
    <th>Booked At</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['patient_name']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['doctor_name']; ?></td>
    <td><?php echo $row['speciality']; ?></td>
    <td><?php echo $row['appointment_time']; ?></td>
    <td><?php echo $row['booked_at']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>