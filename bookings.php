<?php
include "db.php";

$result = $conn->query("SELECT * FROM add_tour");
?>

<h2>All Tours</h2>

<?php while($row = $result->fetch_assoc()): ?>
    <div>
        <h3><?= $row['name'] ?></h3>
        <p><?= $row['price'] ?> <?= $row['currency'] ?></p>

        <a href="book.php?tour_id=<?= $row['id'] ?>">
            Book Now
        </a>
    </div>
    <hr>
<?php endwhile; ?>

<?php
include "db.php";

if(!isset($_GET['tour_id'])){
    die("");
}

$tour_id = $_GET['tour_id'];
?>
