<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['phone'] = $_POST['phone'];
    $_SESSION['email'] = $_POST['email'];
}

$doctors = [
    ["name"=>"Dr. Rajesh","speciality"=>"Cardiologist","experience"=>"10+ Years","time"=>"10:00 AM to 12.00 PM"],
    ["name"=>"Dr. Priya","speciality"=>"Dermatologist","experience"=>"8+ Years","time"=>"11:30 AM to 1.00 PM"],
    ["name"=>"Dr. Kumar","speciality"=>"Orthopedic","experience"=>"12+ Years","time"=>"02:00 PM to "],
    ["name"=>"Dr. Sneha","speciality"=>"Pediatrician","experience"=>"6+ Years","time"=>"04:00 PM"]
];

?>

<!DOCTYPE html>
<html>
<head>

<title>MNS Appointment System</title>

<style>

body{
    margin:0;
    padding:0;
    background:#f4f6f9;
    font-family:Arial,sans-serif;
}

.header{
    background:white;
    padding:20px;
    box-shadow:0px 2px 10px lightgray;
}

.logo{
    font-size:35px;
    font-weight:bold;
    color:#0a7b7b;
}

.search{
    width:80%;
    padding:12px;
    margin-top:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:16px;
}

.hospital{
    background:white;
    margin-top:10px;
    padding:20px;
}

.hospital h2{
    color:#222;
}

.container{
    width:90%;
    margin:auto;
}

.card{
    background:white;
    margin-top:20px;
    padding:25px;
    border-radius:15px;
    box-shadow:0px 3px 10px rgba(0,0,0,0.1);
}

.doc-name{
    font-size:28px;
    font-weight:bold;
    color:#0a7b7b;
}

.speciality{
    font-size:18px;
    margin-top:10px;
    color:#444;
}

.experience{
    color:gray;
    margin-top:8px;
}

.time{
    margin-top:15px;
    font-weight:bold;
    font-size:18px;
}

.btn{
    margin-top:20px;
    background:#0a7b7b;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#065d5d;
    transform:scale(1.05);
}

.footer{
    text-align:center;
    margin-top:30px;
    padding:20px;
    color:gray;
}

</style>

</head>

<body>

<div class="header">

<div class="logo">
🏥 MnS Appointment System
</div>

<input
type="text"
class="search"
placeholder="Search Doctors, Speciality, Hospital">

</div>

<div class="hospital">

<h2>MNS Health Care Hospital, Mangalore</h2>

<p>Karnataka, India</p>

</div>

<div class="container">

<?php
foreach($doctors as $doctor)
{
?>

<div class="card">

<div class="doc-name">
<?php echo $doctor['name']; ?>
</div>

<div class="speciality">
<?php echo $doctor['speciality']; ?>
</div>

<div class="experience">
Experience : <?php echo $doctor['experience']; ?>
</div>

<div class="time">
Available Today : <?php echo $doctor['time']; ?>
</div>
 <form action="schedule.php" method="post">

        <input type="hidden" name="doctor" value="<?php echo $doctor['name']; ?>">
        <input type="hidden" name="speciality" value="<?php echo $doctor['speciality']; ?>">
        <input type="hidden" name="time" value="<?php echo $doctor['time']; ?>">

        <button class="btn" type="submit">
            Schedule Consultation
        </button>

    </form>
</div>

<?php
}
?>

</div>

<div class="footer">
© 2026 MNS Appointment System
</div>

</body>
</html>