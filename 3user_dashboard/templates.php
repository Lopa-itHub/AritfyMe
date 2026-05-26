<?php 
include_once "../navbar.php"; 
include_once "../dbConnect.php";

if (!isset($_SESSION['id']) || !isset($_SESSION['user_type'])) {
    header("location: ../login.php");
    exit;
}

if ($_SESSION['user_type'] !== "user") {
    header("location: ../login.php");
    exit;
}
?>

<style>
body {
    background: #f5f9ff !important;
}

.page-title {
    font-size: 32px;
    font-weight: 700;
    color: #005fcc;
}

.sub-text {
    font-size: 15px;
    color: #666;
}

.template-card {
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e0edff;
    transition: 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}

.template-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.12);
}

.template-img-box {
    width: 100%;
    height: 280px;            
    background: #f0f6ff;
    display: flex;
    justify-content: center;
    align-items: center;
}

.template-img {
    width: 100%;
    height: 100%;
    object-fit: contain;     
    padding: 10px;
}

.template-info {
    padding: 15px;
    text-align: center;
}

.template-title {
    font-size: 18px;
    font-weight: 600;
    color: #004b97;
    margin-bottom: 14px;
}

.edit-btn {
    background: linear-gradient(135deg, #007bff, #39b6ff);
    color: white;
    border-radius: 8px;
    padding: 10px;
    width: 100%;
    margin-bottom: 8px;
}

.like-btn {
    background: #e5f7ff;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 16px;
    width: 100%;
}

@media(max-width: 768px) {
    .template-page {
        padding: 10px;
        margin-left: 0;
    }
    .template-img-box {
        height: 220px;
    }
}

</style>

<div class="template-page">

    <h2 class="page-title mb-1">Explore Templates</h2>
    <p class="sub-text mb-4">Browse through our designs and start editing instantly.</p>

    <div class="row g-4">

        <?php
        $sql = "SELECT * FROM templates WHERE status='approved'";
        $result = $con->query($sql);

        if ($result->num_rows === 0) {
            echo "<p>No templates available yet.</p>";
        }

        while ($row = $result->fetch_assoc()) {

            $previewPath = "../templates/" . $row['preview_image'];

            if (!file_exists($previewPath) || empty($row['preview_image'])) {
                $previewPath = "../assets/no-preview.png";
            }
        ?>

        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
    <div class="template-card">

        <div class="template-img-box">
            <img src="<?= $previewPath ?>" class="template-img" alt="<?= $name ?>">
        </div>

        <div class="template-info">
            <h5 class="template-title"><?= $name ?></h5>

            <a href="template_preview.php?id=<?= $id ?>" 
               class="btn edit-btn">Show Template</a>

            <button class="btn like-btn" onclick="likeTemplate(<?= $id ?>)">
                ❤ Like
            </button>
        </div>

    </div>
</div>


        <?php } ?>

    </div>
</div>

<script>
function likeTemplate(id) {
    fetch("like_template.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "template_id=" + id
    })
    .then(res => res.text())
    .then(msg => alert(msg));
}
</script>

<?php include_once "../footer.php"; ?>
