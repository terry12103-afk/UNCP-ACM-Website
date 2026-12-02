<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UNCP ACM Chapter | Contact</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .contact-form {
            max-width: 650px;
            margin: 40px auto;
            padding: 35px;
            background-color: white;
            border-radius: 10px;
            border-top: 5px solid #10b981;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: left;
        }

        .contact-form label {
            display: block;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #aaa;
            border-radius: 5px;
            font-size: 16px;
            font-family: Arial, sans-serif;
        }

        .contact-form textarea {
            min-height: 150px;
            resize: vertical;
        }

        .contact-form button {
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

        .contact-form button:hover {
            background-color: #34d399;
        }

        #form-message {
            margin-top: 15px;
            color: #065f46;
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

        <h1>Contact Us</h1>

        <h2>Let's Connect</h2>

        <p>
            Have questions about membership, chapter activities,
            or opportunities to get involved? We would love
            to hear from you.
        </p>

    </section>

    <section class="features">

        <h2>Send Us a Message</h2>

        <form class="contact-form" id="contactForm">

            <label for="name">Full Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   placeholder="Enter your full name"
                   required>

            <label for="email">Email Address</label>

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email address"
                   required>

            <label for="subject">Subject</label>

            <input type="text"
                   id="subject"
                   name="subject"
                   placeholder="Enter your subject"
                   required>

            <label for="message">Message</label>

            <textarea id="message"
                      name="message"
                      placeholder="Enter your message"
                      required></textarea>

            <button type="submit">Send Message</button>

            <p id="form-message" role="status"></p>

        </form>

    </section>

    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            UNCP ACM Chapter | Student Website Project
        </p>

    </footer>

    <script>

        document.getElementById("contactForm")
            .addEventListener("submit", function(event) {

                event.preventDefault();

                document.getElementById("form-message")
                    .textContent =
                    "Form validated successfully. Message delivery is not connected yet.";

            });

    </script>

</body>
</html>