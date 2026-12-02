<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UNCP ACM Chapter | Login</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .login-form {
            max-width: 500px;
            margin: 40px auto;
            padding: 35px;
            background-color: white;
            border-radius: 10px;
            border-top: 5px solid #10b981;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: left;
        }

        .login-form label {
            display: block;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
        }

        .login-form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #aaa;
            border-radius: 5px;
            font-size: 16px;
        }

        .login-form button {
            width: 100%;
            background-color: #10b981;
            color: #0b132b;
            padding: 14px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-form button:hover {
            background-color: #34d399;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: #1e40af;
            font-weight: bold;
        }

        #login-message {
            margin-top: 15px;
            font-weight: bold;
            color: #065f46;
        }

    </style>

</head>

<body>

    <header>

        <div class="logo">UNCP ACM Chapter</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="events.php">Events</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="join-btn">Join ACM</a>
        </nav>

    </header>

    <section class="hero">

        <h1>Member Login</h1>

        <h2>Welcome Back!</h2>

        <p>
            Log in to your account to access your member
            dashboard and stay connected with the
            UNCP ACM community.
        </p>

    </section>

    <section class="features">

        <h2>Access Your Account</h2>

        <form class="login-form" id="loginForm">

            <label for="username">Username</label>

            <input type="text"
                   id="username"
                   name="username"
                   placeholder="Enter your username"
                   required>

            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Enter your password"
                   required>

            <button type="submit">Login</button>

            <p id="login-message" role="status"></p>

            <div class="register-link">

                Not a member yet?

                <a href="register.php">Create an Account</a>

            </div>

        </form>

    </section>

    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            UNCP ACM Chapter | Student Website Project
        </p>

    </footer>

    <script>

        document.getElementById("loginForm")
            .addEventListener("submit", function(event) {

                event.preventDefault();

                document.getElementById("login-message")
                    .textContent =
                    "Login form validated successfully. Authentication is not connected yet.";

            });

    </script>

</body>
</html>