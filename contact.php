<?php
include "db.php";

if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("
        INSERT INTO contact(name, email, subject, message)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if($stmt->execute()){

        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: 'Your message has been sent to NexTrip! ✈️',
                    icon: 'success',
                    confirmButtonText: 'OK!',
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
                    text: 'Something went wrong!',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            });
        </script>";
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

<div class="header">
    <h1>Contact Us</h1>
    <p>We’re here to help you plan your next unforgettable journey ✈️</p>
</div>

<div class="container">

<form action="contact.php" method="POST">

    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Subject</label>
    <input type="text" name="subject">

    <label>Message</label>
    <textarea name="message" rows="5"></textarea>

    <button class="send-btn" type="submit" name="submit">Send Message</button>

    <button class="back-btn" type="button"
    onclick="window.location.href='interface.php'">
        Back
    </button>

</form>
</div>
</body>
</html>