
<?php
require_once __DIR__ . '/includes/validation.php';

$success = "";
$errors = [];
$name = "";
$email = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    $errors = validateContactForm($name, $email, $message);

    if (empty($errors)) {
        $success = "Thank you! Your message has been submitted successfully.";
        $name = "";
        $email = "";
        $message = "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="QuickPOS - A simple and smart point of sale solution for modern businesses.">
    <title>QuickPOS | Smart Point of Sale</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header" id="home">
    <div class="container navbar">
        <a href="#home" class="logo">Quick<span>POS</span></a>

        <nav>
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#pricing">Pricing</a>
            <a href="#contact">Contact</a>
        </nav>

        <a href="#pricing" class="nav-button">Get Started</a>
    </div>
</header>

<main>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-content">

        <div class="hero-text">
            <span class="tag">SMART BUSINESS MANAGEMENT</span>

            <h1>Manage Your Business <span>Smarter</span> With QuickPOS</h1>

            <p>
                Simplify your daily operations with an easy-to-use point
                of sale solution. Track sales, manage inventory and get
                a clear view of your business performance.
            </p>

            <div class="hero-buttons">
                <a href="#pricing" class="btn primary-btn">Explore Plans</a>
                <a href="#features" class="btn secondary-btn">Discover Features</a>
            </div>

            <div class="hero-note">
                Simple setup. Smarter decisions. Better business.
            </div>
        </div>

        <div class="dashboard">
            <div class="dashboard-top">
                <div>
                    <small>QUICKPOS DASHBOARD</small>
                    <strong>Business Overview</strong>
                </div>
                <span class="online">● Live Preview</span>
            </div>

            <div class="dashboard-cards">
                <div class="stat-card">
                    <small>Total Sales</small>
                    <h3>$12,450</h3>
                    <span>+12.5% this month</span>
                </div>

                <div class="stat-card">
                    <small>Total Orders</small>
                    <h3>1,284</h3>
                    <span>+8.2% this month</span>
                </div>
            </div>

            <div class="chart-box">
                <div class="chart-heading">
                    <div>
                        <strong>Weekly Sales</strong>
                        <p>Sales performance overview</p>
                    </div>
                    <span class="chart-period">This Week</span>
                </div>

                <div class="chart">
                    <div class="bar" style="height:40%"></div>
                    <div class="bar" style="height:65%"></div>
                    <div class="bar" style="height:50%"></div>
                    <div class="bar" style="height:80%"></div>
                    <div class="bar" style="height:60%"></div>
                    <div class="bar" style="height:95%"></div>
                    <div class="bar" style="height:75%"></div>
                </div>

                <div class="chart-labels">
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                    <span>Sun</span>
                </div>
            </div>

            <div class="dashboard-footer">
                <span>Business performance</span>
                <strong>▲ Growing steadily</strong>
            </div>
        </div>

    </div>
</section>

<!-- FEATURES SECTION -->
<section class="features section" id="features">
    <div class="container">

        <div class="section-heading">
            <span class="tag">OUR FEATURES</span>
            <h2>Everything Your Business Needs</h2>
            <p>Powerful tools to make everyday business management easier.</p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">▣</div>
                <h3>Smart Sales</h3>
                <p>Manage daily transactions and keep your sales organized.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▤</div>
                <h3>Inventory Control</h3>
                <p>Track products and monitor stock levels with ease.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">◷</div>
                <h3>Business Reports</h3>
                <p>Understand your business performance through reports.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">♧</div>
                <h3>Customer Management</h3>
                <p>Keep customer information organized in one place.</p>
            </div>

        </div>
    </div>
</section>

<!-- PRICING SECTION -->
<section class="pricing section" id="pricing">
    <div class="container">

        <div class="section-heading">
            <span class="tag">SIMPLE PRICING</span>
            <h2>Choose the Right Plan</h2>
            <p>Flexible plans for businesses of different sizes.</p>
        </div>

        <div class="pricing-grid">

            <div class="price-card">
                <h3>Basic</h3>
                <div class="price">$9<span>/month</span></div>
                <p>For small businesses getting started.</p>

                <ul>
                    <li>Basic Sales Management</li>
                    <li>Inventory Tracking</li>
                    <li>Standard Support</li>
                </ul>

                <a href="#contact" class="btn secondary-btn">Get Started</a>
            </div>

            <div class="price-card popular">
                <span class="popular-tag">POPULAR</span>
                <h3>Pro</h3>
                <div class="price">$19<span>/month</span></div>
                <p>For growing businesses.</p>

                <ul>
                    <li>Advanced Sales Reports</li>
                    <li>Inventory Management</li>
                    <li>Priority Support</li>
                </ul>

                <a href="#contact" class="btn primary-btn">Get Started</a>
            </div>

            <div class="price-card">
                <h3>Enterprise</h3>
                <div class="price">$49<span>/month</span></div>
                <p>For larger business operations.</p>

                <ul>
                    <li>All Pro Features</li>
                    <li>Advanced Analytics</li>
                    <li>Dedicated Support</li>
                </ul>

                <a href="#contact" class="btn secondary-btn">Contact Us</a>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact section" id="contact">
    <div class="container contact-content">

        <div class="contact-info">
            <span class="tag">GET IN TOUCH</span>
            <h2>Let's Talk About Your Business</h2>

            <p>
                Have a question about QuickPOS? Send us a message
                and our team will be happy to help.
            </p>
        </div>

        <div class="contact-form">
            <h3>Send a Message</h3>

            <?php if ($success !== ""): ?>
                <div class="success-message">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="#contact">

                <label for="name">Your Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    value="<?= htmlspecialchars($name) ?>"
                >

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?= htmlspecialchars($email) ?>"
                >

                <label for="message">Your Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Write your message"
                ><?= htmlspecialchars($message) ?></textarea>

                <button type="submit" class="btn primary-btn">
                    Send Message
                </button>

            </form>
        </div>

    </div>
</section>

</main>

<!-- FOOTER SECTION -->
<footer class="footer">
    <div class="container">

        <div class="footer-content">

            <div class="footer-brand">
                <a href="#home" class="logo">Quick<span>POS</span></a>
                <p>Smart solutions for modern businesses.</p>
            </div>

            <div class="footer-navigation">
                <h3>Quick Links</h3>
                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#features">Features</a>
                    <a href="#pricing">Pricing</a>
                    <a href="#contact">Contact</a>
                </div>
            </div>

            <div class="footer-social">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">Facebook</a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">Instagram</a>
                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p class="copyright">
                &copy; <?= date("Y") ?> QuickPOS. All rights reserved.
            </p>
        </div>

    </div>
</footer>

<script src="assets/js/script.js"></script>

</body>
</html>
