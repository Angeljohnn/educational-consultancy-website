<?php
session_start();
if(session_destroy()) {
    if (isset($_COOKIE['admin'])) {
        setcookie("admin", "",time() + (7 * 24 * 60 * 60), "/"); // Clear the cookie
    }
    header("Location:adminlogin.php");
}
?>