<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireSmart</title>
</head>
<body>
<div class="container">
    <div class="nav-container">
        <nav>
            <h3 class="logo">HireSmart</h3>
            <ul>
                <li><a href="">Home page</a></li>
                <li><a href="#qualities">What We Offer You</a></li>
                <li><a href="#contactus">Contact Us</a></li>
                <li><a href="Login.php">Login</a></li>
            </ul>
        </nav>
    </div>

    <div class="hero">
        <div class="content">
            <h1>Looking to streamline resume <span>filtering</span> and hire the right candidate?</h1>
            <h3><span>HireSmart</span> helps you select the best and most suitable resumes tailored to your specific requirements</h3>
        </div>
    </div>

    <section id="qualities">
        <h2>What We Offer You?</h2>
    </section>
    
    <section class="qualities-container">

<div class="quality">
    <div class="header-container">
    <i class="fa-solid fa-star"></i>
    <h3>High quality</h3>
    </div>
    <p>We provide you with a high-quality experience, optimized performance, and carefully designed content.</p>
</div>
<div class="quality">
    <div class="header-container">
    <i class="fa-solid fa-user-lock"></i>
    <h3>Privacy and Security</h3>
    </div>
    <p>We ensure your data is protected using advanced encryption and customizable privacy settings.</p>
</div>
<div class="quality">
    <div class="header-container">
    <i class="fa-solid fa-map-location-dot"></i>
    <h3>Availability</h3>
    </div>
    <p>We help you easily search specific cities to meet your needs in an optimal way.</p>
</div>
</section>



    <!-- Contact Us Section -->
    <section id="contactus" class="contact-us">
        <h5>Contact Us</h5>
        <form action="https://formspree.io/f/xjkvkalo" method="POST">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>
            <label for="message">Your Message:</label>
            <textarea name="message" id="msg" cols="30" rows="5"></textarea>
            <button class="btn" type="submit">Send</button>
        </form>
    </section>

    
</div>
</body>
</html>



