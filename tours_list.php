<?php
include "db.php";

/* DELETE */
if(isset($_POST['delete_id'])){

    $id = (int) $_POST['delete_id'];

    // 1. IMAGE ÇEK (safe)
    $stmt = $conn->prepare("SELECT image FROM add_tour WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row){

        $imagePath = $row['image'];

        // 2. güvenli file delete
        if(!empty($imagePath) && file_exists($imagePath)){
            unlink($imagePath);
        }

        // 3. bookings sil
        $stmt = $conn->prepare("DELETE FROM bookings WHERE tour_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // 4. tour sil
        $stmt = $conn->prepare("DELETE FROM add_tour WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

/* LIST */
$result = $conn->query("SELECT * FROM add_tour");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings Dashboard</title>
<style>body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #0f172a;
    color: white;
}

/* CONTAINER */
.container {
    max-width: 1000px;
    margin: 60px auto;
    padding: 30px;
    background: rgba(255,255,255,0.05);
    border-radius: 16px;
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.4);
}

/* TITLE */
h2 {
    text-align: center;
    margin-bottom: 25px;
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
}

/* ROW */
td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* HOVER EFFECT */
tr:hover {
    background: rgba(56,189,248,0.08);
    transition: 0.3s;
}

/* DELETE BUTTON */
.delete-button {
    padding: 8px 14px;
    border: none;
    border-radius: 999px;
    background: #ef4444;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.delete-button:hover {
    background: #dc2626;
    transform: scale(1.05);
}

/* BACK LINK */
a {
    display: inline-block;
    margin-top: 20px;
    color: #38bdf8;
    text-decoration: none;
    font-weight: 500;
}

a:hover {
    text-decoration: underline;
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
<body>
<div class="container">
<h2>All Tours</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Country</th>
        <th>City</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

<?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['country'] ?></td>
        <td><?= $row['city'] ?></td>
        <td><?= $row['price'] ?> <?= $row['currency'] ?></td>

        <td>
            <form method="POST" onsubmit="return confirmDelete(event, this);" style="display:inline;">
    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
    <button class="delete-button" type="submit">Delete</button>
            </form>
        </td>
    </tr>
<?php endwhile; ?>

</table>

<br>
</div>
<div class="btn-wrapper">
    <button onclick="window.location.href='dashboard.php';" class="back-btn">
        Back to Dashboard
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(event, form) {
    event.preventDefault(); // formu durdur

    Swal.fire({
        title: "Are you sure?",
        text: "This admin will be deleted permanently!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#ef4444",
        cancelButtonColor: "#38bdf8",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit(); // BURASI KRİTİK
        }
    });

    return false;
}
</script>
</body>
</html>