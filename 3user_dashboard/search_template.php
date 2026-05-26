<?php
include_once "../dbConnect.php";

$search = $_POST['search'] ?? '';

$sql = "SELECT * FROM templates WHERE template_name LIKE ? AND status='approved'";
$stmt = $con->prepare($sql);
$searchParam = "%$search%";
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    echo "<p class='text-muted text-center w-100'>No templates found.</p>";
    exit;
}

while ($row = $res->fetch_assoc()) {

    $preview = "../templates/" . $row['preview_image'];
    if (!file_exists($preview)) {
        $preview = "../assets/no-preview.png";
    }

    echo "
    <div class='template-card slider-card'>
        <img src='$preview' class='template-img'>
        <h6 class='text-center mt-2'>{$row['template_name']}</h6>
        <a href='template_preview.php?id={$row['id']}' class='btn btn-primary btn-sm w-100'>Show</a>
    </div>
    ";
}
?>
