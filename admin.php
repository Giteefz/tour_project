<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['login'])){
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid credentials!";
        }

    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #F8FAFC;
    color: #0f172a;
}

/* HEADER */
.header {
    background: #0f172a;
    color: white;
    padding: 60px 20px;
    text-align: center;
}

.header h1 {
    font-size: 38px;
    margin-bottom: 10px;
}

.header p {
    opacity: 0.8;
}

/* FORM CARD */
.container {
    max-width: 420px;
    margin: -40px auto 60px;
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* INPUTS */
input {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-sizing: border-box;
    outline: none;
    transition: 0.3s;
}

input:focus {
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

/* LOGIN BUTTON */
.login-btn {
    background: #38bdf8;
    color: white;
    width: 100%;
}

.login-btn:hover {
    background: #0ea5e9;
    transform: translateY(-3px);
}

/* ERROR */
.error {
    color: red;
    margin-bottom: 10px;
    text-align: center;
}
</style>
<body>

<div class="header">
    <h1>Admin Login</h1>
    <p>Welcome to the NexTrip Admin Portal — take full control of your travel platform.</p>
</div>

<div class="container">

<?php if($error): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="surname" placeholder="Surname" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button class="login-btn" type="submit" name="login">
        Login
    </button>

</form>

</div>

</body>
</html>