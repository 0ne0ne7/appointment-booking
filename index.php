<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocCare - Home</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1f2937; background: #f8fafc; }
        header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1rem 0; }
        nav { max-width: 1100px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 24px; font-weight: 700; }
        .nav-links { list-style: none; display: flex; gap: 24px; align-items: center; }
        .nav-links a { color: white; text-decoration: none; font-weight: 500; }
        .nav-links a.active { border-bottom: 2px solid white; padding-bottom: 4px; }
        .hero { max-width: 1100px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 1.2fr 1fr; gap: 32px; align-items: center; }
        .hero h1 { font-size: 42px; line-height: 1.2; margin-bottom: 12px; }
        .hero p { color: #4b5563; margin-bottom: 20px; }
        .cta-row { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { display: inline-block; text-decoration: none; padding: 12px 18px; border-radius: 8px; font-weight: 600; }
        .btn-primary { background: #667eea; color: white; }
        .btn-secondary { border: 1px solid #cbd5e1; color: #1f2937; background: white; }
        .panel { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .cards { max-width: 1100px; margin: 20px auto 50px; padding: 0 20px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .card { background: white; border-radius: 12px; padding: 18px; box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
        .card h3 { margin-bottom: 8px; }
        .card p { color: #4b5563; margin-bottom: 12px; }
        footer { margin-top: 30px; padding: 20px; text-align: center; color: #64748b; }
        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; }
            .cards { grid-template-columns: 1fr; }
            .nav-links { gap: 14px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">DocCare</div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="service.html">Services</a></li>
                <li><a href="appointments.html">Appointments</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="feedback.html">Feedback</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div>
                <h1>Welcome to DocCare</h1>
                <p>Book appointments quickly, find the right medical service, and stay connected with your healthcare provider in one place.</p>
                <div class="cta-row">
                    <a class="btn btn-primary" href="appointments.html">Book Appointment</a>
                    <a class="btn btn-secondary" href="service.html">Explore Services</a>
                </div>
            </div>
            <div class="panel">
                <h3>Why Patients Use DocCare</h3>
                <p>Fast booking workflow, clear service options, and a single place to manage healthcare requests.</p>
                <p><strong>Hours:</strong> Mon-Sat, 8:00 AM - 8:00 PM</p>
                <p><strong>Support:</strong> +1 (555) 123-4567</p>
            </div>
        </section>

        <section class="cards">
            <article class="card">
                <h3>Easy Booking</h3>
                <p>Choose specialty, date, and time in a few clicks.</p>
                <a href="appointments.html">Go to Appointments</a>
            </article>
            <article class="card">
                <h3>Trusted Services</h3>
                <p>View available care categories and treatment options.</p>
                <a href="service.html">See Services</a>
            </article>
            <article class="card">
                <h3>Need Help?</h3>
                <p>Send us a message and we will respond quickly.</p>
                <a href="contact.php">Contact Support</a>
            </article>
        </section>
    </main>

    <footer>
        &copy; 2026 DocCare. All rights reserved.
    </footer>
</body>
</html>
