<?php
session_start();
require_once "function.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Get logged-in user
$stmt = querySql("SELECT * FROM users WHERE id=?", [$user_id]);
$currentUser = $stmt->fetch();

// Get random users
$users = querySql(
    "SELECT * FROM users WHERE id != ? ORDER BY RAND() LIMIT 8",
    [$user_id]
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Loveria</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* RESET */
*{margin:0;padding:0;box-sizing:border-box}

body{
    background:#0c0c17;
    font-family:sans-serif;
    color:#fff;
    padding-top: 70px;
}

/* HEADER */
.header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:70px;
    background:#000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 20px;
    z-index:1000;
}

/* HEADER RIGHT */
.header-right{
    display:flex;
    align-items:center;
    gap:20px;
}

.icon{
    cursor:pointer;
    position:relative;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    top:70px; /* BELOW HEADER */
    left:0;
    width:220px;
    height:calc(100% - 70px);
    background:#111;
    padding:20px;
}

.sidebar a{
    display:block;
    padding:12px;
    color:#aaa;
    text-decoration:none;
}

.sidebar a:hover{
    color:#ff2c74;
}

/* MAIN */
.main{
    margin-left:240px;
    margin-top:80px;
    padding:20px;
}

/* PROFILE */
.profile{
    background:#12122a;
    padding:20px;
    border-radius:10px;
}

.cover{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    margin-top:-60px;
    border:4px solid #0c0c17;
}

/* CARD */
.card{
    background:#12122a;
    margin-top:20px;
    padding:20px;
    border-radius:10px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

/* DROPDOWN */
.dropdown{
    position:relative;
}

.dropdown-menu{
    display:none;
    position:absolute;
    right:0;
    top:40px;
    background: #1a1a2e;
    border-radius:8px;
    padding:10px;
    width:200px;
}

.dropdown-menu a{
    display:block;
    padding:10px;
    color:#fff;
    text-decoration:none;
}

.dropdown-menu a:hover{
    background:#222;
}

.dropdown:hover .dropdown-menu{
    display:block;
}

.dropdown {
    position: relative;
    width: 200px;
}

.dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
}

.dropdown-menu {
    display: none;
    position: absolute;
    width: 100%;
    top: 45px;
    left: 0;
    background: #1a1a2e;
    border-radius: 6px;
    overflow: hidden;
    z-index: 100;
}

.dropdown-menu div {
    padding: 10px;
    cursor: pointer;
}

.dropdown-menu div:hover {
    background: #222;
}

/* SHOW DROPDOWN */
.dropdown.active .dropdown-menu {
    display: block;
}

.match a{
    color: #fff;
    text-decoration:none;
}

/* MOBILE */
@media(max-width:768px){
    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .main{
        margin-left:0;
    }

    .grid{
        grid-template-columns:1fr;
    }
}

/* ENCOUNTER CARD */
.encounter-card{
    max-width: 100%;
    margin: auto;
    padding: 10px 20px;
    height: 300px;
    overflow: hidden;
}

/* COVER */
.encounter-cover{
    position: relative;
}

.encounter-cover img{
    max-width: 100%;
    height: 220px;
    object-fit: cover;
}

/* PROFILE CENTERED */
.encounter-profile{
    position: absolute;
    bottom: -120px;
    left: 50%;
    transform: translateX(-50%);
}

.encounter-profile img{
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 4px solid #0c0c17;
    object-fit: cover;
}

/* USER INFO */
.encounter-info{
    text-align: center;
    margin-top: 70px;
}

.encounter-info h4{
    margin-bottom: 5px;
}

/* BUTTONS CENTERED */
.encounter-actions{
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px 0;
}

/* BUTTON STYLES */
.encounter-actions button{
    border: none;
    cursor: pointer;
    border-radius: 50%;
    font-size: 18px;
}

/* INDIVIDUAL BUTTONS */
.like{
    background: #28a745;
    width: 25px;
    height: 25px;
}

.dislike{
    background: #dc3545;
    width: 25px;
    height: 25px;
}

.next{
    background: #fff;
    width: 40px;
    height: 40px;
}

</style>
</head>

