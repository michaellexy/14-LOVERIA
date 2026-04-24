<?php
session_start();
require "db.php";

$message = "";

// If already logged in, go to profile
if (isset($_SESSION["user_id"])) {
    header("Location: profile.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"]);   // email OR username
    $pass  = trim($_POST["password"]);

    if (!empty($login) && !empty($pass)) {

        // ✅ Check by email OR username
        if ($stmt = $conn->prepare("SELECT id, password FROM users WHERE email=? OR username=? LIMIT 1")) {

            $stmt->bind_param("ss", $login, $login); // bind twice
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();

                // Verify password
                if (password_verify($pass, $user["password"])) {

                    session_regenerate_id(true); // Security
                    $_SESSION["user_id"] = $user["id"];
                    
                    echo "Welcome! Login successful!";
                    header("Location: profile.php");
                    exit();

                } else {
                    $message = "Incorrect password";
                }

            } else {
                $message = "User not found";
            }

            $stmt->close();

        } else {
            $message = "Database error. Try again.";
        }

    } else {
        $message = "All fields are required";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Loveria Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

/* BODY BACKGROUND */
body{
    background: url("https://loveria-demo.livelyworks.net/imgs/home/random/beach-5483065_1920.jpg") no-repeat center center fixed;
    background-size: cover;
    height:auto;
    overflow-y: 2px;
}

/* LOGIN PANEL */
.login-wrapper{
    position:relative;
    z-index:2;
    /* height:100vh; */
    display:flex;
    justify-content:flex-end;
    margin-bottom: -150px;
    background-color: transparent;
    color:  #d8d8d8;
}

/* SCROLLABLE LOGIN BOX */
.login-panel{
    width:400px;
    background:rgba(0,0,0,0.85);
    padding:50px;
    overflow-y:auto;
    height:100vh;
    color:white;
    overflow-x: hidden;
    
}


.left-logo img{
    width:250px;
    margin-top: -500px;
}

/* Logo */
.login-logo{
    text-align:center;
    margin-bottom:25px;
}

.login-logo img{
    width:160px;
    margin-top: 20px;
}

.g-recaptcha{
    margin-bottom: 20px;
    margin-top: 10px;
    
}

/* Inputs */
input{
    width:106%;
    padding:12px;
    margin-top: 20px;
    margin-bottom:20px;
    border:none;
    border-radius:5px;
}

/* Buttons */
button, .btn-link{
    width:106%;
    padding:12px;
    margin-bottom:20px;
    border:none;
    border-radius:5px;
    font-weight:bold;
    cursor:pointer;
    text-align:center;
    display:block;
    text-decoration:none;
    color:white;
}

/* Individual colors */
.login-btn{
    background:#e91e63;
    font-size: small;
    font-weight: lighter;
}

.google-btn{
    background:#db4437;
    font-size: small;
    font-weight: lighter;
}

.facebook-btn{
    background:#1877f2;
    font-size: small;
    font-weight: lighter;
}

.otp-btn{
    background:#999;
    font-size: small;
    font-weight: lighter;
}

.create-btn{
    background:#00c853;
    margin-bottom: -400px;
    margin-top: 20px;
    padding-left: -200px;
    padding-right: -200px;
}

button:hover, .btn-link:hover{
    opacity:0.9;
}

.demo{
    background-color: black;
    width: 100%;
    position:sticky;
    padding-bottom: 30px;
    padding-top: 30px;
    margin-top: 60px;
    bottom: 0px;
    text-align:center;
    color: gray;
    font-size:14px;
    /* overlay: rgba(255, 255, 255, 0.1); */
    }

    .demo a{
        text-decoration: none;
        color: #c61d61;
    }

    .demo a:hover {
    text-decoration: underline;
    }
</style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-panel">

        <div class="login-logo">
            <a href="index.php"><img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg?ver=1687175695"></a>
        </div>

        <div style="border: 1px solid rgba(255,255,255,0.2); border-bottom: none; margin-top: 20px; margin-bottom: 20px;"></div>

        <h2 style="text-align: center; font-size: 20px; font-weight: lighter;">Login to your account</h2>

        <?php if (!empty($message)): ?>
            <p style="color:red; text-align:center;"><?php echo $message; ?></p>
        <?php endif; ?>
        <form method="POST">

            <input type="text" name="login" placeholder="Username/Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

        <!-- Clickable Buttons -->
        <a href="https://www.gmail.com" class="btn-link google-btn">
            Login with Google
        </a>

        <a href="https://www.facebook.com" class="btn-link facebook-btn">
            Login with Facebook
        </a>

        <div style="border: 1px solid rgba(255,255,255,0.2); border-bottom: none; margin-top: 20px; margin-bottom: 20px;"></div>

        <a href="otp-login.php" class="btn-link otp-btn">
            Login with OTP
        </a>

        <p  style="margin-top:10px; text-align: center; font-size: small; color: #c61d61;">Forgot Password?</p>

        <div style="border: 1px solid rgba(255,255,255,0.2); border-bottom: none; margin-top: 20px; margin-bottom: 20px;"></div>

        <p  style="text-align: center">Don't have an Account? Create one its Free!!</p>
        <a href="signup.php" class="btn-link create-btn">
            Create an Account!
        </a>

        <!-- Extra content to test scroll -->
        <div style="height:400px;"></div>

    </div>

</div>


<script>
const images = [
"https://loveria-demo.livelyworks.net/imgs/home/random/beach-5483065_1920.jpg",
"https://loveria-demo.livelyworks.net/imgs/home/random/woman-3116587_1920.jpg?sign=94874ab03dc5eb9067fac6eb85bdf3cc1266c118",
"https://loveria-demo.livelyworks.net/imgs/home/random/bride-2607219_1920.jpg?sign=e80d448b047cd5ae54cbd74dd25e986a76271fe2",
"https://loveria-demo.livelyworks.net/imgs/home/random/love-3953404_1920.jpg?sign=e7b6460bac098678af8af3bea87cff7e87056296",
"https://loveria-demo.livelyworks.net/imgs/home/random/kiss-1858088_1920.jpg?sign=070386b…",
"https://loveria-demo.livelyworks.net/imgs/home/random/red-rose-1461043_1920.jpg?sign=ce438ac91f94dc134c1f0e254836404f83cd0daa",
"https://loveria-demo.livelyworks.net/imgs/home/random/holding-hands-1149411_1920.jpg?sign=7163c43aa5c0d7cb9a4b52a0100b11a88c3c40a8"
];

const randomImage = images[Math.floor(Math.random() * images.length)];

document.querySelector("body").style.backgroundImage = `url('${randomImage}')`;
</script>


<div>
    <div class="left-logo">
        <img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg?ver=1687175695">
    </div>
</div>


<div class="demo">
        Copyright © Loveria Demo 2026
        <a href="contact.php">Contact</a>
</div>
</body>
</html>