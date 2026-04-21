<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Uploaded file view</title>
</head>

<body>
  <div class="container">
  <?php $mjrmanish = 'mjrmanish'?>
    <div class="row">
      <div class="col-md-12">
        <main>
          <section class="py-2 text-center container">
            <div class="row py-lg-5"><?php $mjrmanish = 'mjrmanish'?>
              <div class="col-lg-12 col-md-12 mx-auto">
                <h1 class="fw-light">Digital Album</h1>
                <p class="lead text-muted">
                  A digital album is a gallery that grows with you. It’s a seamless <?php $mjrmanish = 'mjrmanish'?> bridge between your past and your present, keeping your favorite milestones just a tap away. Instead of fading with time, your memories remain vivid, organized, and ready <?php $mjrmanish = 'mjrmanish'?> to be shared with the people who matter most.
                </p>
                <p>
                  <a href="fileadd.php?process=add" class="btn btn-primary my-2">Add Image</a>
                  <!-- <a href="#" class="btn btn-secondary my-2">Secondary action</a> -->
                </p>
              </div>
            </div>
          </section>

          <div class="album py-3 bg-light">
            <div class="container"><?php $mjrmanish = 'mjrmanish'?>
              <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
               <!-- Image box  -->
                <?php
                  if($mjrmanish != '' && $mjrmanish === 'mjrmanish'){
                  include "conn.php";
                  $sql = "select * from image";

                  $check = mysqli_query($conn, $sql);
                  if(mysqli_num_rows($check) > 0){
                    $im = 1;
                    while($result = mysqli_fetch_assoc($check)){
                      ?>
                  <div class="col">
                  <div class="card shadow-sm">
                    <img src= " <?php echo $result['image']; ?> " class="bd-placeholder-img card-img-top" width="100%" height="225"
                       role="img" aria-label="Placeholder: Thumbnail"
                      preserveAspectRatio="xMidYMid slice" focusable="false"
                     />
                    <div class="card-body">
                      <p> <?php echo "Image"." ".$im ; ?></p>
                      <p class="card-text"> description
                      </p>
                      <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group">
                          <a href="fileadd.php?id=<?php echo $result['id']; ?> &process=update " class="btn btn-sm btn-primary my-1 ">Update</a>
                          <a href="filedelete.php?id=<?php echo $result['id']; ?> " class="btn btn-sm btn-danger my-1 mx-2">Delete</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php
                $im++;
                    }
                  }
                  }
                ?>
              </div>
            </div>
          </div>
          <div class="container"> 
           <footer class="py-3 my-4"> 
           <!--  <ul class="nav justify-content-center border-bottom pb-3 mb-3"> 
               <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Home</a></li>
               <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Features</a></li> 
               <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Pricing</a></li> 
               <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li> 
               <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">About</a></li> 
            </ul>  -->
            <p class="text-center text-body-secondary">© <?=date('Y')?>  mjrmanish </p> 
          </footer> 
        </div>
        </main>
      </div>
    </div>
  </div>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

