<?php
include "conn.php";

$id = $_POST['id'];

$sql1 = "select image from image where id = $id ";

$old_file_check = mysqli_query($conn, $sql1);

if($old_file_check){
$imgname = mysqli_fetch_assoc($old_file_check);
$old_img_name = $imgname['image'];
if(file_exists($old_img_name)){
    unlink($old_img_name);
}
}

$newfile = $_FILES['file1'];
$filename = $newfile['name'];
$filetmp = $newfile['tmp_name'];
$dist = "uploadfile/".$filename;
move_uploaded_file($filetmp, $dist);
$sql = "update image set image = '$dist' where id = $id ";

$check = mysqli_query($conn, $sql);
if(!$check){
    die("Failed to update file");
}
else{
    ?>
    <script>
        alert("Image Update successfully");
        window.location="index.php";
    </script>
    <?php
}

?>