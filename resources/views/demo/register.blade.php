<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Brew Haven Café</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* ===== GLOBAL ===== */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f2ee;
        }

        a {
            text-decoration: none;
        }

        /* ===== HEADER ===== */
        header {
            background: #3e2723;
            color: #fff;
            padding: 15px 0;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }

        header p {
            margin: 5px 0 10px;
            font-size: 14px;
            color: #e0cfc2;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            color: #d7b49e;
        }

        /* ===== REGISTER CARD ===== */
        .register-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
        }

        .register-box {
            background: #ffffff;
            padding: 35px 30px;
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #3e2723;
        }

        /* ===== FORM FIELDS ===== */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 30px;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 5px rgba(111, 78, 55, 0.5);
        }

        /* ===== BUTTON ===== */
        .btn-register {
            width: 100%;
            padding: 14px;
            background: #6f4e37;
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #3e2723;
            transform: translateY(-2px);
        }

        /* ===== LOGIN LINK ===== */
        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link a {
            color: #6f4e37;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 480px) {
            .register-box {
                padding: 25px 20px;
            }

            nav {
                flex-direction: column;
                gap: 10px;
            }

            header h1 {
                font-size: 26px;
            }

            header p {
                font-size: 13px;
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

    <!-- REGISTER FORM -->
    <div class="register-container" id="register">
        <div class="register-box">
            <h2>Create Account</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Full Name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                     <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                </div>

                <button type="submit" class="btn-register">Register</button>
            </form>

            <div class="login-link">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </div>

</body>
</html>
