<?php
// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loveria</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font (optional) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
    body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
}

/* HEADER DEFAULT (before scroll) */
header {
    position: fixed;
    padding: 5px 15px; 
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    transition: all 0.3s ease;
    height: 100px;
}

/* HEADER AFTER SCROLL */
header.scrolled {
    background: #fff;   /* turns white */
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Default link color (white on black background) */
.nav-menu a,
.dropdown-toggle {
    color: #fff;
    transition: color 0.3s ease;
}

/* When header becomes white */
header.scrolled .nav-menu a,
header.scrolled .dropdown-toggle {
    color: #000;
}

.nav-menu a:hover,
.dropdown-toggle:hover {
    color: #e91e63;
}

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
        }

        .logo img {
            height: 40px;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
        }

        .nav-menu a:hover {
            color: #e91e63;
        }

        /* .language {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            font-size: 14px;
            color: #000;
            font-weight: bold;
        } */

        .login-btn {
            background: #e91e63;
            color: #fff;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 400;
        }

        .login-btn:hover {
            background: #d81b60;
        }

.dropdown-toggle {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
}

.dropdown-toggle:hover{
    color: #e91e63;
}

.dropdown-menu {
    position: absolute;
    top: 120%;
    right: 0;
    background: #fff;
    color: #000;
    list-style: none;
    padding: 8px 0;
    margin: 0;
    min-width: 140px;
    border-radius: 6px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    display: none;
    z-index: 999;
    border: none;
}

.dropdown-menu li {
    padding: 10px 14px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.dropdown-menu li:hover {
    background: #f5f5f5;
}

.language-dropdown.active .dropdown-menu {
    display: block;
}

/* MOBILE STYLES */
@media (max-width: 768px) {

    .menu-toggle {
        display: block;
    }

    .nav-menu {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        background: #fff;
        flex-direction: row;
        align-items: center;
        padding: 20px;
        gap: 15px;
    }

    .nav-menu.active {
        display: flex;
    }

    .nav-menu a {
        color: #000;
        width: 100%;
    }

    .login-btn {
        width: 100%;
        text-align: center;
    }

    .dropdown-toggle {
        width: 100%;
    }
}

</style>
</head>
<script>
window.addEventListener("scroll", function() {
    const header = document.querySelector("header");

    if (window.scrollY > 50) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }
});
</script>

<body>
<?php 
?>
<header>
    <div class="nav-container">

        <!-- Logo -->
        <div class="logo">
            <img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg?ver=1687175695" alt="">
        </div>

        <!-- Navigation -->
        <nav class="nav-menu">
            <a href="#About Us">About Us</a>
            <a href="#features">Features</a>
            <a href="contact.php">Contact</a>

            <!-- Language -->
            <div class="language-dropdown">
    <select class="dropdown-toggle" id="langToggle">
            English
        <option data-lang="English">English</option>
        <option data-lang="French">French</option>
        <option data-lang="Spanish">Spanish</option>
        <option data-lang="Dutch">Dutch</option>
        <option data-lang="Chinese">Chinese</option>
        </select>
    </select>
</div>


            <!-- Login -->
            <a href="login.php" class="login-btn">Login</a>
        </nav>
    </div>
</body>
</header>
