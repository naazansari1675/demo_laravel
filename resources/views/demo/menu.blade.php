<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brew Haven Café</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* ===== GLOBAL ===== */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f2ee;
            color: #333;
        }

        a {
            text-decoration: none;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(rgba(62,39,35,0.7), rgba(62,39,35,0.7)),
                url('https://images.unsplash.com/photo-1509042239860-f550ce710b93') center/cover no-repeat;
            color: #fff;
            text-align: center;
            padding: 110px 20px;
        }

        .hero h2 {
            font-size: 44px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero .btn {
            display: inline-block;
            background: #6f4e37;
            color: #fff;
            padding: 14px 36px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .hero .btn:hover {
            background: #3e2723;
            transform: translateY(-2px);
        }

        /* ===== MENU SECTION ===== */
        .menu {
            padding: 90px 20px;
            background: #f7f3ef;
            text-align: center;
        }

        .menu h2 {
            font-size: 38px;
            color: #3e2723;
            margin-bottom: 50px;
            font-weight: 700;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .menu .item {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .menu .item:hover {
            transform: translateY(-6px);
        }

        .menu .item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .menu .item h3 {
            font-size: 22px;
            color: #3e2723;
            margin-bottom: 5px;
        }

        .menu .item p {
            font-size: 15px;
            color: #555;
            margin-bottom: 10px;
        }

        .menu .item span {
            font-size: 18px;
            font-weight: 700;
            color: #6f4e37;
        }
         header {
            background: #3e2723;
            color: #fff;
            padding: 20px 0;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 36px;
            font-weight: 700;
        }

        header p {
            margin: 6px 0 15px;
            font-size: 16px;
            color: #e0cfc2;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        nav a {
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            color: #d7b49e;
        }


        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero h2 {
                font-size: 32px;
            }

            .menu h2 {
                font-size: 30px;
            }
        }
    </style>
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
            
        </nav>
    </header>

<!-- MENU SECTION -->
<section id="menu" class="menu">
    <h2>Our Menu</h2>

    <div class="menu-grid">
        <div class="item">
            <img src="./img/espresso.jpeg" alt="Espresso">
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
            <img src="{{ asset('img/cappuccino.jpg') }}" alt="Cappuccino">
            <h3>Cappuccino</h3>
            <p>Perfect balance of milk & foam.</p>
            <span>₹140</span>
        </div>

        <div class="item">
            <img src="{{ asset('img/mocha.jpg') }}" alt="Mocha">
            <h3>Mocha</h3>
            <p>Chocolate blended espresso.</p>
            <span>₹170</span>
        </div>

        <div class="item">
            <img src="./img/croissant.jpeg" alt="Croissant">
            <h3>Butter Croissant</h3>
            <p>Flaky and freshly baked.</p>
            <span>₹90</span>
        </div>

        <div class="item">
            <img src="{{ asset('img/brownie.jpg') }}" alt="Brownie">
            <h3>Chocolate Brownie</h3>
            <p>Rich & fudgy delight.</p>
            <span>₹110</span>
        </div>

        <div class="item">
            <img src="{{ asset('img/garlicbread.jpg') }}" alt="Cheesecake">
            <h3>Garlic Breads</h3>
            <p>Garlic bread bliss.</p>
            <span>₹300</span>
        </div>

          <div class="item">
            <img src="{{ asset('img/cheesecake.jpg') }}" alt="Cheesecake">
            <h3>Cheesecake</h3>
            <p>Classic creamy cheesecake.</p>
            <span>₹180</span>
        </div>
    </div>
</section>

</body>
</html>
