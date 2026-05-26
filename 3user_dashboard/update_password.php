<?php
include_once "../navbar.php";
?>

<div class="container mt-5 pt-4">
    <h2 class="text-primary fw-bold mb-4">Update Password</h2>

    <form method="POST" action="update_password_process.php" class="w-50">

        <label>New Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-primary">Update Password</button>

    </form>
</div>
