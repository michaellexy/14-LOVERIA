<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
    require_once 'header.php';
// Simple PHP landing page (no backend logic needed yet)
?>

<?php
$slides = [
    [
        "img" => "heroImage.jpg",
        "title" => "Love is waiting for you.",
        "text" => "Tired of being single? Loveria Demo is the answer to your prayers. We have a wide variety of members to choose from, so you're sure to find someone who is perfect for you. Join and start your love life today!"
    ],
    [
        "img" => "heroImage2.jpg",
        "title" => "Dating should be fun.",
        "text" => "Tired of being single? Loveria Demo is the answer to your prayers. We have a wide variety of members to choose from, so you're sure to find someone who is perfect for you. Join and start your love life today!"
    ],
    [
        "img" => "heroImage3.jpg",
        "title" => "The journey to love starts here.",
        "text" => "Tired of being single? Loveria Demo is the answer to your prayers. We have a wide variety of members to choose from, so you're sure to find someone who is perfect for you. Join and start your love life today!"
    ],
    [
        "img" => "heroImage4.jpg",
        "title" => "Your soulmate is waiting for you.",
        "text" => "Tired of being single? Loveria Demo is the answer to your prayers. We have a wide variety of members to choose from, so you're sure to find someone who is perfect for you. Join and start your love life today!"
    ],
    [
        "img" => "heroImage5.jpg",
        "title" => "Find love on your own terms.",
        "text" => "Tired of being single? Loveria Demo is the answer to your prayers. We have a wide variety of members to choose from, so you're sure to find someone who is perfect for you. Join and start your love life today!"
    ],
    [
        "img" => "heroImage6.jpg",
        "title" => "The best relationships are built on shared interests.",
        "text" => "Tired of being single? Loveria Demo is the answer to your prayers. We have a wide variety of members to choose from, so you're sure to find someone who is perfect for you. Join and start your love life today!"
    ]
];

