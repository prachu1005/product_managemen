<?php
include 'connection.php';
include 'navbar.php';

$sql = "SELECT * FROM product_management"; // your table name
$result = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#adc5cf">

<div class="container my-5" >
  <div class="row">

    <?php 
    while ($row = mysqli_fetch_assoc($result)) {
        echo '
        <div class="col-md-3 mb-4">
          <div class="card h-100" style="background-color:#B9D9EB;">

            <img src="uploads/'.$row['image'].'" class="card-img-top" alt="Product Image">

            <div class="card-body">
              <h5 class="card-title">'.$row['name'].'</h5>
              <p class="card-text">'.$row['description'].'</p>
              <h6 class="text-success">₹ '.$row['price'].'</h6>

              <a href="view.php?viewid='.$row['id'].'" class="btn  btn-sm" >View</a>
              <a href="edit.php?updateid='.$row['id'].'" class="btn btn-warning btn-sm">Edit</a>


              <a href="delete.php?deleteid='.$row['id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')">Delete</a>
            </div>

          </div>
        </div>
        ';
    }
    ?>

  </div>
</div>

</body>
</html>
