<?php
include "db.php";

$result = $conn->query("SELECT * FROM add_tour");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexTrip</title>
</head>
<style>
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: #F8FAFC;
    color: #0f172a;
    line-height: 1.6;
}

/* =========================
   NAVBAR (FIXED)
========================= */
.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    background: #0f172a;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1000;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.logo {
    color: #08aaef;
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 1px;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}

.nav-links a {
    color: white;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 20px;
    transition: 0.3s;
}

.nav-links a:hover {
    background: #38bdf8;
    color: #0f172a;
}

/* =========================
   HERO
========================= */
#hero {
    height: 100vh;
    height: 100vh;
    background: linear-gradient(rgba(15,23,42,0.2), rgba(15,23,42,0.2)),
    url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e') center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    padding: 20px;
}

.hero-overlay h1 {
    font-size: 60px;
    letter-spacing: 2px;
}

.hero-overlay p {
    max-width: 600px;
    margin: 20px auto;
    font-size: 18px;
    opacity: 0.9;
}

/* =========================
   SECTIONS
========================= */
section {
    padding: 80px 10%;
}

/* =========================
   TOURS
========================= */
#tours h2 {
    text-align: center;
    margin-bottom: 40px;
    font-size: 32px;
}

.tours {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

/* TOUR CARD */
.tour-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
    overflow: hidden;
}

.tour-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.tour-card h3 {
    margin-bottom: 10px;
}

.tour-card p {
    margin-bottom: 8px;
    color: #475569;
}

.tour-card a {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 16px;
    background: #38bdf8;
    color: white;
    border-radius: 25px;
    text-decoration: none;
    transition: 0.3s;
}

.tour-card a:hover {
    background: #0ea5e9;
    transform: translateY(-3px);
}

/* =========================
   INCLUDED CARDS
========================= */
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin-bottom: 10px;
    color: #0f172a;
}

.card p {
    color: #64748b;
}

/* =========================
   REGISTER SECTION
========================= */
#register {
    text-align: center;
    background: #0f172a;
    height: 55vh;
    color: white;
}

#register p {
    font-size: 20px;
    margin-bottom: 40px;
}

#register h3 a {
    color: #38bdf8;
    text-decoration: none;
}

/* =========================
   FOOTER
========================= */
footer {
    background: #020617;
    color: white;
    text-align: center;
    padding: 40px 20px;
}

.footer-links {
    list-style: none;
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 15px 0;
}

.footer-links a {
    color: #94a3b8;
    text-decoration: none;
    transition: 0.3s;
}

.footer-links a:hover {
    color: white;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px) {
    .hero-overlay h1 {
        font-size: 40px;
    }

    section {
        padding: 60px 5%;
    }
}
</style>
<body>
    <!--NAVBAR-->
    <header>
        <nav class="navbar">
            <div class="logo">NexTrip</div>
            <ul class="nav-links">
                <li><a href="aboutus.php">AboutUs</a></li>
                <li><a href="#tours">Tours</a></li>
                <li><a href="contact.php">ContactUs</a></li>
            </ul>
        </nav>
        </header>

        <main>
        <!--HERO SECTION-->
        <section id="hero">
            <div class="hero-overlay">
                <h1>Your Next Trip Starts Here</h1>
                <p>Turn your dreams into destinations. Explore handpicked tours designed for unforgettable memories around the globe.</p>
            </div>
        </section>


        <section id="tours">
            <h2>Our Tours</h2>

              <div class="tours">
                
             <?php while($row = $result->fetch_assoc()): ?>
    <div class="tour-card">
        <h3><?= $row['name'] ?></h3>
        <p><?= $row['description'] ?></p>
        <p><?= $row['country'] ?> - <?= $row['city'] ?></p>
        <p>from  <?= $row['price'] ?> <?= $row['currency'] ?></p>
        <a href="book.php?tour_id=<?= $row['id'] ?>">
            Book Now
        </a>
    </div>
           <?php endwhile; ?>
             </div>
        </section>

        <section id="included">
            <h2>What is included?</h2>
            <p>Everything you need for a perfect journey is included in our packages.</p>

            <div class="card-container">

                <div class="card">
                    <h3>Guides</h3>
                    <p>Professional local guides to show you the best spots.</p>
                </div>

                <div class="card">
                    <h3>Flights</h3>
                    <p>Comfortable and well-organized flight options.</p>
                </div>

                <div class="card">
                    <h3>Transfers</h3>
                    <p>Airport and city transfers included for your convenience.</p>
                </div>

                <div class="card">
                    <h3>Hotels</h3>
                    <p>Stay in top-rated hotels with excellent service.</p>
                </div>
            </div>
        </section>


        <section id="register">
            <p>Experience the world like never before — one destination at a time.</p>
            <h3>We’re here to help. If you have any questions or need assistance, feel free to <a href="contact.php">contact</a> us anytime.</h3>
        </section>
    </main>

    <footer>
    <div class="footer-logo">NexTrip</div>

    <ul class="footer-links">
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="#tours">Tours</a></li>
        <li><a href="contact.php">ContactUs</a></li>
    </ul>

    <p>Explore the world with comfort, style, and unforgettable experiences.</p>

    <p>© 2026 NexTrip Travel. All rights reserved.</p>
</footer>
</body>
</html>