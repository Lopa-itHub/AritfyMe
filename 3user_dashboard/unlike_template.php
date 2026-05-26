<?php
include "../dbConnect.php";

$likeId = $_POST['like_id'];

$sql = "DELETE FROM template_likes WHERE id=$likeId";

if ($con->query($sql))
    echo "Template removed from liked list.";
else
    echo "Failed to remove like.";
?>