<body>
<div class="header">

    <!-- LOGO -->
    <div>
    <a href="dashboard.php"><img src="https://loveria-demo.livelyworks.net/media-storage/logo/logo-2.svg" height="60"></a>
    </div>

    <div class="match" style=" color: #ff2c74; font-weight: bold; font-size: 18px;">
        <a href="#">🔍 Find Matches</a>
    </div>

    <!-- RIGHT ICONS -->
    <div class="header-right">
        <div class="icon"><i class="fa fa-comments"></i></div> <!-- Messages -->
        <div class="icon"><i class="fa fa-bell"></i></div> <!-- Notifications -->
        <div class="icon"><i class="fa fa-coins"></i></div> <!-- Coins -->
        <div class="icon"><i class="fa fa-rocket"></i></div> <!-- Booster -->

        <!-- ADMIN SETTINGS -->
        <div class="dropdown">
            <i class="fa fa-cog icon"></i>
            <div class="dropdown-menu">
                <a href="#">⚙ Admin Panel</a>
            </div>
        </div>

        <!-- LANGUAGE -->
    <div class="dropdown">

    <!-- ICON + SELECTED VALUE -->
    <div class="dropdown-toggle">
        <i class="fa fa-language icon"></i>
        <span id="selectedLang"><?= $currentUser['language'] ?? 'Select Language'; ?></span>
    </div>

    <!-- DROPDOWN MENU -->
    <div class="dropdown-menu">
        <div onclick="selectLang('English')">English</div>
        <div onclick="selectLang('German')">German</div>
        <div onclick="selectLang('French')">French</div>
    </div>

    <!-- HIDDEN INPUT (IMPORTANT FOR FORM) -->
    <input type="hidden" name="language" id="languageInput" value="<?= $currentUser['language']; ?>">

</div>

        <!-- PROFILE DROPDOWN -->
        <div class="dropdown">
        <img src="uploads/<?php echo !empty($currentUser['profile_image']) ? $currentUser['profile_image'] : 'default.png'; ?>" 
        width="45" 
        style="border-radius:50%;cursor:pointer;">

        <div class="dropdown-menu">
        <strong><?php echo htmlspecialchars($currentUser['first_name']); ?></strong>
        <hr>

        <a href="profile.php">👤 My Profile</a>
        <a href="setting.php">⚙ My Settings</a>
        <a href="change-password.php">🔑 Change Password</a>
        <a href="change-email.php">✉ Change Email</a>
        <a href="admin.php">⚙ Admin Panel</a>
        <a href="logout.php">🚪 Logout</a>
        </div>
    </div>

    </div>

</div> 

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php">🏠 Home</a>
    <a href="find-matches.php">🔍 Find Matches</a>
    <a href="profile.php">👤 My Profile</a>
    <a href="photos.php">📷 My Photos</a><hr>
    <a href="who-likes-me.php">👥 Who Likes Me</a>
    <a href="likes.php">💖 My Like</a>
    <a href="visitors.php">👤 Visitors</a>
    <a href="notifications.php">🔔 Notifications</a>
    <a href="blocked-users.php">🚫 Blocked Users</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h5>🔥Find</h5>

<div class="card encounter-card">

    <?php
    $encounter = querySql(
        "SELECT * FROM users WHERE id != ? ORDER BY RAND() LIMIT 1",
        [$user_id]
    )->fetch();
    ?>

    <?php if ($encounter): ?>

        <!-- COVER -->
        <div class="encounter-cover">
            <img src="uploads/<?= htmlspecialchars($encounter['cover_image'] ?? 'default-cover.jpg') ?>">

            <!-- PROFILE IMAGE CENTERED -->
            <div class="encounter-profile">
                <img src="uploads/<?= htmlspecialchars($encounter['profile_image'] ?? 'default.png') ?>">
            </div>
        </div>

        <!-- USER INFO -->
        <div class="encounter-info">
            <h4><?= htmlspecialchars($encounter['username']) ?></h4>
            <p><?= htmlspecialchars($encounter['gender']) ?></p>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="encounter-actions">
            <button class="dislike">💔</button>
            <button class="next">></button>
            <button class="like">❤️</button>
        </div>

    <?php else: ?>
        <p>No users found</p>
    <?php endif; ?>

</div>

    <div class="row">
        <?php foreach ($users as $user): ?>
            <div class="col-md-3 mb-4">
                <div class="card p-3 text-center">

                    <img src="uploads/<?= htmlspecialchars($user['profile_pic'] ?? 'default.png') ?>" class="profile-img mb-2">

                    <h6><?= htmlspecialchars($user['username']) ?></h6>

                    <small>
                        <?= htmlspecialchars($user['gender']) ?>
                    </small>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<script>
    // toggle dropdown
document.querySelector('.dropdown-toggle').onclick = function(){
    document.querySelector('.dropdown').classList.toggle('active');
};

// select language
function selectLang(value){
    document.getElementById('selectedLang').innerText = value;
    document.getElementById('languageInput').value = value;
    document.querySelector('.dropdown').classList.remove('active');
}

// close when clicking outside
document.addEventListener('click', function(e){
    if(!e.target.closest('.dropdown')){
        document.querySelector('.dropdown').classList.remove('active');
    }
});
</script>
</body>
</html>