<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: admin.php");
    exit;
}
echo "Welcome to dashboard, " . $_SESSION['name'] . "!";
?>

<!-- CALANDER -->
 <?php
$events = [];

$stmt = $conn->prepare("SELECT name, tour_date FROM add_tour WHERE tour_date IS NOT NULL");
$stmt->execute();
$result = $stmt->get_result();

if(!$result){
    die("Query error: " . $conn->error);
}

while($row = $result->fetch_assoc()){
    $events[] = [
        "title" => $row['name'],
        "date" => date('Y-m-d', strtotime($row['tour_date']))
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        /* RESET */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #e2e8f0;
    color: #0f172a;
    display: flex;
}

/* =========================
   SIDEBAR
========================= */
.sidebar {
    width: 230px;
    height: 100vh;
    background: #0f172a;
    color: white;
    padding: 25px;
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar h2 {
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: #cbd5f5;
    text-decoration: none;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #86d2f6;
    color: #0f172a;
}

/* =========================
   CONTENT
========================= */
.content {
    margin-left: 230px;
    padding: 40px;
    width: 100%;
}

/* HEADER */
.content h1 {
    margin-bottom: 20px;
}

/* =========================
   BUTTONS
========================= */
button {
    padding: 20px 90px;
    margin-right: 10px;
    border: none;
    border-radius: 15px;
    background: #b0b8c3;
    color: #0f172a;
    cursor: pointer;
    transition: 0.3s;
    font-size: 30px;
}

button:hover {
    background: #86d2f6;
    transform: translateY(-3px);
}

/* =========================
   BOX (CALENDAR CARD)
========================= */
.box {
    width: 900px;
    margin-top: 35px;
    background: #eef1f6;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

/* CALENDAR FIX */
#calendar {
    margin-top: 20px;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .content {
        margin-left: 0;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    

    <a href="dashboard.php">Home</a><br>
    <a href="add_admin.php">Add Admin</a><br>
    <a href="add_tour.php">Add Tour</a><br>
    <a href="clients_list.php">Reservations</a><br>
    <a href="questions.php">Questions</a><br>

    <hr>

    <a href="setting.php">Settings</a><br>
    <a href="logout.php">Logout</a><br>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <h1>Welcome, <?= $_SESSION['name'] ?> 👋</h1> <hr><br>

    <!-- QUICK BUTTONS -->
    <div>
        <button onclick="location.href='admin_list.php'">Admin List</button>

        <button onclick="location.href='tours_list.php'">Tour List</button>
    </div>

    <!-- CALENDAR -->
     <div class="box">
    <h2>Coming Tours</h2>
    <div id="calendar">
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',

        events: <?= json_encode($events) ?>,

        height: 500
    });

    calendar.render();
});
</script>

</div>
</body>
</html>