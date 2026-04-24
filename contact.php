<?php
// Start session for messages
session_start();

// Your email address (where messages will be sent)
$admin_email = "michaellexy75@email.com";

// // Google reCAPTCHA Secret Key
// $recaptcha_secret = "YOUR_RECAPTCHA_SECRET_KEY";

// $errors = [];
// $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs
    $name = trim(htmlspecialchars($_POST["name"]));
    $email = trim(filter_var($_POST["email"], FILTER_SANITIZE_EMAIL));
    $subject = trim(htmlspecialchars($_POST["subject"]));
    $message = trim(htmlspecialchars($_POST["message"]));
    $recaptcha_response = $_POST["g-recaptcha-response"];

    // Validation
    if (empty($name)) $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($subject)) $errors[] = "Subject is required.";
    if (empty($message)) $errors[] = "Message cannot be empty.";

    // // Verify reCAPTCHA
    // if (empty($recaptcha_response)) {
    //     $errors[] = "Please verify that you are not a robot.";
    // } else {
    //     $verify = file_get_contents(
    //         "https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response"
    //     );
    //     $captcha_success = json_decode($verify);

    //     if (!$captcha_success->success) {
    //         $errors[] = "reCAPTCHA verification failed.";
    //     }
    // }

    // If no errors, send email
    if (empty($errors)) {

        $email_subject = "Contact Form: " . $subject;
        $email_body = "You have received a new message.\n\n".
                    "Name: $name\n".
                    "Email: $email\n\n".
                    "Message:\n$message";

        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";

        if (mail($admin_email, $email_subject, $email_body, $headers)) {
            $success = "Your message has been sent successfully!";
        } else {
            $errors[] = "Something went wrong. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loveria - Contact</title>
    <style>
        /* Full page background */
/* Full page background */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

/* Background wrapper */
.contact-wrapper {
    display: flex;
    justify-content: flex-end;
    align-items: stretch;
    min-height: 100vh;
    position: relative;
}

/* Dark overlay (no blur) */
.contact-wrapper::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 0;
}

/* Form Panel */
.contact-form {
    width: 350px;
    height: 100vh;
    padding: 30px 20px;
    background: rgba(0, 0, 0, 0.85); /* solid dark, no blur */
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    z-index: 1;
}

/* Logo */
.logo {
    text-align: center;
}

.logo img {
    margin-bottom: 5px;
    width: 160px;
}

/* Title */
.form-title {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 400;
}

label {
    display: block;
    font-size: 14px;
    margin-bottom: 5px;
    color: #ccc;
}

/* Inputs */
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
    background: #4b4a4a;
    border: none;
    border-right: 2px solid #e91e63;
    color: #fff;
    outline: none;
}

.contact-form textarea {
    resize: none;
    height: 80px;
}

/* Main Submit Button */
.contact-form button.submit-btn {
    width: 100%;
    padding: 12px;
    border: none;
    background: #e91e63;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    border-radius: 5px;
    transition: 0.3s;
    margin-top: 10px;
}

.contact-form button.submit-btn:hover {
    background: #c2185b;
}

/* Back to Login Button */
.back-btn {
    display: block;
    width: 140px;
    margin: 20px auto 0; /* centered */
    padding: 10px 2px;
    background: #666;
    color: #fff;
    font-size: 13px;
    text-align: center;
    text-decoration: none;
    border-radius: 4px;
    transition: 0.3s ease;
}

.back-btn:hover {
    background: #444;
}

/* Messages */
.error {
    background: #ff4d4d;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
}

.success {
    background: #4CAF50;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
}

/* Footer */
.ct-footer {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 12px 0;
    text-align: center;
    background: rgba(0, 0, 0, 0.7);
    color: #ccc;
    font-size: 14px;
}

.ct-footer a {
    color: #ff2f6d;
    text-decoration: none;
}

.ct-footer a:hover {
    text-decoration: underline;
}

/* Responsive */
@media(max-width: 768px) {
    .contact-wrapper {
        justify-content: center;
    }

    .contact-form {
        width: 90%;
        height: auto;
        margin: 40px 0;
    }
}
    </style>
</head>
<body>

<div class="contact-wrapper">

    <div class="contact-form">
        <!-- Logo -->
        <div class="logo">
            <a href="index.php"><img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg?ver=1687175695" alt="Loveria logo"></a>
        </div>

        <!-- Title -->
        <h2 class="form-title">Contact</h2>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success">
                <p><?php echo $success; ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="Name">Full Name</label>
            <input type="text" name="name" placeholder="Full Name" required>
            <label for="Email">Email</label>
            <input type="email" name="email" placeholder="Email" required>
            <label for="Subject">Subject</label>
            <input type="text" name="subject" placeholder="Subject" required>
            <label for="message">Message</label>
            <textarea name="message" placeholder="Message" required></textarea>
            <!-- Google reCAPTCHA -->
            <!-- <div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div> -->
            <button type="submit" class="submit-btn">Submit</button>
        </form>
        
        <a href="login.php" class="back-btn">Back to Login</a>
    </div>

    <div class="ct-footer">
    Copyright © Loveria Demo 2026 |
    <a href="contact.php">Contact</a>
    </div>
        
<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
</div>

<script>
    const images = [
        "https://loveria-demo.livelyworks.net/imgs/home/random/love-4679834_1920.jpg?sign=a885fdcf5272151c9de2ffda6079ef1c205ed8d0",
        "https://loveria-demo.livelyworks.net/imgs/home/random/woman-3187620_1920.jpg?sign=808d9d22ac8faccf098e389c7ac4f4aeef06a6b1",
        "https://loveria-demo.livelyworks.net/imgs/home/random/summer-2434942_1920.jpg?sign=8d7b0c4c9e22a98c6fd3ff8ac5fc857f69f25141",
        "https://loveria-demo.livelyworks.net/imgs/home/random/people-2589048_1920.jpg?sign=000374bfc73ec0320e598bfe1c650df7ae36a1b4",
        "https://loveria-demo.livelyworks.net/imgs/home/random/woman-3116587_1920.jpg?sign=94874ab03dc5eb9067fac6eb85bdf3cc1266c118"
    ];

    const randomImage = images[Math.floor(Math.random() * images.length)];

    document.body.style.backgroundImage =
        "linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('" + randomImage + "')";
</script>
</body>
</html>