// Pick random slide
$randomSlide = $slides[array_rand($slides)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dating Should Be Fun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        section {
            width: 100%;
            overflow: hidden;
        }

        body {
            /* background: #000; */
            /* color: #fff; */
        }

        /* HERO SECTION */
        .hero {
            height: 90vh;
            background: linear-gradient(
                rgba(0,0,0,0.5),
                rgba(0,0,0,0.8)
            );
            background-image: url("<?php echo $randomSlide['img']; ?>");
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            display: flex;
            align-items: center;
            padding: 60px;
            justify-content: center;
            flex-direction: column;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero img {
            max-width: 500px;
            width: 100%;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #fff;
            text-shadow: 0 2px 5px rgba(0,0,0,0.7);
            text-transform: uppercase;
        }

        .hero p {
            font-size: 14px;
            color: #fff;
            margin-bottom: 20px;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }

        .btn {
            display: inline-block;
            background: #ff2f6d;
            color: #fff;
            padding: 5px 10px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 150;
            cursor: pointer;
            transition: 0.5s ease;
        }

        .btn:hover {
            background: #e6255e;
            transform: rotate(360deg);
        }

        .match {
            background: #000;
        }

        .match-container{
            padding: 80px 20px;
            width: 100%;
            max-height: 150px; /* give it real height */
            display: flex;
            justify-content: center;
            align-items: center;      /* horizontal center */
            text-align: center;
        }

        .match-image {
            margin-bottom: 20px;
        }

        .match-image img {
            width: 200px;   /* control image size properly */
            height: auto;
        }

        .match h2 {
            font-size: 25px;
            font-weight: 500;
            margin: 0;
            max-width: 400px;
            text-justify: center;
            color: #fff;
        }


       @media (max-width: 768px) {
    .hero {
        padding: 30px 15px;
        height: auto;
        text-align: center;
    }

    .hero h1 {
        font-size: 1.8rem;
    }

    .hero p {
        font-size: 13px;
    }

    .hero-content {
        max-width: 100%;
    }
}

@media (max-width: 768px) {
    .match-container {
        flex-direction: column;
        max-height: none;
        padding: 40px 20px;
    }

    .match h2 {
        font-size: 18px;
    }

    .match-image img {
        width: 150px;
    }
}

        .her {
    position: relative;
    height: 500px;
    background-image: url("Kiss.jpg");
    background-repeat: no-repeat;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.her::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.6);
}

/* Slider wrapper */
.slider-container {
    position: relative;
    z-index: 2;
    width: 900px;
    overflow: hidden;
}

/* Slides row */
.slider-track {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

/* Single slide */
.slide { 
    min-width: 100%;
    box-sizing: border-box;
    padding: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;      /* vertical alignment */
    justify-content: center;         /* space between image and text */
    text-align: left;
}


.slide img {
    width: 250px;
    height: 250px;
    border-radius: 5%;
    object-fit: cover;
    margin-bottom: 20px;
}

.slide-content {
    display: flex;
    flex-direction: column;   /* THIS stacks blockquote above p */
    gap: 15px;
}

.slide-content blockquote {
    font-size: 16px;
    font-style: italic;
    margin: 0;
    color: #fff;
    opacity: 0.8;
    margin-left: 50px;
}

.slide-content p {
    font-weight: 800;
    color: #fff;
    margin: 0;
    margin-left: 50px;
}


/* Buttons */
.slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    /* background: rgba(255,255,255,0.2); */
    border: none;
    color: #fff;
    font-size: 24px;
    padding: 10px 15px;
    cursor: pointer;
    z-index: 3;
}

.prev { left: 150px; }
.next { right: 150px; }

.slider-btn:hover {
    background: rgba(255,255,255,0.4);
}

@media (max-width: 768px) {
    .slider-btn {
        font-size: 18px;
        padding: 5px 10px;
    }
}

/* ================= START SECTION ================= */

.start-section {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
}

.start-section h2 {
    color: #e91e63;
    font-size: 24px;
}

/* ================= FEATURE ================= */

.fact-section {
    display: flex;
    justify-content: center;
    gap: 50px;
    padding: 60px 20px;
    background: #fafafa;
}

.fact-card {
    background: #fff;
    padding: 30px;
    width: 200px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    text-align: center;
    color: #e91e63;
    font-size: 13px;
}

.fact-card img{
    width: 100px;
}

.fact-card button{
    background: #e91e63;
    color: #fff;
    border: none;
    padding: 5px 10px;
    border-radius: 20px;
    cursor: pointer;
    text-decoration: none;
    margin-top: 20px;
}

button a{
    text-decoration: none;
}

@media (max-width: 768px) {
    .fact-section {
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    .fact-card {
        width: 90%;
    }
}

/* ================= FAQ ================= */

#faq-section {
    padding: 40px 10px;
    background: #ebe6e8;
    text-align: center;
}

#faq-section h2{
    color: #e83e8c;;
}

.faq-container {
    max-width: 500px;
    margin: 30px auto 0;
    text-align: left;
}

.faq-item {
    /* background: #fff; */
    margin-bottom: 10px;
    border-radius: 15px 20px;
    overflow: hidden;
}

.faq-question {
    cursor: pointer;
    display: flex;
    justify-content: space-between; /* pushes icon to far right */
    align-items: center;
    font-weight: 400;
    padding: 10px 14px;
    background: #f5f5f5;
    border-radius: 5px;
    width: 100%;
}

.faq-question span {
    flex: 1; /* keeps text on left */
}

.faq-toggle {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    margin-left: auto; /* forces it to right end */
}

@media (max-width: 768px) {
    .faq-container {
        max-width: 100%;
        padding: 0 10px;
    }

    .faq-question {
        font-size: 14px;
    }

    .faq-answer {
        font-size: 13px;
    }
}


/* Pink when active */
.faq-question.active {
    background: #e91e63;
    color: #fff;
}

.faq-answer {
    padding: 15px;
    display: none;
    font-size: 14px;
    border-top: 1px solid #eee;
}

.promo {
  display: flex;
  align-items: center;
  justify-content: space-around;
  padding: 50px;
  background: #fff;
  
}

.promo-text {
  max-width: 600px;
  margin-left: 150px;
}

.promo-text h1 {
  font-size: 35px;
  font-family: serif;
  font-weight: bold;
  line-height: 43px;
  color: #333;
}

