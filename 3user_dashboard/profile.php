<?php
include_once "../navbar.php";
include_once "../dbConnect.php";

if (!isset($_SESSION['id'])) {
    header("location: ../login.php");
    exit;
}

$userId = $_SESSION['id'];

// FETCH USER DATA
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<style>
    .profile-page {
    max-width: 1100px;
}

/* USER DETAILS BOX */
.user-details-box {
    background: white;
    padding: 30px;
    border-radius: 14px;
    border: 1px solid #e1e9f5;
}

/* LIKED TEMPLATES */
.liked-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    transition: 0.3s;
}

.liked-img {
    width: 100%;
    height: 230px;
    object-fit: cover;
}

.liked-info {
    padding: 12px;
    text-align: center;
}

.liked-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}
form input {
    border-radius: 10px;
    padding: 10px;
}
</style>

<!-- <link rel="stylesheet" href="../styles/profile.css"> -->

<div class="container mt-5 pt-4 profile-page">

    <!-- USER DETAILS CARD -->
    <div class="user-details-box shadow-sm">
        <h2 class="fw-bold mb-3 text-primary"><?php echo $user['name']; ?></h2>

        <p><strong>Email:</strong> <?php echo $user['email'] ;?></p>
        <p><strong>Mobile:</strong> <?php echo $user['mobile']; ?></p>
        <p><strong>Country:</strong> <?php echo $user['country'] ;?></p>
        <p><strong>User Type:</strong> <?php echo ucfirst($user['user_type']);?></p>

        <div class="mt-4 d-flex gap-3">
            <a href="update_profile.php" class="btn btn-primary">Update Profile</a>
            <a href="update_password.php" class="btn btn-outline-primary">Update Password</a>
        </div>
    </div>

    <hr class="my-5">

    <!-- LIKED TEMPLATES SECTION -->
    <h3 class="fw-bold text-primary mb-4">Liked Templates ❤</h3>

    <div class="row g-4">

    <?php
    $sql = "SELECT t.*, tl.id AS liked_id
            FROM template_likes tl
            JOIN templates t ON t.id = tl.template_id
            WHERE tl.user_id = $userId";
    $result = $con->query($sql);

    if ($result->num_rows == 0) {
        echo "<p>You haven't liked any templates yet.</p>";
    }

    while ($row = $result->fetch_assoc()) {
        $preview = "../templates/" . $row['preview_image'];
        if (!file_exists($preview)) $preview = "../assets/no-preview.png";

        echo "
        <div class='col-lg-3 col-md-4 col-sm-6'>
            <div class='liked-card shadow-sm'>
                <img src='$preview' class='liked-img'>

                <div class='liked-info'>
                    <h5>{$row['template_name']}</h5>

                    <div class='d-flex gap-2 mt-2'>
                        <a href='template_preview.php?id={$row['id']}' class='btn btn-sm btn-primary w-50'>Show</a>

                        <button class='btn btn-sm btn-danger w-50'
                            onclick='unlikeTemplate({$row['liked_id']}, this)'>
                            Unlike
                        </button>
                    </div>
                </div>
            </div>
        </div>";
    }
    ?>
    </div>
</div>

<script>
function unlikeTemplate(likeId, btnRef) {
    fetch("unlike_template.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "like_id=" + likeId
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        btnRef.closest(".col-lg-3").remove(); // REMOVE CARD FROM UI
    });
}
</script>

<?php include_once "../footer.php"; ?>