<?php
include 'connection.php';
include 'navbar.php';

if (isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // image upload
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    $upload_path = "uploads/" . $image_name;
    move_uploaded_file($tmp_name, $upload_path);

    $sql = "INSERT INTO product_management (name, description, price, image, created_at)
            VALUES ('$name', '$description', '$price', '$image_name', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Product Added Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#E9ECEF;">

<div class="container my-5">
  <h3 class="mb-4 fw-bold" align="center">Add Product</h3>

  <form method="post" enctype="multipart/form-data">

    <div class="mb-3" >
      <label class="form-label">Product Image</label>
      <input type="file" name="image" class="form-control required ">
    </div>

    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Price</label>
      <input type="number" name="price" class="form-control" required>
    </div>

    <button type="submit" name="add_product" class="btn btn-success">
      Add Product
    </button>

    <a href="view.php" class="btn " style="background-color:#86A8E7">View</a>
    <a href="edit.php" class="btn btn-info">Edit</a>
    <a href="delete.php" class="btn btn-danger">Delete</a>

  </form>
</div>

</body>
</html>
