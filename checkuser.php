<?php
require_once 'function.php';

if (isset($_POST['user'])) {

    // Clean input safely
    $user = trim($_POST['user']);

    // ✅ FIXED: correct function name + correct table
    $stmt = querySql(
        "SELECT id FROM users WHERE username = ?",
        [$user]
    );

    if ($stmt->rowCount() > 0) {
        echo "<span style='color:red;'>✖ Username '$user' is taken</span>";
    } else {
        echo "<span style='color:green;'>✔ Username '$user' is available</span>";
    }
}
?>