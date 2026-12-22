<?php

session_start();

session_unset();
session_destroy();

// Delete the remember me cookie if it exists
if(isset($_COOKIE['user_id'])) {
    setcookie('user_id', '', time() - 3600, "/");
}

header("Location: login.php");
exit;
?>