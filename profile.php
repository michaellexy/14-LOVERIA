<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile_image, cover_image FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

/* ================= HELPER FUNCTION ================= */
function val($key){
    return $_POST[$key] ?? null;
}

/* ================= UPDATE BIO ================= */
if (isset($_POST['update_bio'])) {

    $stmt = $conn->prepare("UPDATE users SET bio=? WHERE id=?");
    $stmt->bind_param("si", $_POST['bio'], $user_id);
    $stmt->execute();

    header("Location: profile.php");
    exit();
}

if (isset($_POST['update_location'])) {

    $stmt = $conn->prepare("UPDATE users SET location=? WHERE id=?");
    $stmt->bind_param("si", $_POST['location'], $_SESSION['user_id']);
    $stmt->execute();

    header("Location: profile.php");
    exit();
}


/* ================= UPDATE LOOKS ================= */
if (isset($_POST['update_looks'])) {

    $stmt = $conn->prepare("
        UPDATE users SET 
        height=?, ethnicity=?, body_type=?, hair_color=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssi",
        $_POST['height'],
        $_POST['ethnicity'],
        $_POST['body_type'],
        $_POST['hair_color'],
        $user_id
    );

    $stmt->execute();
    header("Location: profile.php");
    exit();
}


/* ================= UPDATE PERSONALITY ================= */
if (isset($_POST['update_personality'])) {

    $stmt = $conn->prepare("
        UPDATE users SET 
        nature=?, friends=?, children=?, pets=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssi",
        $_POST['nature'],
        $_POST['friends'],
        $_POST['children'],
        $_POST['pets'],
        $user_id
    );

    $stmt->execute();
    header("Location: profile.php");
    exit();
}


/* ================= UPDATE LIFESTYLE ================= */
if (isset($_POST['update_lifestyle'])) {

    $stmt = $conn->prepare("
        UPDATE users SET 
        religion=?, live_with=?, car=?, travel=?, smoke=?, drink=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssi",
        $_POST['religion'],
        $_POST['live_with'],
        $_POST['car'],
        $_POST['travel'],
        $_POST['smoke'],
        $_POST['drink'],
        $user_id
    );

    $stmt->execute();
    header("Location: profile.php");
    exit();
}


/* ================= UPDATE FAVORITES ================= */
if (isset($_POST['update_favorites'])) {

    $stmt = $conn->prepare("
        UPDATE users SET music_genre=?, singer=?, song=?, hobby=?, sports=?, book=?, color=?, movie=?, event=?, inspired_from=?, dish=? WHERE id=?;
    ");

    $stmt->bind_param(
    "sssssssssssi", // 11 strings + 1 integer = 12
    $_POST['music_genre'],
    $_POST['singer'],
    $_POST['song'],
    $_POST['hobby'],
    $_POST['sports'],
    $_POST['book'],
    $_POST['color'],
    $_POST['movie'],
    $_POST['event'],
    $_POST['inspired_from'],
    $_POST['dish'],
    $user_id
);

    $stmt->execute();
    header("Location: profile.php");
    exit();
}

// $allowed = ['image/jpeg', 'image/png', 'image/jpg'];

// if (!in_array($_FILES['profile_image']['type'], $allowed)) {
//     die("Invalid profile image type");
// }
// if (!in_array($_FILES['cover_image']['type'], $allowed)) {
//     die("Invalid cover image type");
// }

/* ================= IMAGE UPLOAD ================= */
if (isset($_POST['update_images'])) {

    $uploadDir = "uploads/";

    $profileImage = $user['profile_image'];
    $coverImage   = $user['cover_image'];

    // PROFILE IMAGE
    if (!empty($_FILES['profile_image']['name'])) {
        $profileImage = time() . "_profile_" . $_FILES['profile_image']['name'];
        move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadDir . $profileImage);

        if (!empty($_POST['old_profile_image']) && file_exists($uploadDir . $_POST['old_profile_image'])) {
            unlink($uploadDir . $_POST['old_profile_image']);
        }
    }

    // COVER IMAGE
    if (!empty($_FILES['cover_image']['name'])) {
        $coverImage = time() . "_cover_" . $_FILES['cover_image']['name'];
        move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $coverImage);

        if (!empty($_POST['old_cover_image']) && file_exists($uploadDir . $_POST['old_cover_image'])) {
            unlink($uploadDir . $_POST['old_cover_image']);
        }
    }

    $stmt = $conn->prepare("UPDATE users SET profile_image=?, cover_image=? WHERE id=?");
    $stmt->bind_param("ssi", $profileImage, $coverImage, $user_id);
    $stmt->execute();

    header("Location: profile.php");
    exit();
}

