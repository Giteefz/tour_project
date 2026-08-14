<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: admin.php");
    exit;
}

$id = (int) $_SESSION['admin_id'];

/* current user */
$stmt = $conn->prepare("SELECT * FROM admin WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();


if(isset($_POST['update'])){

    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $email = trim($_POST['email']);

    // PASSWORD (only if changed)
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    } else {
        $password = $user['password'];
    }

    $stmt = $conn->prepare("
        UPDATE admin 
        SET name=?, surname=?, email=?, password=? 
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssi",
        $name,
        $surname,
        $email,
        $password,
        $id
    );

    if($stmt->execute()){
        header("Location: setting.php?success=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Settings</title>

<style>
body {
    background: #0f172a;
    color: white;
    font-family: 'Inter', sans-serif;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh; /* Sayfayı dikeyde de ortalar */
}

.container {
    width: 100%;
    max-width: 400px; /* Mobilde taşmaması için max-width daha güvenli */
    margin: 20px;
    padding: 40px; /* İç boşluğu biraz artırdık, daha ferah durur */
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1); /* Hafif bir çerçeve derinlik katar */
    border-radius: 24px; /* Biraz daha yuvarlak hatlar */
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

/* INPUT VE TEXTAREA İÇİN ORTAK AYARLAR */
input {
    width: 100%;
    padding: 14px 16px; /* İç boşluğu artırdık (Daha rahat yazım) */
    margin-top: 8px; /* Etiketle (label) arasındaki mesafe */
    margin-bottom: 20px; /* Diğer kutuyla arasındaki mesafe */
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(255, 255, 255, 0.05);
    color: white;
    font-size: 15px;
    box-sizing: border-box; /* KRİTİK: Taşmayı önler */
    transition: 0.3s;
    outline: none;
}

input:focus {
    border-color: #38bdf8;
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 10px;
    border: none;
    border-radius: 999px;
    background: #38bdf8;
    color: white;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 8px 20px rgba(56, 189, 248, 0.2);
}

button:hover {
    background: #0ea5e9;
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(56, 189, 248, 0.4);
}
/* Mevcut button stilinin altına şunları ekle */

.save-btn {
    margin-bottom: 12px; /* İki buton arasına boşluk */
}

.back-btn-secondary {
    background: rgba(255, 255, 255, 0.1) !important; /* Daha şeffaf/gri ton */
    color: #cbd5e1 !important;
    box-shadow: none !important;
    margin-top: 5px;
}

.back-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.15) !important;
    transform: translateY(-2px);
    color: white !important;
}
.status-alert {
    background: rgba(56, 189, 248, 0.1); /* Hafif mavi arka plan */
    color: #38bdf8; /* NexTrip mavisi yazı */
    padding: 15px;
    border-radius: 12px;
    border: 1px solid rgba(56, 189, 248, 0.3);
    margin-bottom: 25px;
    text-align: center;
    font-weight: 600;
    font-size: 14px;
    animation: slideDown 0.5s ease; /* Küçük bir giriş animasyonu */
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
<div class="container">

<h2>Profile Settings</h2>

<?php if(isset($_GET['success'])): ?>
    <div class="status-alert">
        Success! Your profile has been updated. 🌊
    </div>
<?php endif; ?>

<form method="POST">

    Name:
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">

    Surname:
    <input type="text" name="surname" value="<?= htmlspecialchars($user['surname']) ?>">

    Email:
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">

    Password:
    <input type="password" name="password" placeholder="Enter new password (leave empty to keep old)">

    <button type="submit" name="update" class="save-btn">
        Save Changes
    </button>

    <button type="button" class="back-btn-secondary" onclick="window.location.href='dashboard.php'">
        Back to Dashboard
    </button>

</form>

</div>
</body>
</html>