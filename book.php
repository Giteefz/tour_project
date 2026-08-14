<?php
include "db.php";
$tour_id = $_GET['tour_id'] ?? null;

$tour = $conn->query("SELECT * FROM add_tour WHERE id=$tour_id")->fetch_assoc();

$tour_id = $_GET['tour_id'] ?? null;

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $tour_id = $_POST['tour_id'];
    $message = $_POST['message'];

    $sql = "INSERT INTO bookings(name, email, phone, tour_id, message)
            VALUES('$name', '$email', '$phone', '$tour_id', '$message')";

    if($conn->query($sql)){
        if($conn->query($sql)){
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: 'Booking confirmed! See you soon. ✈️',
                    icon: 'success',
                    confirmButtonText: 'Great!',
                    confirmButtonColor: '#38bdf8',
                    transition: 'slide-in-top',
                    iconColor: '#38bdf8',
                    background: '#ffffff',
                    borderRadius: '30px',
                    showClass: { popup: 'animate__animated animate__fadeInDown' }
                });
            });
        </script>";
        }
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexTrip</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<br>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    /* Arka planı kaplayan ana bölüm */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-size: cover;
        background-position: center;
        background-attachment: fixed; /* Fotoğraf sabit kalsın, içerik aksın */
    }

    /* İçerikleri yan yana getiren konteynır */
    .container {
        display: flex;
        width: 90%;
        max-width: 1100px;
        background: rgba(255, 255, 255, 0.1); /* Yarı şeffaf cam efekti */
        backdrop-filter: blur(10px); /* Arka planı hafif bulandırır (Glassmorphism) */
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.2);
    }

    /* Sol Bilgi Tarafı */
    .info-side {
        flex: 1;
        padding: 50px;
        color: white;
        background: linear-gradient(135deg, rgba(0, 119, 182, 0.1), rgba(0, 180, 216, 0.1));
    }

    .info-side h2 { font-size: 2.5rem; margin-bottom: 10px; }
    .location { font-size: 1.2rem; color: #caf0f8; margin-bottom: 30px; }
    .description { margin-top: 20px; line-height: 1.6; font-style: italic; }

    /* Sağ Form Tarafı */
    .form-side {
        flex: 1;
        padding: 50px;
        background: white;
        color: black;
    }

    .form-side h2 {
        margin-top: 0;
        color: #0077b6;
        border-bottom: 2px solid #90e0ef;
        padding-bottom: 10px;
    }

    /* Form Elemanları */
    label { font-weight: bold; display: block; margin-top: 15px; }

    input, textarea {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box; /* Taşmayı önler */
        outline: none;
        transition: 0.3s;
    }

    input:focus, textarea:focus {
        border-color: #00b4d8;
        box-shadow: 0 0 8px rgba(0, 180, 216, 0.1);
    }

    textarea { height: 100px; resize: none; }

    /* Butonlar */
    .btn-group {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    button {
    padding: 12px 20px;
    border: none;
    border-radius: 999px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}


    .btn-book {
        background: #38bdf8;
        color: white;
    }

    .btn-book:hover { background: #0ea5e9;
        transform: translateY(-3px);
    }

    .btn-back {
        background: #e9ecef;
        color: #495057;
    }

    .btn-back:hover { background: #dee2e6;
        transform: translateY(-3px);
    }


    /* Mobil Uyumluluk (Ekran küçülürse alt alta geçerler) */
    @media (max-width: 768px) {
        .container { flex-direction: column; }
        .info-side, .form-side { padding: 30px; }
    }
</style>

<div class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= $tour['image'] ?>');">
    <div class="container">
        <!-- SOL TARAF: BİLGİLER -->
        <div class="info-side">
            <h2>Booking: <?= $tour['name'] ?></h2>
            <p class="location"><?= $tour['country'] ?> - <?= $tour['city'] ?></p>
            <div class="details">
                <p><b>Duration:</b> <?= $tour['duration'] ?></p>
                <p><b>Price:</b> from <?= $tour['price'] ?> <?= $tour['currency'] ?></p>
                <p class="description"><?= $tour['description'] ?></p>
            </div>
        </div>

        <!-- SAĞ TARAF: FORM -->
        <div class="form-side">
            <h2>Booking Form</h2>
            <form method="POST">
                <label>Name:</label>
                <input type="text" name="name" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Phone:</label>
                <input type="text" name="phone" required>

                <label>Message:</label>
                <textarea name="message" placeholder="Extra requests..."></textarea>

                <input type="hidden" name="tour_id" value="<?= $tour_id ?>">

                <div class="btn-group">
                    <button type="submit" name="submit" class="btn-book">Book Now</button>
                    <button type="button" class="btn-back" onclick="window.location.href='interface.php'">Back</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>