.promo-text p {
  font-size: 12px;
  margin: 20px 0;
  color: #555;
  font-family: serif;
  
}

@media (max-width: 768px) {
    .promo {
        flex-direction: column;
        text-align: center;
        padding: 30px 15px;
    }

    .promo-text {
        margin: 0;
    }

    .promo-text h1 {
        font-size: 22px;
        line-height: 30px;
    }

    .promo-text p {
        font-size: 14px;
    }

    .promo-image img {
        margin: 20px 0 0;
        max-width: 200px;
    }
}

.google-play-btn img {
  width: 100px;
  transition: transform 0.2s ease;
}

.google-play-btn img:hover {
  transform: scale(1.05);
}

.promo-image img {
  max-width: 300px;
  height: auto;
  margin-right: 150px;
}


        .footer {
            background: url('people-footer.jpg') no-repeat center/cover;
            color: #fff;
            position: relative;
        }

        .footer-overlay {
            background: rgba(0,0,0,0.6);
            padding: 50px 20px;
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            height: 190px;
        }

        .footer-section {
            flex: 1;
            min-width: 200px;
            margin-top: 10px;
            height: 190px;
        }

        .footer-logo h2 {
            font-size: 32px;
            color: hotpink;
            margin: 0;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .footer-logo img {
            max-height: 60px;
        }

        .footer-section h3 {
            font-size: 16px;
            font-weight: 500;
            font-family: sans-serif;
            margin-bottom: 15px;
            color: #fff;              /* default white */
            transition: color 0.3s;   /* smooth color change */
        }

        .footer-section h3:hover {
            color: hotpink;           /* hover turns pink */
        }
/* Headings: white by default, pink on hover */
        .footer-section h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #fff;
            position: relative;
            transition: color 0.3s;
        }

/* Half-line under h3 */
        .footer-section h3::after {
            content: "";
            display: block;
            width: 40px;              /* half-line length */
            height: 2px;
            background: hotpink;
            margin-top: 8px;
            transition: width 0.3s;
        }

/* Hover effect */
        .footer-section h3:hover {
            color: hotpink;
        }

/* Social icons spacing */
        .footer-section ul li a i {
            margin-right: 8px;
            color: #7f7f7f;           /* icon color */
            transition: color 0.3s;
        }

        .footer-section ul li:hover a i {
            color: #fff;              /* invert on hover if desired */
        }
        .footer-section ul li a i { 
            margin-right: 8px; 
            color: #7f7f7f; /* icon color */ 
            background: #000; /* circle background */ 
            border-radius: 50%; /* makes it round */ 
            width: 20px; /* circle size */ 
            height: 20px; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 14px; /* icon size */ 
            transition: background 0.3s, color 0.3s; 
        }

   /* Hover effect for icons */ 
        .footer-section ul li:hover a i { 
            background: #7f7f7f; 
            color: #fff; 
        }


        .footer-section p {
            font-size: 10px;
            line-height: 1.6;
            color:#7f7f7f ;
        }
        .footer-section p:hover{
            color: #fff;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
            padding: 5px;
            transition: background 0.3s, color 0.3s;
            color: #7f7f7f;
            font-size: 5px;
        }

        .footer-section ul li:hover {
            background: rgba(255,255,255,0.2);
            color: hotpink;
            border-radius: 5px;
        }

        .footer-section ul li a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
            color: #7f7f7f;
            font-size: 13px;
            line-height:0.5 ;
        }

        .footer-section ul li:hover a {
            color: #fff;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            font-size: 13px;
            border-top: 1px solid rgba(255,255,255,0.3);
            padding-top: 15px;
            color: #7f7f7f;
        }

        .footer-container {
    height: auto;
}

.footer-section {
    height: auto;
}

@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .footer-section {
        width: 100%;
    }

    .footer-section ul li {
        font-size: 14px;
    }

    .footer-section p {
        font-size: 13px;
    }
}

html {
    scroll-behavior: smooth;
}
    </style>
