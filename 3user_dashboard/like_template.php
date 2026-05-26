<?php
session_start();
require "../dbConnect.php";

if (!isset($_SESSION['id'])) {
    echo "Login required";
    exit;
}

$user_id = $_SESSION['id'];
$template_id = $_POST['template_id'];

// Prevent duplicate likes
$check = $con->query("SELECT * FROM template_likes WHERE user_id=$user_id AND template_id=$template_id");

if ($check->num_rows > 0) {
    echo "Already liked!";
} else {
    $con->query("INSERT INTO template_likes (user_id, template_id) VALUES ($user_id, $template_id)");
    echo "Liked!";
}
?>
