<?php 

$host = 'localhost';
$database = 'loveria';
$username = 'root';
$password = '';
$chrs = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$database;charset=$chrs";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

# ===============================
# DATABASE HELPER
# ===============================
function querySql($query, $params = [])
{
    global $pdo;

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    return $stmt;
}

# ===============================
# CREATE TABLE
# ===============================
function createTable($name, $query)
{
    querySql("CREATE TABLE IF NOT EXISTS $name ($query)");
    echo "Table '$name' ready.<br>";
}

# ===============================
# SANITIZE (ONLY FOR OUTPUT)
# ===============================
function sanitize($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

# ===============================
# SESSION DESTROY
# ===============================
function destroySession()
{
    $_SESSION = [];

    if (session_id() != "" || isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 2592000, '/');
    }

    session_destroy();
}

# ===============================
# SHOW PROFILE
# ===============================
function showProfile($user)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // safer image handling
    $img = "uploads/" . $user . ".jpg";

    if (file_exists($img)) {
        $ts = $_SESSION['profile_img_ts'] ?? filemtime($img);
        echo "<img 
                id='profile-preview'
                src='$img?ts=$ts'
                class='img-thumbnail mb-3'
                width='100'>";
    } else {
        echo "<img 
                id='profile-preview'
                src='default.png'
                class='img-thumbnail mb-3'
                width='100'>";
    }

    $result = querySql(
        "SELECT text FROM profiles WHERE user = ?",
        [$user]
    );

    if ($result->rowCount()) {
        $row = $result->fetch();
        echo "<p>" . nl2br(htmlspecialchars($row['text'])) . "</p>";
    }
}
?>