</head>
<body>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
        <h1 id="heroTitle"><?php echo $randomSlide['title']; ?></h1>
        <p id="heroText"><?php echo $randomSlide['text']; ?></p>
            <a href="#register" class="btn">Get Started</a>
        </div>
        </section>

    <!-- MATCH SECTION -->
    <section class="match">
        <div class="match-container">
        <div class="match-image">
            <img src="Loveria-match.png" alt="Match">
        </div>
            <h2>Find Your Perfect Match - Love Begins Here</h2>
        </div>
    </section>

    <?php 
    require_once 'about.php';
    ?>

    <?php 
    require_once 'feature.php';
    ?>

    <!-- HERO -->
<section class="her">

    <div class="slider-btn prev">ο←</div>
    <div class="slider-btn next">→ο</div>

    <div class="slider-container">
        <div class="slider-track">

            <div class="slide">
                <img src="Slide-1.jpg">
                <div class="slide-content">
                <blockquote>"The features are so easy to use, and I was able to meet amazing people within days. Highly recommend for anyone looking for a real connection!"</blockquote>
                <p>— Sophia Consultant from Bangalore</p>
                </div>
            </div>

            <div class="slide">
                <img src="Slide-2.jpg">
                <div class="slide-content">
                <blockquote>"I never thought I find a connection so genuine. This platform made it easy to meet someone special. Truly a great experience!"</blockquote>
                <p>—Bobby From Dubai</p>
                </div>
            </div>

            <div class="slide">
                <img src="Slide-3.jpg">
                <div class="slide-content">
                <blockquote>"I was skeptical at first, but the perfect match really works! I found someone who shares my interests and values. So happy I joined!"</blockquote>
                <p>—Isabella from USA</p>
                </div>
            </div>

            <div class="slide">
                <img src="Slide-4.jpg">
                <div class="slide-content">
                <blockquote>"The platform helped me connect with like-minded individuals. Its user-friendly, and I love how quickly I was able to start conversations!"</blockquote>
                <p>—Frankie from America</p>
                </div>
            </div>

        </div>
    </div>

</section>

<!-- START -->
<section class="start-section">
    <img src="logo-2 (1).svg" alt="Logo" width="150" style="margin-bottom: 15px;">
    <h2>Start Your Love Story Today</h2>
    <p>Sign up & find your match</p>
</section>

<!-- FEATURE -->
<section class="fact-section">
    <div>
        <img src="call-to-action.png" width="120">
    </div>

    <div class="fact-card">
        <img src="https://loveria-demo.livelyworks.net/imgs/home/heart-list.png" alt="">
        <h3>A Perfect Match On Your Terms</h3>
        <button><a href="signup.php">Sign Up</a></button>
    </div>
</section>

<section id="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Explore helpful information to get started or resolve your queries with ease.</p>

    <div class="faq-container">
        <div class="faq-item">
            <div class="faq-question">How does this dating platform work?</div>
            <div class="faq-answer">We match you based on your interests, preferences, and personality traits. Just sign up, create your profile, and start connecting with like-minded singles!</div>
        </div>

        <div class="faq-item">
            <div class="faq-question">Is my personal information safe?</div>
            <div class="faq-answer">Absolutely! We prioritize your privacy with top-notch security and encryption, ensuring your data stays confidential.</div>
        </div>

        <div class="faq-item">
            <div class="faq-question">What makes this platform different from other dating apps?</div>
            <div class="faq-answer">We focus on meaningful connections, real-time compatibility insights, and a unique matchmaking algorithm!</div>
        </div>

        <div class="faq-item">
            <div class="faq-question">What happens if I find my perfect match?</div>
            <div class="faq-answer">Congratulations! You can continue your journey on or off the platform—our goal is to help you find love.</div>
        </div>

        <div class="faq-item">
            <div class="faq-question">Can I filter matches based on my preferences?</div>
            <div class="faq-answer">Yes! Use advanced filters like age, location, interests, and lifestyle preferences to find your ideal match.</div>
        </div>

        <div class="faq-item">
            <div class="faq-question">Can I use the platform on both mobile and desktop?</div>
            <div class="faq-answer">Yes! Our platform is fully responsive, allowing you to connect anytime, anywhere, on any device.</div>
        </div>
    </div>
