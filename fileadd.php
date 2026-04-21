<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>File Uploading Prectice in PHP & MYSQL</title>
</head>

<?php


if(isset($_REQUEST['process']) && $_REQUEST['process'] == 'update' ){
?>
<body>
    <center>
        <h1 class="mt-5 mb-3">Update File to Server</h1>
    </center>
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                    <form method="POST" action="fileupdate.php" enctype="multipart/form-data">
                        <label for="f1">Select File 1</label>
                        <input type="file" name="file1" id="f1" class="form-control ">
                        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']?>" >
                        <input type="submit" value= "update" class="btn btn-success form-control mt-2">
                    </form>
            </div>
        </div>
    </div>

</body>
<?php
}
else{
 ?>
 <body>
    <center>
        <h1 class="mt-5 mb-3">Upload File to Server</h1>
    </center>
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                    <form method="POST" action="fileupload.php" enctype="multipart/form-data">
                        <label for="f1">Select File 1</label>
                        <input type="file" name="file1" id="f1" class="form-control ">
                        <input type="submit" value="Add" class="btn btn-success form-control mt-2">
                    </form>
            </div>
        </div>
    </div>

</body>
 <?php
}
?>

</html>