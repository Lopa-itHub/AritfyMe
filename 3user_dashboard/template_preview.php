<?php
include_once "../navbar.php";
include_once "../dbConnect.php";

if (!isset($_GET['id'])) {
    echo "Invalid template";
    exit;
}

$templateId = intval($_GET['id']);

// Fetch template data
$sql = "SELECT * FROM templates WHERE id = $templateId";
$res = $con->query($sql);
$template = $res->fetch_assoc();

$previewPath = "../templates/" . $template['preview_image'];
if (!file_exists($previewPath)) {
    $previewPath = "../assets/no-preview.png";
}

// Fetch Designer Details
$designerId = $template['designer_id'];
$designerSql = "SELECT name, email FROM users WHERE id = $designerId";
$designerRes = $con->query($designerSql);
$designer = $designerRes->fetch_assoc();
?>

<style>
    /* PAGE BACKGROUND */
body {
    background: #f5f9ff !important;
}

/* PAGE CONTAINER */
.template-preview-page {
    max-width: 950px;
    margin: auto;
}

/* HEADING */
.preview-title {
    font-size: 32px;
    letter-spacing: 1px;
}

/* PREVIEW BOX */
.preview-wrapper {
    width: 100%;
    max-width: 750px;
    margin: auto;
    padding: 20px;
    background: white;
    border-radius: 16px;
    border: 1px solid #e0e7ff;
}

.preview-img {
    width: 100%;
    height: auto;
    border-radius: 12px;
    object-fit: contain;
}

/* DESIGNER BOX */
.designer-box {
    background: white;
    padding: 20px 25px;
    border-radius: 14px;
    border: 1px solid #e2e8f8;
    max-width: 500px;
    margin: auto;
}

.designer-heading {
    font-size: 22px;
    font-weight: 600;
    color: #226dbf;
    margin-bottom: 10px;
}

.designer-line {
    font-size: 17px;
    color: #444;
    margin-bottom: 6px;
}

/* EDIT BUTTON */
.edit-btn {
    background: linear-gradient(135deg, #008cff, #39c3ff);
    color: #fff !important;
    border-radius: 10px;
    padding: 10px 18px;
    transition: 0.2s ease;
}

.edit-btn:hover {
    opacity: 0.9;
    color: #fff !important;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .preview-wrapper {
        padding: 15px;
    }
    .preview-title {
        font-size: 26px;
    }
}

</style>

<div class="container template-preview-page mt-5 pt-4">

    <h2 class="fw-bold text-primary mb-4 text-center preview-title">
        <?= $template['template_name']; ?>
    </h2>

    <!-- TEMPLATE PREVIEW BOX -->
    <div class="preview-wrapper shadow-lg">
        <img src="<?= $previewPath ?>" class="preview-img">
    </div>

    <!-- DESIGNER INFO BOX -->
    <div class="designer-box shadow-sm mt-4">
        <h4 class="designer-heading">Designed By</h4>

        <p class="designer-line"><b>Name:</b> <?= $designer['name'] ?></p>
        <p class="designer-line"><b>Email:</b> <?= $designer['email'] ?></p>
    </div>

    <div class="mt-4 text-center">
        <a href="editor.php?id=<?= $templateId ?>" class="btn edit-btn px-4 fw-bold">
            Edit Template
        </a>
    </div>

</div>
