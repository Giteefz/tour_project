<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexTrip</title>
</head>
<style>
    /* =========================
   ABOUT + PRIVACY PAGE STYLE
========================= */

.about,
.privacy {
    max-width: 900px;
    margin: 120px auto 60px;
    padding: 40px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(15,23,42,0.08);
}

/* HEADINGS */
.about h1,
.privacy h1 {
    font-size: 36px;
    margin-bottom: 20px;
    color: #0f172a;
    border-left: 5px solid #38bdf8;
    padding-left: 15px;
}

.privacy h2 {
    margin-top: 25px;
    margin-bottom: 10px;
    font-size: 20px;
    color: #0f172a;
}

/* TEXT */
.about p,
.privacy p {
    margin-bottom: 15px;
    color: #475569;
    line-height: 1.7;
}

/* =========================
   BUTTON (GLOBAL STYLE FIX)
========================= */

button {
    display: inline-block;
    padding: 15px 22px;
    background: #38bdf8;
    color: white;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 600;
    margin-bottom: 100px;
}

.btn-wrapper {
    text-align: center;
    margin-top: 40px;
}

button:hover {
    background: #0ea5e9;
    transform: translateY(-3px);
}
</style>
<body>

<section class="about">
    <h1>About NexTrip</h1>

    <p>
        NexTrip was created with a simple idea: to make travel easier, more accessible, and unforgettable for everyone.
        Founded by a passionate team of travel enthusiasts, our platform continues to grow with a focus on quality service and customer satisfaction.
    </p>

    <p>
        Today, NexTrip helps travelers discover and book carefully designed tours across the world. From relaxing getaways to adventurous experiences,
        we aim to create journeys that leave lasting memories.
    </p>

    <p>
        Our team is dedicated to tailoring travel experiences that fit every type of traveler. With a growing network of destinations and tours,
        we offer a wide range of options including city tours, nature escapes, cultural trips, and more.
    </p>

    <p>
        At NexTrip, we believe that every journey should be simple to plan, enjoyable to experience, and unforgettable to remember.
    </p>
</section>


<section class="privacy">
    <h1>Privacy Notice</h1>

    <p>
        Welcome to NexTrip’s privacy notice.
    </p>

    <p>
        NexTrip respects your privacy and is committed to protecting your personal data. This privacy notice explains how we collect, use, and safeguard your information when you visit our website or use our services.
    </p>

    <h2>1. Important Information</h2>

    <p>
        This privacy notice aims to provide you with clear information on how we collect and process your personal data when you interact with our website, including when you make a booking, submit a contact form, or communicate with us.
    </p>

    <p>
        Our website is not intended for children. We only collect data related to children when they are included in a booking made by an adult.
    </p>

    <h2>2. Who We Are</h2>

    <p>
        NexTrip is responsible for your personal data (referred to as “we”, “us”, or “our” in this policy).
    </p>

    <p>
        If you have any questions about this privacy notice, you may contact us through the contact form available on our website.
    </p>

    <h2>3. Information We Collect</h2>

    <p>
        We may collect personal information such as your name, email address, and phone number when you make a booking or contact us.
    </p>

    <h2>4. How We Use Your Information</h2>

    <p>
        Your information is used to manage bookings, respond to inquiries, and improve our services. We only use your data for legitimate business purposes.
    </p>

    <h2>5. Data Protection</h2>

    <p>
        We take appropriate security measures to protect your personal data and prevent unauthorized access, disclosure, or misuse.
    </p>

    <h2>6. Third-Party Links</h2>

    <p>
        Our website may contain links to third-party websites. We are not responsible for their privacy policies or practices. We encourage you to review their policies when visiting those sites.
    </p>

    <h2>7. Changes to This Policy</h2>

    <p>
        We may update this privacy notice from time to time. Any changes will be posted on this page.
    </p>

    <h2>8. Contact</h2>

    <p>
        If you have any questions about this privacy notice, feel free to contact us through our website.
    </p>
</section>

<div class="btn-wrapper">
    <button type="button" onclick="window.location.href='interface.php'">Back</button>
</div>

</body>
</html>