</section>

    <section class="promo"> 
            <div class="promo-text"> 
                <h1>Start your profitable Dating app!</h1> 
                <p style="font-weight: bold; font-size: 16px;">Your next adventure is just a tap away - download now and start exploring!</p>
                <span style="color: red; font-size: 16px; font-weight: bold; padding: 5px; border-radius: 5px;">Available On</span><br><br>
                <a href="https://play.google.com/store/apps/details?id=net.livelyworks.loveria_demo&amp;pcampaignid=web_share" class="google-play-btn"> 
                    <img src="play-store.png" alt="Get it on Google Play"> 
                </a> 
            </div> 
            <div class="promo-image"> 
                <img src="dating-app.png" alt="Loveria App Preview"> 
            </div> 
        </section>

    <footer class="footer">
<div class="footer-overlay">
    <div class="footer-container">
    <!-- Logo column -->
    <div class="footer-section footer-logo">
        
        
        <img src="logo-2.svg" class="come" alt="Loveria Logo">
    
    </div>

    <!-- Treat Me Beautiful -->
    <div class="footer-section">
        <h3>Treat Me Beautiful</h3>
        <p>
        Discover meaningful connections with<br> personalized matches, a safe platform, and<br> a global community, your journey to love<br> starts here.
        </p>
</div>

    <!-- Quick Links -->
    <div class="footer-section">
        <h3>Quick Links</h3>
        <ul>
        <li><a href="#features">Features</a></li>
        <li><a href="#faq-section">FAQ</a></li>
        <li><a href="contact.php">Contact us</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="signup.php">Register</a></li>
        </ul>
    </div>

    <!-- Social Links -->
    <div class="footer-section">
        <h3>Social Links</h3>
        <ul>
        <li><a href="facebook.com"><i class="fa-brands fa-facebook-f"></i>Facebook</a></li>
        <li><a href="instagram.com"><i class="fa-brands fa-instagram"></i>Instagram</a></li>
        <li><a href="linkedIn.com"><i class="fa-brands fa-linkedin-in"></i>LinkedIn</a></li>
        <li><a href="twitter.com"><i class="fa-brands fa-twitter"></i>Twitter</a></li>
        </ul>
    </div>
    </div>

    <!-- Bottom Line -->
    <div class="footer-bottom">
    <p>Copyright © Loveria Demo 2026</p>
    </div>
</div>
</footer>
<script>
    /* Slider Logic */
const track = document.querySelector(".slider-track");
const slides = document.querySelectorAll(".slide");
const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");

let index = 0;

function updateSlider() {
    track.style.transform = `translateX(-${index * 100}%)`;
}

nextBtn.addEventListener("click", () => {
    index = (index + 1) % slides.length;
    updateSlider();
});

prevBtn.addEventListener("click", () => {
    index = (index - 1 + slides.length) % slides.length;
    updateSlider();
});

/* FAQ Toggle */
document.querySelectorAll(".faq-question").forEach(item => {
    item.addEventListener("click", () => {
        const answer = item.nextElementSibling;
        answer.style.display =
            answer.style.display === "block" ? "none" : "block";

        // toggle pink background
        item.classList.toggle("active");
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(item => {
        const question = item.querySelector(".faq-question");
        const answer = item.querySelector(".faq-answer");

        // Initial collapsed state
        answer.style.maxHeight = "0px";
        answer.style.overflow = "hidden";
        answer.style.transition = "max-height 0.4s ease";

        // Create arrow button
        const button = document.createElement("button");
        button.classList.add("faq-toggle");
        button.innerHTML = "▼";
        button.style.transition = "transform 0.3s ease";

        // Align arrow to right
        question.style.display = "flex";
        question.style.justifyContent = "space-between";
        question.style.alignItems = "center";

        question.appendChild(button);

        // Toggle collapsible
        question.addEventListener("click", function () {
            const isOpen = answer.style.maxHeight !== "0px";

            if (isOpen) {
                answer.style.maxHeight = "0px";
                button.style.transform = "rotate(0deg)";
            } else {
                answer.style.maxHeight = answer.scrollHeight + "px";
                button.style.transform = "rotate(180deg)";
            }
        });
    });
});
</script>
</body>
</html>
