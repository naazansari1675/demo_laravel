<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brew Haven Café | Contact</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f2ee;
            margin: 0;
            color: #333;
        }

        a { text-decoration: none; }

        .layout_padding {
            padding: 90px 0;
        }

        /* HEADER */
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
        }

        nav a:hover {
            color: #d7b49e;
        }

        /* CONTACT */
        .contact_section {
            background-color: #f7f3ef;
        }

        .contact_taital {
            text-align: center;
            font-size: 38px;
            font-weight: 700;
            color: #3e2723;
            margin-bottom: 40px;
        }

        .contact_section_2 {
            background: #ffffff;
            padding: 40px 20px;
            border-radius: 15px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        .mail_section_1 {
            max-width: 650px;
            margin: auto;
        }

        .mail_text,
        .massage-bt {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 18px;
            border-radius: 30px;
            border: 1px solid #ddd;
            font-size: 15px;
            outline: none;
        }

        .massage-bt {
            border-radius: 20px;
            resize: none;
        }

        .mail_text:focus,
        .massage-bt:focus {
            border-color: #6f4e37;
        }

        .send_bt {
            text-align: center;
        }

        .send_bt button {
            background: #6f4e37;
            color: #fff;
            padding: 14px 45px;
            border-radius: 30px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .send_bt button:hover {
            background: #3e2723;
            transform: translateY(-2px);
        }

        .map_main {
            margin-top: 60px;
        }

        .map-responsive {
            overflow: hidden;
            padding-bottom: 56.25%;
            position: relative;
            height: 0;
            border-radius: 15px;
        }

        .map-responsive iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 10px;
            }

            header h1 {
                font-size: 28px;
            }

            .contact_taital {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>

<!-- HEADER -->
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

<!-- CONTACT SECTION -->
<div class="contact_section layout_padding">
    <div class="container">
        <h1 class="contact_taital">Get In Touch</h1>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="container-fluid">
        <div class="contact_section_2">

            <form action="{{ route('contact') }}" method="POST">
                @csrf

                <div class="mail_section_1">
                    <input type="text" name="name" class="mail_text" placeholder="Your Name" required>
                    <input type="email" name="email" class="mail_text" placeholder="Your Email" required>
                    <input type="text" name="phone" class="mail_text" placeholder="Your Phone" required>

                    <textarea class="massage-bt" name="message" rows="5" placeholder="Message" required></textarea>

                    <div class="send_bt">
                        <button type="submit">Send</button>
                    </div>
                </div>
            </form>

            <div class="map_main">
                <div class="map-responsive">
                    <iframe
                        src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&q=Eiffel+Tower+Paris+France"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
