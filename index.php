
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NexTrip</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body {
    margin: 0;
    font-family: Arial, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    /* SEN ARKA PLAN KOYACAKSIN */
    background: linear-gradient(rgba(15,23,42,0.6), rgba(15,23,42,0.6)),url('interface.jpg') center/cover no-repeat;

    /* hafif overlay hissi */
    background-color: #0f172a;
}

.container {
    text-align: center;
    color: white;
}

h1 {
    font-size: 60px;
    margin-bottom: 10px;
    color: #38bdf8;
    letter-spacing: 2px;
}

p {
    font-size: 18px;
    opacity: 0.8;
    margin-bottom: 40px;
}

.buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
}

.btn {
    padding: 14px 24px;
    border-radius: 999px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
    display: inline-block;
}

.user {
    background: #38bdf8;
    color: white;
    box-shadow: 0 8px 20px rgba(56,189,248,0.3);
}

.user:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(56,189,248,0.5);
}

.admin {
    background: transparent;
    border: 2px solid #38bdf8;
    color: #38bdf8;
}

.admin:hover {
    background: #38bdf8;
    color: white;
    transform: translateY(-3px);
}
</style>
<body>

<div class="container">

    <h1>NexTrip</h1>
    <p>Choose where you want to go</p>

    <div class="buttons">
        <a href="interface.php" class="btn user">🌍 User Interface</a>
        <a href="admin.php" class="btn admin">🔐 Admin Panel</a>
    </div>

</div>

</body>
</html>