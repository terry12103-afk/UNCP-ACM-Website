<?php

require_once "db.php";

$message = "";
$messageColor = "red";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (empty($fullname) || empty($email) ||
        empty($username) || empty($password)) {

        $message = "Please complete all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($fullname) > 100 || strlen($email) > 255) {

        $message = "Name or email is too long.";

    } elseif (strlen($username) < 4 || strlen($username) > 50) {

        $message = "Username must contain 4 to 50 characters.";

    } elseif (strlen($password) < 8 || strlen($password) > 72) {

        $message = "Password must contain 8 to 72 bytes.";

    } elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";

    } else {

        try {

            $stmt = $conn->prepare(
                "SELECT member_id FROM members
                 WHERE email = ? OR username = ?"
            );

            $stmt->execute([$email, $username]);

            if ($stmt->fetch()) {

                $message = "Username or email already exists.";

            } else {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO members
                    (fullname, email, username, password_hash)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $fullname,
                    $email,
                    $username,
                    $passwordHash
                ]);

                $message = "Account created successfully! You may now log in.";

                $messageColor = "green";

            }

        } catch (PDOException $e) {

            $message = "Registration failed. Please try again.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UNCP ACM Chapter | Registration</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .register-form {
            max-width: 600px;
            margin: 40px auto;
            padding: 35px;
            background-color: white;
            border-radius: 10px;
            border-top: 5px solid #10b981;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: left;
        }

        .register-form label {
            display: block;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
        }

        .register-form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #aaa;
            border-radius: 5px;
            font-size: 16px;
        }

        .register-form button {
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

        .register-form button:hover {
            background-color: #34d399;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: #1e40af;
            font-weight: bold;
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

        <h1>Join Our Chapter</h1>

        <h2>Your Future in Technology Starts Here</h2>

        <p>
            Connect with fellow students, develop your
            technical skills, and become part of a
            community passionate about computing.
        </p>

    </section>

    <section class="features">

        <h2>Create Your Account</h2>

        <form class="register-form" method="POST"
              action="register.php">

            <label for="fullname">Full Name</label>

            <input type="text"
                   id="fullname"
                   name="fullname"
                   placeholder="Enter your full name"
                   maxlength="100"
                   required>

            <label for="email">Email Address</label>

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email address"
                   maxlength="255"
                   required>

            <label for="username">Username</label>

            <input type="text"
                   id="username"
                   name="username"
                   placeholder="Create a username"
                   minlength="4"
                   maxlength="50"
                   required>

            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Create a password"
                   minlength="8"
                   maxlength="72"
                   autocomplete="new-password"
                   required>

            <label for="confirm_password">Confirm Password</label>

            <input type="password"
                   id="confirm_password"
                   name="confirm_password"
                   placeholder="Confirm your password"
                   autocomplete="new-password"
                   required>

            <button type="submit">Create Account</button>

            <p role="status" style="margin-top:15px;
                      font-weight:bold;
                      color:<?php echo $messageColor; ?>;">

                <?php echo htmlspecialchars($message); ?>

            </p>

            <div class="login-link">

                Already have an account?

                <a href="login.php">Login Here</a>

            </div>

        </form>

    </section>

    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            UNCP ACM Chapter | Student Website Project
        </p>

    </footer>

</body>
</html>