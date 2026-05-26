<?php
session_start();
include_once "../dbConnect.php";

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $user_id = $_SESSION['id'];

    $name = $_POST['name'];
    $email = $_POST['email'];
    $review = $_POST['review'];

    // Insert into database
    $sql = "INSERT INTO reviews (user_id,name, email, review_text, created_at)
            VALUES (?, ?, ?, ?, NOW())";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("isss",$user_id, $name, $email, $review);

    if ($stmt->execute()) {
        // Redirect with success message
        header("Location: user_dashboard.php?review=success");
        exit;
    } else {
        echo "Failed to submit review: " . $con->error;
    }
} else {
    echo "Invalid request!";
}
?>