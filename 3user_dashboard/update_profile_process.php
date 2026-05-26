<?php
session_start();
include_once "../dbConnect.php";

if (!isset($_SESSION['id'])) {
    die("Unauthorized access");
}

$userId = $_SESSION['id'];

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$country = $_POST['country'];

$sql = "UPDATE users SET name='$name', mobile='$mobile', country='$country'
        WHERE id=$userId";

if ($con->query($sql)) {
    header("Location: profile.php?updated=true");
    exit;
} else {
    echo "Update failed: " . $con->error;
}
?>
