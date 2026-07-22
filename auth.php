<?php
session_start();
require_once 'config.php';

// If already logged in and accessing index.php (login page), redirect to dashboard
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && basename($_SERVER['PHP_SELF']) == 'index.php') {
    header("location: dashboard.php");
    exit;
}

// If NOT logged in and trying to access other pages, redirect to login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    if (basename($_SERVER['PHP_SELF']) != 'index.php') {
        header("location: index.php");
        exit;
    }
}
?>
