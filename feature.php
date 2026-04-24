<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Special Features</title>
<link rel="stylesheet" href="feature.css">
</head>

<body>
<section id="features">
    <!-- your feature content here -->
    <div class="wrapper">

<!-- ================= TOP SECTION ================= -->

<div class="top">

<div class="left">
    <p class="our">Our Services</p>
    <h1>Enjoy Our Special Features</h1>
    <a class="btn" href="signup.php">Learn More</a>
</div>

<div class="right" alt="lazy">

    <!-- Credit -->
    <div class="card" >
        <div class="icon">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
        </div>
        <h4>Credit System <span class="h44"></span></h4>
        
        <p>Use credits to send gifts and stickers, making your
            conversations more fun and engaging! Purchase credits 
            easily and express yourself in a unique way.</p>
    </div>

    <!-- Search -->
    <div class="card lazy">
        <div class="icon">
            <svg viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"/>
                <line x1="16" y1="16" x2="22" y2="22"/>
            </svg>
        </div>
        <h4>Advanced Search <span class="h44"></span></h4>
        <p>Refine your search with multiple filters 
            like age, location, profession, and 
            interests. Easily find profiles that 
            match your preferences for a more 
            personalized dating experience.</p>
    </div>

    <!-- Payment -->
    <div class="card">
        <div class="icon">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="6" width="20" height="12" rx="2"/>
                <line x1="2" y1="12" x2="22" y2="12"/>
            </svg>
        </div>
        <h4>Payment Gateway <span class="h44"></span></h4>
        <p>Secure and hassle-free transactions at 
            your fingertips! Users can purchase 
            credits easily using Stripe, PayPal, 
            Razorpay, Coingate and Paystack, 
            ensuring a smooth and flexible 
            payment experience.</p>
    </div>

    <!-- Chat -->
    <div class="card ">
        <div class="icon lazy-video">
            <svg viewBox="0 0 24 24">
                <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
            </svg>
        </div>
        <h4>Modern, Dark & Beautiful <span class="h44"></span></h4>
        <p>Experience the elegance of our 
            Dark & Beautiful theme—where 
            sleek design meets seamless 
            functionality.</p>
    </div>

    <!-- Social -->
    
    <div class="card ">
        <div class="icon">
            <svg viewBox="0 0 24 24">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
        </div>
        <h4>Social Login <span class="h44"></span></h4>
        <p>Social Login is single sign-on for 
            end users. Using existing login 
            information from a social network 
            provider like Facebook or Google.</p>
    </div>

</div>
</div>

<!-- ================= KEY FEATURES ================= -->

<div class="key">
<h2 style="font-family: Katibeh, serif; font-size: 50px; color:#c61d61;
    line-height: 43px; margin-bottom: 150px; margin-top: -80px;">Key Features</h2>
<p style=" font-family: Ubuntu, sans-serif; margin-top: -130px; margin-bottom: 50px;">Explore the Features That Set Us Apart!</p>

<div class="row">
    <div class="image lazy">
        <img data-src="https://loveria-demo.livelyworks.net/imgs/home/bg-3.png" alt="">
    </div>

    <div class="text">
        <h3>Beyond Basics: Detailed Profiles</h3>
        <p>The User Profile Detail component shows 
            details about a user including contact 
            information, profile photo, Chatter 
            statistics, and topics the user is 
            knowledgeable about. On other users’ 
            profiles.</p>
    </div>
</div>

<div class="row">
<div class="text">
        <h3>Encounters that Spark Connections</h3>
        <p>Get encounter with the person, you 
            may be interested in.</p>
    </div>

    <div class="image lazy">
        <img data-src="https://loveria-demo.livelyworks.net/imgs/home/encounters.png" alt="">
    </div>
    
</div>

<div class="row">
    
        <div class="image lazy-video">
        <video 
            data-src="https://loveria-demo.livelyworks.net/imgs/home/message-video.mp4"
            muted 
            loop 
            playsinline
            preload="none"
        ></video>
    </div>

    <div class="text">
        <h3>Stay Connected, Anywhere</h3>
        <p>The messenger offers seamless 
            communication with high-quality 
            audio/video calls, an intuitive 
            interface, and built-in emoji 
            support, catering to diverse 
            preferences and keeping users 
            connected effortlessly.</p>
    </div>
</div>

<div  class="iconi">
    <div
    ><img src="https://loveria-demo.livelyworks.net/imgs/home/icons.png" alt=""></div>
</div>
    

    <h2 style="font-family: Katibeh, serif; color:black;   font-size: 43px; margin-top: 10px;
    line-height: 43px;">Your Favorite Person’s Secret Weapon!
</h2>
<p style="font-family: Ubuntu, sans-serif; margin-top: -60px;">Make every conversation count! Break the ice with ease—chat with your matches, express yourself with GIFs and emojis, or surprise them with a <br> thoughtful gift.</p>

    
    <h2 style="font-family: Katibeh, serif; color:#c61d61;   font-size: 43px; margin-top: 150px;
    line-height: 43px;">A Match Made Perfectly!</h2>
<p style=" font-family: Ubuntu, sans-serif; margin-top: -75px;">Experience meaningful connections with like-minded individuals in a safe space.</p>
    
</div>
</div>
</section>

<script>
const lazyElements = document.querySelectorAll(".lazy, .lazy-video");

const observer = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting){

            const container = entry.target;

            // IMAGE
            const img = container.querySelector("img");
            if(img){
                img.src = img.dataset.src;
                img.onload = ()=> container.classList.add("show");
            }

            // VIDEO
            const video = container.querySelector("video");
            if(video){
                video.src = video.dataset.src;
                video.load();
                video.play();
                container.classList.add("show");
            }

            observer.unobserve(container);
        }
    });
},{threshold:0.3});

lazyElements.forEach(el=>observer.observe(el));



document.addEventListener("DOMContentLoaded", function () {
    const lazyImages = document.querySelectorAll(".lazy-img");

    const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.getAttribute("data-src");
        img.classList.remove("lazy-img");
        observer.unobserve(img);
    }
    });
});

    lazyImages.forEach(img => {
    imageObserver.observe(img);
    });
});


</script>

</body>
</html>

<!-- <?php 
include "icons.php";
?> -->