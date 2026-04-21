<?php
include "conn.php";

$id = $_REQUEST['id'];

$sql1 = "select image from image where id = '$id' ";

$imgdetail = mysqli_query($conn, $sql1);

if($imgdetail){
    $image = mysqli_fetch_assoc($imgdetail);
    $image_name = $image['image'];
    if(file_exists($image_name)){
        unlink($image_name);
    }
}
$sql = "delete from image where id = $id ";

$check = mysqli_query($conn, $sql);

if(!$check){
    die("Failed to delete image");
}
else{
    ?>
    <script>
        alert("Image delete successfully");
        window.location="index.php";
    </script>
    <?php
}

?>