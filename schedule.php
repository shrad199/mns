<?php
session_start();

$conn = new mysqli("localhost","root","","mns_hospital");

$name = $_SESSION['name'];
$phone = $_SESSION['phone'];
$email = $_SESSION['email'];

$doctor = $_POST['doctor'];
$speciality = $_POST['speciality'];
$time = $_POST['time'];

$sql = "INSERT INTO appointments
(patient_name, phone, email, doctor_name, speciality, appointment_time)
VALUES
('$name','$phone','$email','$doctor','$speciality','$time')";

$conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Success</title>

<style>
body{
    font-family:Arial;
    background:rgba(0,0,0,0.5);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.box{
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    animation:pop 0.3s ease;
}

@keyframes pop{
    from{transform:scale(0.5); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

button{
    margin-top:15px;
    padding:10px 20px;
    border:none;
    background:#0a7b7b;
    color:white;
    border-radius:8px;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="box">
    <h2>✅ Appointment Booked!</h2>
    <p>Your consultation has been scheduled successfully.</p>

    <button onclick="window.location.href='mns.php'">
        OK
    </button>
</div>

</body>
</html>
