<?php 
session_start();
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first = trim($_POST["first_name"]);
    $last  = trim($_POST["last_name"]);
    $user  = trim($_POST["username"]);
    $mobile = trim($_POST["mobile"]);
    $email = trim($_POST["email"]);
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $pass = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($pass !== $confirm) {
        $message = "Passwords do not match";
    } else {

        // ✅ FIXED: use prepare()
        $check = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
        if (!$check) {
        die("Check query failed: " . $conn->error);
        }
        $check->bind_param("ss", $email, $user);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Username or Email already exists";
        } else {

            $password = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
            INSERT INTO users
            (first_name, last_name, username, mobile, email, gender, dob, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

            if (!$stmt) {
            die("Insert query failed: " . $conn->error);
        }

            $stmt->bind_param(
            "ssssssss",
            $first, $last, $user, $mobile,
            $email, $gender, $dob, $password // ✅ FIXED
        );

            if ($stmt->execute()) {

                $_SESSION['success'] = "Account created successfully! Please login.";
                header("Location: login.php");
                exit();

            } else {
                $message = "Error: " . $stmt->error; // 🔥 show real error
            }
        }
    }
}
?>

<!-- Load jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Then your custom script -->
<script>
function checkUser(input) {
    const username = input.value.trim();

    if (username === "") {
        $("#used").html("");
        return;
    }

    $.post(
        "checkuser.php",
        { user: username },
        function (data) {
            $("#used").html(data);
        }
    );
}
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account – Loveria</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            min-height: 100vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: flex-end; /* push form to right */
            align-items: center;
            padding-right: 80px; /* spacing from edge */
            color: #fff;
            justify-content: flex-end;   /* right edge */
            align-items: flex-start;     /* top edge */
            padding: 0;   
        }

        .container {
            width: 100%;
            max-width: 500px;
            max-height: 100vh;
            padding: 40px;
            background: rgba(20, 20, 20, 0.85);
            border-radius: 10px;
            overflow-y: auto; /* form scrolls */
        }

        .logo{
            text-align: center;
        }

        .logo img {
            text-align: center;
            font-size: 36px;
            margin-bottom: 20px;
            width: 160px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }

        form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #ccc;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;      /* smaller inputs */
            background: #2a2a2a;
            border: none;
            border-right: 3px solid #ff2f6d; /* red right border */
            color: #fff;
            border-radius: 4px;
            outline: none;
            font-size: 14px;
        }


        input:focus,
        select:focus {
            border-right-color: #ff5c8a;
        }


        .row {
            display: flex;
            gap: 14px;
        }

        .terms {
            align-items: center;   /* vertical centering */
            justify-content: center; /* optional: center entire row */
            gap: 8px;
            font-size: 13px;
            margin: 15px 0 25px;
            text-align: center;
        }

        .terms span {
            color: #ff2f6d;
            cursor: pointer;
        }


        button {
            width: 100%;
            padding: 15px;
            background: #ff2f6d;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #e1265f;
        }

        .alt {
            text-align: center;
            margin-top: 25px;
        }

        .last-btn {
            margin-top: 25px;   /* Added margin top */
            text-align: center;
        }

        .last-btn a {
            display: inline-block;
            padding: 5px 10px;      /* Bigger button */
            background: #666;
            font-size: 15px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            transition: 0.3s ease;
        }

        .last-btn a:hover {
            background: #444;
        }


        .message {
            margin-top: 15px;
            color: #ff2f6d;
            text-align: center;
        }

        .bg-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 12px 0;
            text-align: center;
            background: rgba(0, 0, 0, 0.55);
            color: #ccc;
            font-size: 14px;
            z-index: 1;
        }

        .bg-footer a {
            color: #ff2f6d;
            text-decoration: none;
            font-weight: 500;
        }

        .bg-footer a:hover {
            text-decoration: underline;
        }

        .bg-logo {
            position: absolute;
            bottom: 100px;
            left: 40px;
            height: 80px;      /* adjust size if needed */
            width: auto;
            z-index: 10;        /* stays above background */
            opacity: 0.9;
        }


    </style>
</head>

<body>

<div class="container">
    <div class="logo"><a href="index.php"><img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg?ver=1687175695" alt="Loveria Logo"></a></div>
    <h2>Create an Account</h2>
    <?php if (!empty($message)): ?>
        <p style="color:red; text-align:center;"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="POST">

        <div class="row">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="first name" required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="last name" required>
            </div>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" onkeyup="checkUser(this)" placeholder="username" required>
            <div id="used" style="color:red;"></div>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="text" name="mobile" placeholder="mobile number" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="email" required>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" aria-placeholder="gender" required>
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Secret</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" placeholder="date of birth" required>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="password" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="confirm password" required>
        </div>

        <label class="terms">
            <input type="checkbox" required> 
            I accept the <span>terms and conditions</span> and <span>privacy policy</span>
        </label>

        <button type="submit">Register</button>

        <div class="alt">
            <p>Already have an account?</p>
            <div class="last-btn"><a href="login.php">Back to Login</a></div>
        </div>

        <a href="/">
    <img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg?ver=1687175695" class="bg-logo">
    </a>


        <div class="bg-footer">
    Copyright © Loveria Demo 2026 |
    <a href="contact.php">Contact</a>
</div>


        <?php if (!empty($message)): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

    </form>
</div>

<script>
    const images = [
        "https://loveria-demo.livelyworks.net/imgs/home/random/love-4679834_1920.jpg?sign=a885fdcf5272151c9de2ffda6079ef1c205ed8d0",
        "https://loveria-demo.livelyworks.net/imgs/home/random/woman-3187620_1920.jpg?sign=808d9d22ac8faccf098e389c7ac4f4aeef06a6b1",
        "https://loveria-demo.livelyworks.net/imgs/home/random/summer-2434942_1920.jpg?sign=8d7b0c4c9e22a98c6fd3ff8ac5fc857f69f25141",
        "https://loveria-demo.livelyworks.net/imgs/home/random/people-2589048_1920.jpg?sign=000374bfc73ec0320e598bfe1c650df7ae36a1b4",
        "https://loveria-demo.livelyworks.net/imgs/home/random/woman-3116587_1920.jpg?sign=94874ab03dc5eb9067fac6eb85bdf3cc1266c118"
    ];

    function setRandomBackground() {
        const randomImage = images[Math.floor(Math.random() * images.length)];

        document.body.style.backgroundImage =
            `linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('${randomImage}')`;
    }

    // Run when page loads
    window.onload = setRandomBackground;
</script>
</body>
</html>
