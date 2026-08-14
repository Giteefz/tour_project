<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: admin.php");
    exit;
}

if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $country = $_POST['country'];
    $city = $_POST['city'];
    $duration = $_POST['duration'];
    $price = (int) $_POST['price'];
    $currency = $_POST['currency'];
    $description = $_POST['description'];
    $tour_date = $_POST['tour_date'];

    // IMAGE VALIDATION
    $allowed = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        die("Invalid file type!");
    }

    $mime = mime_content_type($_FILES['image']['tmp_name']);
    if(!in_array($mime, ['image/jpeg','image/png'])){
        die("Invalid image format!");
    }

    // RANDOM FILE NAME
    $newName = uniqid() . "." . $ext;
    $path = "uploads/" . $newName;

    // DUPLICATE CHECK
    $stmt = $conn->prepare("SELECT id FROM add_tour WHERE name=?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $check = $stmt->get_result();

    if($check->num_rows > 0){

        echo "Already exists";

    } else {

        // FILE UPLOAD
        if(!move_uploaded_file($_FILES['image']['tmp_name'], $path)){
            die("File upload failed! Check uploads folder.");
        }

        // INSERT
        $stmt = $conn->prepare("
        INSERT INTO add_tour(name, country, city, duration, price, currency, description, tour_date, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssissss",
            $name,
            $country,
            $city,
            $duration,
            $price,
            $currency,
            $description,
            $tour_date,
            $path
        );

        if($stmt->execute()){

            echo "
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Success!',
                        text: 'New tour added successfully! 🌍',
                        icon: 'success',
                        confirmButtonColor: '#38bdf8'
                    });
                });
            </script>";

        } else {

            echo "
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                });
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<style>
    body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #F8FAFC;
    color: #0f172a;
}

/* HEADER STYLE */
.header {
    background: #0f172a;
    color: white;
    padding: 60px 20px;
    text-align: center;
}

.header h1 {
    font-size: 40px;
    margin-bottom: 10px;
}

.header p {
    opacity: 0.8;
}

/* FORM CARD */
.container {
    max-width: 600px;
    margin: -40px auto 60px;
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* INPUTS */
input, textarea {
    width: 100%;
    padding: 12px;
    margin: 15px 0;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-sizing: border-box;
    outline: none;
    transition: 0.3s;

}
textarea {
    resize: none; /* Boyutlandırmayı tamamen kapatır */
    height: 120px; /* Sabit bir yükseklik vermek iyi olur */
}

input:focus, textarea:focus {
    border-color: #38bdf8;
}

/* BUTTONS */
button {
    padding: 12px 20px;
    border: none;
    border-radius: 999px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.send-btn {
    background: #38bdf8;
    color: white;
}

.send-btn:hover {
    background: #0ea5e9;
    transform: translateY(-3px);
}

.back-btn {
    background: #e2e8f0;
    margin-left: 10px;
    color:#495057;
}

.back-btn:hover {
    background: #cbd5e1;
    transform: translateY(-3px);
}
</style>
<body>
<div class="header">
    <h1>Add New Tour</h1>
    <p>Create unforgettable travel experiences ✈️</p>
</div>

<div class="container">

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Tour Name" required>
    <input type="text" name="country" placeholder="Country" required>
    <input type="text" name="city" placeholder="City" required>
    <input type="text" name="duration" placeholder="Duration" required>

    <input type="number" name="price" placeholder="Price" required>
    <input type="text" name="currency" placeholder="Currency" required>

    <textarea name="description" placeholder="Tour Description" required></textarea>

    <input type="datetime-local" name="tour_date" required>

    <input type="file" name="image">

    <button type="submit" name="submit" class="send-btn">Add Tour</button>

    <button type="button" class="back-btn" onclick="window.location.href='dashboard.php'">
        Back
    </button>

</form>
</div>
</body>
</html>