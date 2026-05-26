<?php
session_start();               // REQUIRED!
include "../dbConnect.php";    // DB connection

// Check login
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

// Check form submission
if (!isset($_POST['password']) || empty($_POST['password'])) {
    echo "Password cannot be empty.";
    exit;
}

$userId = $_SESSION['id'];
$password = $_POST['password'];   // NOT HASHED (as you requested)

// Update password
$sql = "UPDATE users SET password='$password' WHERE id=$userId";

if ($con->query($sql)) {
    header("Location: profile.php?pwd_updated=true");
    exit;
} else {
    echo "Failed: " . $con->error;
}
