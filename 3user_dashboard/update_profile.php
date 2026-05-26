<?php
include_once "../navbar.php";
include_once "../dbConnect.php";

$userId = $_SESSION['id'];
$res = $con->query("SELECT * FROM users WHERE id=$userId");
$user = $res->fetch_assoc();
?>

<div class="container mt-5 pt-4">
    <h2 class="text-primary fw-bold mb-4">Update Profile</h2>

    <form action="update_profile_process.php" method="POST" class="row g-3">

        <div class="col-md-6">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?= $user['name'] ?>" required>
        </div>

        <div class="col-md-6">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control"
                   value="<?= $user['mobile'] ?>" required>
        </div>

        <div class="col-md-6">
            <label>Country</label>
            <input type="text" name="country" class="form-control"
                   value="<?= $user['country'] ?>" required>
        </div>

        <button class="btn btn-primary mt-3 w-20 btn-md">Update</button>
    </form>
</div>
