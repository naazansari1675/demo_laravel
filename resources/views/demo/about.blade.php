<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Our Coffee Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap (optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
/* =====================
   GLOBAL STYLES
===================== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f2ee;
    margin: 0;
    padding: 0;
    color: #333;
}

a {
    text-decoration: none;
}

/* =====================
   HEADER & NAVBAR
===================== */
header {
    background: #3e2723;
    color: #fff;
    padding: 20px 0;
    text-align: center;
}

header h1 {
    margin: 0;
    font-size: 36px;
}

header p {
    margin: 5px 0 15px;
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

/* =====================
   HERO SECTION
===================== */
.hero {
    background: linear-gradient(rgba(62,39,35,0.7), rgba(62,39,35,0.7)),
                url('https://images.unsplash.com/photo-1509042239860-f550ce710b93') center/cover no-repeat;
    color: white;
    padding: 100px 20px;
    text-align: center;
}

.hero h2 {
    font-size: 42px;
    margin-bottom: 15px;
}

.hero p {
    font-size: 18px;
    margin-bottom: 25px;
}

.hero .btn {
    background: #6f4e37;
    color: #fff;
    padding: 14px 35px;
    border-radius: 30px;
    font-weight: 600;
    transition: 0.3s;
}

.hero .btn:hover {
    background: #3e2723;
}

/* =====================
   ABOUT SECTION
===================== */
.layout_padding {
    padding: 90px 0;
}

.about_section {
    background-color: #f7f3ef;
}

.about_section_2 {
    background: #ffffff;
    padding: 45px;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

.about_taital_box {
    padding: 15px;
}

.about_taital {
    font-size: 38px;
    color: #3e2723;
    font-weight: 700;
    margin-bottom: 10px;
}

.about_taital_1 {
    font-size: 26px;
    color: #795548;
    font-weight: 600;
    margin-bottom: 15px;
}

.about_text {
    font-size: 16px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 25px;
}

/* Read More Button */
.readmore_btn a {
    display: inline-block;
    background: #6f4e37;
    color: #ffffff;
    padding: 12px 30px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 30px;
    transition: 0.3s ease-in-out;
}

.readmore_btn a:hover {
    background: #3e2723;
    transform: translateY(-2px);
}

/* Image */
.image_iman {
    text-align: center;
}

.about_img {
    max-width: 100%;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

/* =====================
   RESPONSIVE
===================== */
@media (max-width: 768px) {
    header h1 {
        font-size: 30px;
    }

    .hero h2 {
        font-size: 32px;
    }

    .about_section_2 {
        padding: 25px;
    }

    .about_taital {
        font-size: 30px;
    }

    .about_taital_1 {
        font-size: 22px;
    }

    nav {
        flex-direction: column;
        gap: 10px;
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

<div class="about_section layout_padding">
    <div class="container">
        <div class="about_section_2">
            <div class="row align-items-center">
                
                <div class="col-md-6">
                    <div class="about_taital_box">
                        <h1 class="about_taital">About Our Shop</h1>
                        <h2 class="about_taital_1">Coffee Distribution</h2>
                        <p class="about_text">
                            Coffee distribution has a more-or-less normal distribution of letters,
                            as opposed to using 'Content here, content here', making it look like
                            readable English. Many desktop publishing packages and web page editors.
                        </p>
                        <div class="readmore_btn">
                            <a href="#">Read More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="image_iman">
                        <img src="{{ asset('img/about-img.png') }}" alt="Coffee Image" class="about_img">

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
