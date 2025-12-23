<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brew Haven Café</title>
    <link rel="stylesheet" href="{{asset('style.css')}}">
</head>
<body>
    <header>
        <h1>Brew Haven Café</h1>
        <p>Your daily dose of coffee & comfort ☕</p>
        <nav>
            <a href="{{ route('index') }}">Home</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        </nav>
    </header>

    <section id="home" class="hero">
        <h2>Welcome to Brew Haven</h2>
        <p>Freshly brewed coffee, handmade desserts, and cozy vibes.</p>
        <a href="#menu" class="btn">See Our Menu</a>
    </section>

    <section id="menu" class="menu">
        <h2>Our Menu</h2>
        <div class="menu-grid">
            <div class="item">
                <img src="./img/espresso.jpeg" alt="Coffee">
                <h3>Espresso</h3>
                <p>Strong & bold flavor.</p>
                <span>₹120</span>
            </div>
            <div class="item">
                <img src="./img/latte1.jpeg" alt="Latte">
                <h3>Café Latte</h3>
                <p>Creamy milk with espresso shot.</p>
                <span>₹150</span>
            </div>
            <div class="item">
                <img src="./img/croissant.jpeg" alt="Croissant">
                <h3>Butter Croissant</h3>
                <p>Flaky and freshly baked.</p>
                <span>₹90</span>
            </div>
        </div>
    </section>

    <section id="about" class="about">
        <h2>About Us</h2>
        <p>At Brew Haven Café, we believe in quality coffee and warm hospitality. Whether you're working, studying, or catching up with friends, our cozy space is perfect for you.</p>
    </section>

    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <form>
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea rows="4" placeholder="Your Message"></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>

    <footer>
        <p>© <span id="year"></span> Brew Haven Café. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>
</html>
/* ===== Global Styles ===== */

