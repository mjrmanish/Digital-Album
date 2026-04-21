<?php
include "conn.php";
$file1 = $_FILES['file1'];
// print_r($file1);
$filename = $file1['name'];
$tmp_filename = $file1['tmp_name'];
$dist = "uploadfile/".$filename;

move_uploaded_file($tmp_filename, $dist);

$sql = "insert into image(image) values('$dist')";

$check = mysqli_query($conn, $sql);

if(!$check){
    die("Failed to file Upload");
}
else{
    ?>
    <script>
        alert("File upload successfully");
        window.location="index.php";
    </script>
    <?php
}

?>