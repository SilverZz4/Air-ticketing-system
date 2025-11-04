<?php

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}


function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit();
    }
}


function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        header("Location: user/index.php");
        exit();
    }
}


function logoutUser() {
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>
