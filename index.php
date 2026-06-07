<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart School - Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="#" class="brand"><i class="fas fa-graduation-cap"></i> SmartSchool</a>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#features">Features</a>
                <a href="signup.php">Sign Up</a>
                <a href="login.php" class="btn">Login Portal</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container hero-content">
            <h1>Smart Curriculum & <br>Attendance System</h1>
            <p>Seamlessly manage students, track attendance, and organize curriculum activities with our
                state-of-the-art platform.</p>
            <div class="hero-btn-group">
                <a href="login.php" class="btn" style="padding: 15px 40px; font-size: 1.1rem;">Get Started <i
                        class="fas fa-arrow-right"></i></a>
                <a href="#features" class="btn btn-secondary"
                    style="margin-left: 15px; padding: 15px 40px; font-size: 1.1rem;">Learn More</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="features" style="background: #f8f9fa;">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose SmartSchool?</h2>
                <p>Empowering educators and inspiring students with technology.</p>
            </div>
            <div style="display: flex; gap: 60px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 300px;">
                    <h3 style="font-size: 2rem; margin-bottom: 20px; color: var(--accent-color);">Streamlined Management
                    </h3>
                    <p style="margin-bottom: 25px; font-size: 1.1rem; color: #555;">Say goodbye to paperwork. Our
                        digital solution allows for instant attendance tracking and activity logging, ensuring all data
                        is accurate and accessible.</p>
                    <ul style="list-style: none; padding-left: 0;">
                        <li style="margin-bottom: 15px; display: flex; align-items: center;"><i
                                class="fas fa-check-circle"
                                style="color: var(--secondary-color); margin-right: 15px; font-size: 1.2rem;"></i>
                            Real-time Attendance Tracking</li>
                        <li style="margin-bottom: 15px; display: flex; align-items: center;"><i
                                class="fas fa-check-circle"
                                style="color: var(--secondary-color); margin-right: 15px; font-size: 1.2rem;"></i>
                            Curriculum Activity Management</li>
                        <li style="margin-bottom: 15px; display: flex; align-items: center;"><i
                                class="fas fa-check-circle"
                                style="color: var(--secondary-color); margin-right: 15px; font-size: 1.2rem;"></i>
                            Role-based Access Control</li>
                    </ul>
                </div>
                <div style="flex: 1; min-width: 300px; text-align: center;">
                    <div class="glass-panel"
                        style="padding: 40px; border-radius: 50%; width: 400px; height: 400px; display:flex; align-items:center; justify-content:center; margin: 0 auto; background: white; box-shadow: 0 20px 50px rgba(0,0,0,0.1);">
                        <img src="https://img.freepik.com/free-vector/learning-concept-illustration_114360-6186.jpg"
                            alt="Description" style="width: 100%; border-radius: 50%;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-title">
                <h2>Our Modules</h2>
                <p>Designed for every role in the ecosystem.</p>
            </div>
            <div class="feature-grid">
                <!-- Admin Card -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3>Admin Control</h3>
                    <p>Complete control over system users, student records, and master data management with intuitive
                        boards.</p>
                </div>
                <!-- Teacher Card -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Teacher Portal</h3>
                    <p>Effortlessly mark attendance, schedule activities, and track student progress with real-time
                        updates.</p>
                </div>
                <!-- Student Card -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Student Dashboard</h3>
                    <p>Transparent view of attendance records, upcoming events, and personal achievements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3><i class="fas fa-graduation-cap"></i> SmartSchool</h3>
                    <p>Innovating education management for a brighter future.</p>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <div class="footer-links">
                        <a href="#home"><i class="fas fa-chevron-right"
                                style="font-size: 0.8rem; margin-right: 5px;"></i> Home</a>
                        <a href="#about"><i class="fas fa-chevron-right"
                                style="font-size: 0.8rem; margin-right: 5px;"></i> About</a>
                        <a href="#features"><i class="fas fa-chevron-right"
                                style="font-size: 0.8rem; margin-right: 5px;"></i> Features</a>
                        <a href="login.php"><i class="fas fa-chevron-right"
                                style="font-size: 0.8rem; margin-right: 5px;"></i> Login</a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Connect With Us</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                &copy; <?php echo date('Y'); ?> Smart School Management System. All rights reserved.
            </div>
        </div>
    </footer>
</body>

</html>