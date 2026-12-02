<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UNCP ACM Chapter | Member Dashboard</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .member-profile {
            max-width: 650px;
            margin: 30px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            border-top: 5px solid #10b981;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: left;
        }

        .member-profile p {
            margin-bottom: 15px;
        }

        .member-profile strong {
            color: #1e40af;
        }

        .member-status {
            color: #065f46;
            font-weight: bold;
        }

        .dashboard-btn {
            display: inline-block;
            background-color: #10b981;
            color: #0b132b;
            padding: 12px 20px;
            margin-top: 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .dashboard-btn:hover {
            background-color: #34d399;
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
            <a href="dashboard.php">Dashboard</a>
            <a href="login.php" class="join-btn">Logout</a>
        </nav>

    </header>

    <section class="hero">

        <h1>Member Dashboard</h1>

        <h2>Welcome, ACM Member!</h2>

        <p>
            Your central location for chapter activities,
            member information, learning opportunities,
            and professional development.
        </p>

    </section>

    <section class="features">

        <h2>My Member Profile</h2>

        <div class="member-profile">

            <p><strong>Full Name:</strong> Test Student</p>

            <p><strong>Username:</strong> TestStudent</p>

            <p><strong>Email:</strong> student@example.com</p>

            <p>
                <strong>Membership Status:</strong>
                <span class="member-status">Demo Account</span>
            </p>

        </div>

    </section>

    <section class="features">

        <h2>Member Resources</h2>

        <div class="card-container">

            <div class="card">

                <h3>Chapter Events</h3>

                <p>
                    Explore workshops, meetings,
                    networking opportunities, and
                    collaborative activities.
                </p>

                <a href="events.php" class="dashboard-btn">
                    View Events
                </a>

            </div>

            <div class="card">

                <h3>Learning Resources</h3>

                <p>
                    Discover computing research,
                    educational materials, and
                    professional resources.
                </p>

                <a href="https://www.acm.org/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="dashboard-btn">
                    Explore ACM
                </a>

            </div>

            <div class="card">

                <h3>Member Support</h3>

                <p>
                    Have questions about your membership
                    or chapter activities? Visit our
                    contact page.
                </p>

                <a href="contact.php" class="dashboard-btn">
                    Contact Us
                </a>

            </div>

        </div>

    </section>

    <footer>

        <p>
            &copy; <?php echo date("Y"); ?>
            UNCP ACM Chapter | Student Website Project
        </p>

    </footer>

</body>
</html>