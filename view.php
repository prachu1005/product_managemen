<?php
include 'navbar.php'; 
include 'connection.php';
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body  style="background-color:#E6E6FA;">

<div class="container my-5">

<?php
if(isset($_GET['viewid'])){
    // SINGLE PRODUCT VIEW
    $id = mysqli_real_escape_string($conn, $_GET['viewid']);
    $sql = "SELECT * FROM product_management WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        ?>
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card shadow-lg mb-4">
              <img src="uploads/<?php echo !empty($row['image']) ? $row['image'] : 'no-image.png'; ?>" 
                   class="card-img-top" style="height:300px; object-fit:cover;">
              <div class="card-body">
                <h3 class="card-title"><?php echo $row['name']; ?></h3>
                <p class="card-text text-muted"><?php echo $row['description']; ?></p>
                <h4 class="text-success">₹ <?php echo $row['price']; ?></h4>
                <div class="mt-4">
                  <a href="view.php" class="btn btn-secondary">Back to All Products</a>
                  <a href="edit.php?updateid=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
    } else {
        echo "<p class='text-danger'>Product not found.</p>";
    }
} else {
    // ALL PRODUCTS VIEW
    $sql = "SELECT * FROM product_management ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) > 0){
        echo '<div class="row row-cols-1 row-cols-md-3 g-4">';
        while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="col">
              <div class="card h-100 shadow-sm">
                <img src="uploads/<?php echo !empty($row['image']) ? $row['image'] : 'no-image.png'; ?>" 
                     class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body">
                  <h5 class="card-title"><?php echo $row['name']; ?></h5>
                  <?php if(!empty($row['description'])) { ?>
                  <p class="card-text text-muted"><?php echo $row['description']; ?></p>
                  <?php } ?>
                  <p class="text-success">₹ <?php echo $row['price']; ?></p>
                  <a href="view.php?viewid=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">View</a>
                  <a href="edit.php?updateid=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="delete.php?deleteid=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                </div>
              </div>
            </div>
            <?php
        }
        echo '</div>'; // close row
    } else {
        echo "<p>No products found.</p>";
    }
}
?>

</div>
</body>
</html>
