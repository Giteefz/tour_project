<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: admin.php");
    exit;
}

// CSRF TOKEN
if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* DELETE */
if(isset($_POST['delete_id'], $_POST['csrf_token'])){

    if($_POST['csrf_token'] !== $_SESSION['csrf_token']){
        die("CSRF attack detected!");
    }

    $id = (int) $_POST['delete_id'];

    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

/* DATA */
$sql = "SELECT 
            bookings.id,
            bookings.name,
            bookings.email,
            bookings.phone,
            bookings.message,
            bookings.created_at,
            add_tour.name AS tour_name,
            add_tour.country,
            add_tour.city,
            add_tour.price
        FROM bookings
        JOIN add_tour ON bookings.tour_id = add_tour.id
        ORDER BY bookings.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #0e1527;
    color: white;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: 60px auto;
    padding: 30px;
    background: rgba(255,255,255,0.05);
    border-radius: 16px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.4);
}

/* TITLE */
h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #38bdf8;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
}

/* HEADER */
th {
    background: #38bdf8;
    color: #0f172a;
    padding: 14px;
    font-size: 13px;
}

/* CELLS */
td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* ROW HOVER */
tr:hover {
    background: rgba(56,189,248,0.1);
    transition: 0.3s;
}

/* DELETE BUTTON */
.delete-btn {
    background: #ef4444;
    border: none;
    padding: 8px 14px;
    border-radius: 999px;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.delete-btn:hover {
    background: #dc2626;
    transform: scale(1.05);
}
.back-btn {
    display: block;
    margin: 20px auto;
    padding: 12px 22px;
    border: none;
    border-radius: 999px;
    background: #38bdf8;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 8px 20px rgba(56,189,248,0.3);
    margin-bottom: 150px;
}

.back-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(56,189,248,0.5);
}

</style>

</head>
<body>

<div class="container">

<h1>📦 Reservations Dashboard</h1>

<table>
    <tr>
        <th>User</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Tour</th>
        <th>Location</th>
        <th>Price</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['tour_name'] ?></td>
        <td><?= $row['country'] ?> - <?= $row['city'] ?></td>
        <td><?= $row['price'] ?></td>
        <td><?= $row['created_at'] ?></td>

        <td>
            <form method="POST" onsubmit="return confirmDelete(event, this);">
    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
    <button class="delete-btn">Delete</button>
</form>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>
<div class="btn-wrapper">
    <button onclick="window.location.href='dashboard.php';" class="back-btn">
        Back to Dashboard
    </button>
</div>

<script>
function confirmDelete(event, form) {
    event.preventDefault();

    Swal.fire({
        title: "Are you sure?",
        text: "This will permanently delete this record!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#ef4444",
        cancelButtonColor: "#38bdf8",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

    return false;
}
</script>

</body>
</html>
