<?php
include "db.php";
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔍 EMAIL VAR MI?
    $check = $conn->query("SELECT * FROM admin WHERE email='$email'");

    if($check->num_rows > 0){

        // ⚠️ ZATEN VAR
        echo "
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Already Registered',
                text: 'An administrator with this email already exists.',
                icon: 'warning',
                confirmButtonColor: '#f59e0b'
            });
        });
        </script>";

    } else {

        $sql = "INSERT INTO admin(name, surname, email, password)
        VALUES ('$name', '$surname', '$email', '$password')";

        if($conn->query($sql)){

            // ✅ BAŞARILI
            echo "
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: 'New administrator added successfully.',
                    icon: 'success',
                    confirmButtonColor: '#38bdf8'
                });
            });
            </script>";

        } else {

            // ❌ GENEL HATA
            echo "
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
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
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>Add New Admin</h1>
    <p>Expand your team and manage your platform easily.</p>
</div>

<!-- FORM CARD -->
<div class="container">

<form method="POST">

    <input type="text" name="name" placeholder="Name" required>

    <input type="text" name="surname" placeholder="Surname" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="submit" class="send-btn">Add Admin</button>

    <button type="button" class="back-btn" onclick="window.location.href='dashboard.php'">
        Back
    </button>

</form>

</div>

</html>
