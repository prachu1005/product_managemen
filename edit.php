<?php
include 'connection.php';
include 'navbar.php';

/* ✅ Get ID (simple way) */
$id = (int) ($_GET['updateid'] ?? 0);

/* ✅ Fetch product */
$sql = "SELECT * FROM product_management WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

/* ✅ Assign values (safe fallback) */
$name        = $row['name']        ?? '';
$description = $row['description'] ?? '';
$price       = $row['price']       ?? '';
$image       = $row['image']       ?? '';

/* ✅ Update product */
if (isset($_POST['update'])) {

    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];

    /* Image upload */
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $sql = "UPDATE product_management 
            SET name='$name', description='$description', price='$price', image='$image'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: view.php");
        exit;
    }
}
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<form method="post" enctype="multipart/form-data">
<div class="container my-5">

  <img src="uploads/<?php echo $image; ?>" width="120"><br><br>

  <input type="file" name="image" class="form-control mb-3">

  <input type="text" name="name" class="form-control mb-3"
         value="<?php echo $name; ?>">

  <textarea name="description" class="form-control mb-3"><?php echo $description; ?></textarea>

  <input type="number" name="price" class="form-control mb-3"
         value="<?php echo $price; ?>">

  <button name="update" class="btn btn-success">Update</button>
</div>
</form>

</body>
</html>
