<?php
$sent_name = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cname = htmlspecialchars(trim($_POST['cname'] ?? ''));
    $cemail = trim($_POST['cemail'] ?? '');
    $cmessage = htmlspecialchars(trim($_POST['cmessage'] ?? ''));

    if ($cname === '') {
        $errors[] = "Please enter your name.";
    }
    if (!filter_var($cemail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($cmessage === '') {
        $errors[] = "Please enter your message.";
    }

    if (empty($errors)) {
        $sent_name = $cname;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - PlayGround Booking</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

    <header>
        <h1>PlayGround Booking System</h1>
        <nav>
            <a href="m1.php">Home</a>
            <a href="cor.php">Courts & Prices</a>
            <a href="booking.php">Book Now</a>
            <a href="contact.php" class="active">Contact Us</a>
        </nav>
    </header>

    <main>
        <h2>Get in Touch</h2>
        <p>If you have any questions or inquiries, please feel free to send us a message using the form below:</p>

        <?php if ($sent_name !== ''): ?>
            <div style="background-color: honeydew; color: darkgreen; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <h3>Message Sent Successfully!</h3>
                <p>Thank you <?php echo $sent_name; ?>, we will get back to you soon.</p>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="background-color: mistyrose; color: darkred; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <?php foreach ($errors as $err): ?>
                    <p style="margin: 3px 0;"><?php echo $err; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="contactForm" method="POST" action="contact.php">
            <div style="margin-bottom: 15px;">
                <label for="cname">Your Name:</label><br>
                <input type="text" id="cname" name="cname" placeholder="Enter your full name">
                <div id="cnameError" style="color: red; font-size: 12px; display: none; margin-top: 5px;"></div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="cemail">Email Address:</label><br>
                <input type="text" id="cemail" name="cemail" placeholder="name@example.com">
                <div id="cemailError" style="color: red; font-size: 12px; display: none; margin-top: 5px;"></div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="cmessage">Your Message:</label><br>
                <textarea id="cmessage" name="cmessage" rows="4" placeholder="Write your message here..."></textarea>
                <div id="cmessageError" style="color: red; font-size: 12px; display: none; margin-top: 5px;"></div>
            </div>

            <button type="submit">Send Message</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Web Programming Project. All rights reserved.</p>
    </footer>

    <script>
        var contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function (e) {
                var cname = document.getElementById('cname').value;
                var cemail = document.getElementById('cemail').value;
                var cmessage = document.getElementById('cmessage').value;
                var isValid = true;

                document.getElementById('cnameError').style.display = 'none';
                document.getElementById('cemailError').style.display = 'none';
                document.getElementById('cmessageError').style.display = 'none';

                if (cname.trim() === '') {
                    document.getElementById('cnameError').textContent = 'Please enter your name';
                    document.getElementById('cnameError').style.display = 'block';
                    isValid = false;
                }
                if (cemail.trim() === '') {
                    document.getElementById('cemailError').textContent = 'Please enter your email';
                    document.getElementById('cemailError').style.display = 'block';
                    isValid = false;
                }
                if (cmessage.trim() === '') {
                    document.getElementById('cmessageError').textContent = 'Please enter your message';
                    document.getElementById('cmessageError').style.display = 'block';
                    isValid = false;
                }
                if (!isValid) {
                    e.preventDefault();
                }
            });
        }
    </script>
</body>
</html>