/* ================= FETCH USER ================= */
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* RESET */
*{margin:0;padding:0;box-sizing:border-box}

body{
    background:#0c0c17;
    font-family:sans-serif;
    color:#fff;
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
    top:70px;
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

/* PROFILE CARD */
.profile{
    background:#12122a;
    padding:20px;
    border-radius:10px;
}

/* COVER SECTION */
.profile-wrapper {
    max-width: 100%;
    margin: auto;
}

.cover {
    position: relative;
    height:400px;
    border-radius: 12px;
    background-size: cover;
    background-position: center;
}

/* PROFILE IMAGE */
.profile-img {
    position: absolute;
    left: 20px;
    bottom: 50px;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    border: none;
    background-size: cover;
    background-position: center;
    cursor: pointer;
}

/* USER INFO */
.user-details {
    position: absolute;
    top: 15px;
    left: 100px;
    color: #000;
}

.user-details h2 {
    margin: 0;
    font-size: 22px;
}

.user-details p {
    margin-top: 3px;
    font-size: 14px;
    color: #000;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

/* CARD */
.card{
    background:#12122a;
    margin-top:20px;
    padding:20px;
    border-radius:10px;
}

/* INFO ROW */
.info-row{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    border-bottom:1px solid #222;
}

.label{
    width:40%;
    color:#aaa;
    font-size:13px;
    font-weight:bold;
}

.value{
    width:60%;
}

/* FORM */
input, textarea {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: none;
    margin-top: 5px;
}

/* BUTTON */
.btn{
    background:#ff2c74;
    padding:10px;
    border:none;
    color:#fff;
    cursor:pointer;
    border-radius:5px;
    margin-top:10px;
}

.save-btn {
    margin-top: 10px;
    padding: 5px 10px;
    background: #ff2c74;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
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

/* DROPDOWN */
.dropdown{
    position:relative;
}

.dropdown-menu{
    display:none;
    position:absolute;
    right:0;
    top:40px;
    background:#1a1a2e;
    border-radius:8px;
    padding:10px;
    width:200px;
    cursor: pointer;
}

.dropdown-menu a{
    display:block;
    padding:10px;
    color:#fff;
    text-decoration:none;
}

.dropdown-menu a:hover{
    background: #222;
}

.dropdown:hover .dropdown-menu{
    display:block;
}

/* HIDE FILE INPUT */
input[type="file"]{
    display:none;
}

/* MOBILE FIX */
@media(max-width:768px){

    .header{
        flex-direction:column;
        height:auto;
        gap:10px;
    }

    .header-right{
        flex-wrap:wrap;
        justify-content:center;
    }

    .sidebar{
        display:none;
    }

    .main{
        margin-left:0;
        margin-top:100px;
    }

    .grid{
        grid-template-columns:1fr;
    }

    .info-row{
        flex-direction:column;
    }

    .label, .value{
        width:100%;
    }

    .profile-img{
        width:90px;
        height:90px;
        bottom:-40px;
    }

    .user-details{
        left: 120px;
    }
}

.match a{
    text-decoration: none;
    color: #fff;
    font-family: fuzzy-bubbles, sans-serif;
}

.section-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.edit-btn{
    cursor:pointer;
    color: #ff2c74;
    font-size:14px;
}

.field{
    margin-bottom:15px;
}

.field label{
    display:block;
    font-size:13px;
    color: #aaa;
    margin-bottom:5px;
}

.field input,
.field textarea{
    width:100%;
    padding:10px;
    border:none;
    border-radius:5px;
}

.view-value{
    font-weight:bold;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr; /* 2 columns */
    gap: 15px;
}

@media(max-width:768px){
    .form-grid{
        grid-template-columns: 1fr; /* 1 column on mobile */
    }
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
        <a href="find-matches.php">🔍 Find Matches</a>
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
        <span id="selectedLang"><?= $user['language'] ?? 'Select Language'; ?></span>
    </div>

    <!-- DROPDOWN MENU -->
    <div class="dropdown-menu">
        <div onclick="selectLang('English')">English</div>
        <div onclick="selectLang('German')">German</div>
        <div onclick="selectLang('French')">French</div>
    </div>

    <!-- HIDDEN INPUT (IMPORTANT FOR FORM) -->
    <input type="hidden" name="language" id="languageInput" value="<?= $user['language']; ?>">

</div>

        <!-- PROFILE DROPDOWN -->
        <div class="dropdown">
            <img src="uploads/<?php echo !empty($user['profile_image']) ? $user['profile_image'] : 'default.png'; ?>" 
            width="45" 
            style="border-radius:50%;cursor:pointer;">

            <div class="dropdown-menu">
                <strong><?php echo $user['first_name']; ?></strong>
                <hr>

                <a href="profile.php">👤 My Profile</a>
                <a href="settings.php">⚙ My Settings</a>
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
    <a href="likes.php">💖 My Like</a>
    <a href="visitors.php">👤 Visitors</a>
    <a href="notifications.php">🔔 Notifications</a>
    <a href="blocked-users.php">🚫 Blocked Users</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- PROFILE -->
<div class="profile-wrapper">

<form method="POST" enctype="multipart/form-data">

    <div class="cover">

        <!-- EDIT COVER ICON -->
        <input type="file" name="cover_image" id="coverUpload">
        <div class="cover" style="background-image:url('uploads/<?= $user['cover_image']; ?>')">
            <label for="coverUpload"><i class="fa fa-pen edit-btn" onclick="toggleSection('about')"></i></label>
        </div>

        <!-- PROFILE IMAGE -->
        <label for="profileUpload" class="profile-img"></label>
        <input type="file" name="profile_image" id="profileUpload">
        <div class="profile-img" style="background-image:url('uploads/<?= $user['profile_image']; ?>')"></div>

        <!-- USER INFO -->
        <div class="user-details">
            <h2>
                <?= htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?>
                , <?= $user['age']; ?>
            </h2>
            <p><?= htmlspecialchars($user['location'] ?? "No location"); ?></p>
        </div>

    </div>

    <!-- HIDDEN OLD FILES -->
    <input type="hidden" name="old_profile_image" value="<?= $user['profile_image']; ?>">
    <input type="hidden" name="old_cover_image" value="<?= $user['cover_image']; ?>">

    <button type="submit" name="update_images" class="save-btn">Save Changes</button>

</form>

</div>


<div class="card">

    <div class="section-header">
        <h3>👤 About Me</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('about')"></i>
    </div>

    <div id="about_view">
        <div class="view-value"><?= htmlspecialchars($user['bio']); ?></div>
    </div>

    <form method="POST" id="about_edit" style="display:none;">
        <input type="hidden" name="update_bio">

        <div class="field">
            <label>Bio</label>
            <textarea name="bio"><?= $user['bio']; ?></textarea>
        </div>

        <button class="btn">Save</button>
    </form>

</div>

<div class="card">

    <div class="section-header">
        <h3>Basic Information</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('basic')"></i>
    </div><hr><br>

    <div id="basic_view" class="form-grid">

    <div class="field">
        <label>First Name</label>
        <div class="view-value"><?= htmlspecialchars($user['first_name']); ?></div>
    </div>

    <div class="field">
        <label>Last Name</label>
        <div class="view-value"><?= htmlspecialchars($user['last_name']); ?></div>
    </div>

    <div class="field">
        <label>Gender</label>
        <div class="view-value"><?= htmlspecialchars($user['gender']); ?></div>
    </div>

    <div class="field">
        <label>Language</label>
        <div class="view-value"><?= htmlspecialchars($user['language']); ?></div>
    </div>

    <div class="field">
        <label>Relationship Status</label>
        <div class="view-value"><?= htmlspecialchars($user['relationship_status']); ?></div>
    </div>

    <div class="field">
        <label>Work Status</label>
        <div class="view-value"><?= htmlspecialchars($user['work_status']); ?></div>
    </div>

    <div class="field">
        <label>Education</label>
        <div class="view-value"><?= htmlspecialchars($user['education']); ?></div>
    </div>

    <div class="field">
        <label>Location</label>
        <div class="view-value"><?= htmlspecialchars($user['location']); ?></div>
    </div>

    <div class="field">
        <label>Birthdate</label>
        <div class="view-value"><?= htmlspecialchars($user['dob']); ?></div>
    </div>

    <div class="field">
        <label>Mobile Number</label>
        <div class="view-value"><?= htmlspecialchars($user['mobile']); ?></div>
    </div>

</div>

    <form method="POST" id="basic_edit" class="form-grid" style="display:none;">

    <input type="hidden" name="update_basic">

    <div class="field">
        <label>First Name</label>
        <input name="first_name" value="<?= $user['first_name']; ?>">
    </div>

    <div class="field">
        <label>Last Name</label>
        <input name="last_name" value="<?= $user['last_name']; ?>">
    </div>

    <div class="field">
        <label>Gender</label>
        <input name="gender" value="<?= $user['gender']; ?>">
    </div>

    <div class="field">
        <label>Language</label>
        <input name="language" value="<?= $user['language']; ?>">
    </div>

    <div class="field">
        <label>Relationship Status</label>
        <input name="relationship_status" value="<?= $user['relationship_status']; ?>">
    </div>

    <div class="field">
        <label>Work Status</label>
        <input name="work_status" value="<?= $user['work_status']; ?>">
    </div>

    <div class="field">
        <label>Education</label>
        <input name="education" value="<?= $user['education']; ?>">
    </div>

    <div class="field">
        <label>Location</label>
        <input name="location" value="<?= $user['location']; ?>">
    </div>

    <div class="field">
        <label>Birthdate</label>
        <input name="dob" type="date" value="<?= $user['dob']; ?>">
    </div>

    <div class="field">
        <label>Mobile Number</label>
        <input name="mobile" value="<?= $user['mobile']; ?>">
    </div>

    <!-- FULL WIDTH BUTTON -->
    <div style="grid-column: span 2;">
        <button class="btn">Save</button>
    </div>

</form>

</div>

<?php
// You can later store this in DB
$location = "Lagos, Nigeria";
?>

<div class="card">

    <!-- HEADER -->
    <div class="section-header">
        <h3>Location</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('location')"></i>
    </div><hr>

    <!-- VIEW MODE -->
    <div id="location_view">

        <!-- GOOGLE MAP EMBED -->
        <iframe 
            src="https://www.google.com/maps?q=<?= urlencode($location); ?>&output=embed"
            width="100%" 
            height="300" 
            style="border:0;border-radius:10px;"
            allowfullscreen="" 
            loading="lazy">
        </iframe>

        <p style="margin-top:10px;">
            <?= htmlspecialchars($location); ?>
        </p>

    </div>

    <!-- EDIT MODE -->
    <form method="POST" id="location_edit" style="display:none;">

        <input type="hidden" name="update_location">

        <div class="field">
            <label>Enter Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($location); ?>">
        </div>

        <button class="btn">Save</button>
    </form>

</div>

<!-- APPEARANCE -->
<div class="card">

    <div class="section-header">
        <h3>Looks</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('looks')"></i>
    </div><hr><br>

    <div id="looks_view" class="form-grid">

        <div class="field">
            <label>Height</label>
            <div class="view-value"><?= $user['height']; ?></div>
        </div>

        <div class="field">
            <label>Body Type</label>
            <div class="view-value"><?= $user['body_type']; ?></div>
        </div>

        <div class="field">
            <label>Ethnicity</label>
            <div class="view-value"><?= $user['ethnicity']; ?></div>
        </div>

        <div class="field">
            <label>Hair Color</label>
            <div class="view-value"><?= $user['hair_color']; ?></div>
        </div>

    </div>

    <form method="POST" id="looks_edit" class="form-grid" style="display:none;">
        <input type="hidden" name="update_looks">

        <div class="field">
            <label>Height</label>
            <input name="height" value="<?= $user['height']; ?>">
        </div>

        <div class="field">
            <label>Body Type</label>
            <input name="body_type" value="<?= $user['body_type']; ?>">
        </div>

        <div class="field">
            <label>Ethnicity</label>
            <input name="ethnicity" value="<?= $user['ethnicity']; ?>">
        </div>

        <div class="field">
            <label>Hair Color</label>
            <input name="hair_color" value="<?= $user['hair_color']; ?>">
        </div>

        <button class="btn">Save</button>
    </form>

</div>

<!-- PERSONALITY -->
<div class="card">

    <div class="section-header">
        <h3>Personality</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('personality')"></i>
    </div><hr><br>

    <div id="personality_view" class="form-grid">

        <div class="field">
            <label>Nature</label>
            <div class="view-value"><?= $user['nature']; ?></div>
        </div>

        <div class="field">
            <label>Friends</label>
            <div class="view-value"><?= $user['friends']; ?></div>
        </div>

        <div class="field">
            <label>Children</label>
            <div class="view-value"><?= $user['children']; ?></div>
        </div>

        <div class="field">
            <label>Pets</label>
            <div class="view-value"><?= $user['pets']; ?></div>
        </div>

    </div>

    <form method="POST" id="personality_edit" class="form-grid" style="display:none;">
        <input type="hidden" name="update_personality">

        <div class="field">
            <label>Nature</label>
            <input name="nature" value="<?= $user['nature']; ?>">
        </div>

        <div class="field">
            <label>Friends</label>
            <input name="friends" value="<?= $user['friends']; ?>">
        </div>

        <div class="field">
            <label>Children</label>
            <input name="children" value="<?= $user['children']; ?>">
        </div>

        <div class="field">
            <label>Pets</label>
            <input name="pets" value="<?= $user['pets']; ?>">
        </div>

        <button class="btn">Save</button>
    </form>

</div>

<!-- LIFESTYLE -->
<div class="card">

    <div class="section-header">
        <h3>Lifestyle</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('lifestyle')"></i>
    </div><hr><br>

    <div id="lifestyle_view" class="form-grid">

        <div class="field">
            <label>Religion</label>
            <div class="view-value"><?= $user['religion']; ?></div>
        </div>

        <div class="field">
            <label>I live With</label>
            <div class="view-value"><?= $user['live_with']; ?></div>
        </div>

        <div class="field">
            <label>Car</label>
            <div class="view-value"><?= $user['car']; ?></div>
        </div>

        <div class="field">
            <label>Travel</label>
            <div class="view-value"><?= $user['travel']; ?></div>
        </div>

        <div class="field">
            <label>Smoke</label>
            <div class="view-value"><?= $user['smoke']; ?></div>
        </div>

        <div class="field">
            <label>Drink</label>
            <div class="view-value"><?= $user['drink']; ?></div>
        </div>

    </div>

    <form method="POST" id="lifestyle_edit" class="form-grid" style="display:none;">
        <input type="hidden" name="update_lifestyle">

        <div class="field">
            <label>Religion</label>
            <input name="religion" value="<?= $user['religion']; ?>">
        </div>

        <div class="field">
            <label>I live With</label>
            <input name="live_with" value="<?= $user['live_with']; ?>">
        </div>

        <div class="field">
            <label>Car</label>
            <input name="car" value="<?= $user['car']; ?>">
        </div>

        <div class="field">
            <label>Travel</label>
            <input name="travel" value="<?= $user['travel']; ?>">
        </div>

        <div class="field">
            <label>Smoke</label>
            <input name="smoke" value="<?= $user['smoke']; ?>">
        </div>

        <div class="field">
            <label>Drink</label>
            <input name="drink" value="<?= $user['drink']; ?>">
        </div>

        <button class="btn">Save</button>
    </form>

</div>

<!-- FAVORITES -->
<div class="card">

    <div class="section-header">
        <h3>Favorites</h3>
        <i class="fa fa-pen edit-btn" onclick="toggleSection('favorites')"></i>
    </div><hr><br>

    <div id="favorites_view" class="form-grid">

        <div class="field">
            <label>Music Genre</label>
            <div class="view-value"><?= $user['music_genre']; ?></div>
        </div>

        <div class="field">
            <label>Singer</label>
            <div class="view-value"><?= $user['singer']; ?></div>
        </div>

        <div class="field">
            <label>Song</label>
            <div class="view-value"><?= $user['song']; ?></div>
        </div>

        <div class="field">
            <label>Hobby</label>
            <div class="view-value"><?= $user['hobby']; ?></div>
        </div>

        <div class="field">
            <label>Sports</label>
            <div class="view-value"><?= $user['sports']; ?></div>
        </div>

        <div class="field">
            <label>Book</label>
            <div class="view-value"><?= $user['book']; ?></div>
        </div>

        <div class="field">
            <label>Dish</label>
            <div class="view-value"><?= $user['dish']; ?></div>
        </div>

        <div class="field">
            <label>Color</label>
            <div class="view-value"><?= $user['color']; ?></div>
        </div>

        <div class="field">
            <label>Movie</label>
            <div class="view-value"><?= $user['movie']; ?></div>
        </div>

        <div class="field">
            <label>Event</label>
            <div class="view-value"><?= $user['event']; ?></div>
        </div>

        <div class="field">
            <label>Inspired From</label>
            <div class="view-value"><?= $user['inspired_from']; ?></div>
        </div>

    </div>

    <form method="POST" id="favorites_edit" class="form-grid" style="display:none;">
        <input type="hidden" name="update_favorites">

        <div class="field">
            <label>Music Genre</label>
            <input name="music_genre" value="<?= $user['music_genre']; ?>">
        </div>

        <div class="field">
            <label>Singer</label>
            <input name="singer" value="<?= $user['singer']; ?>">
        </div>

        <div class="field">
            <label>Song</label>
            <input name="song" value="<?= $user['song']; ?>">
        </div>

        <div class="field">
            <label>Hobby</label>
            <input name="hobby" value="<?= $user['hobby']; ?>">
        </div>

        <div class="field">
            <label>Sports</label>
            <input name="sports" value="<?= $user['sports']; ?>">
        </div>

        <div class="field">
            <label>Book</label>
            <input name="book" value="<?= $user['book']; ?>">
        </div>

        <div class="field">
            <label>Color</label>
            <input name="color" value="<?= $user['color']; ?>">
        </div>

        <div class="field">
            <label>Movie</label>
            <input name="movie" value="<?= $user['movie']; ?>">
        </div>

        <div class="field">
            <label>Event</label>
            <input name="event" value="<?= $user['event']; ?>">
        </div>

        <div class="field">
            <label>Inspired From</label>
            <input name="inspired_from" value="<?= $user['inspired_from']; ?>">
        </div>


        <button class="btn">Save</button>
    </form>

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

function toggleSection(section){

    let view = document.getElementById(section + "_view");
    let edit = document.getElementById(section + "_edit");

    if(view.style.display === "none"){
        view.style.display = "block";
        edit.style.display = "none";
    } else {
        view.style.display = "none";
        edit.style.display = "block";
    }
}

document.querySelector('.edit-btn').onclick = () => {
    document.getElementById('coverUpload').click();
};

document.querySelector('.profile-img').onclick = () => {
    document.getElementById('profileUpload').click();
};
</script>
</body>
</html>