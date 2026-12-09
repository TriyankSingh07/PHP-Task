<?php

require_once "config/db.php";

$message = "";

$product_code = "";
$product_name = "";
$category = "";
$price = "";
$quantity = "";
$status = "1";

if (isset($_POST['submit'])) {

    $product_code = trim($_POST['product_code']);
    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);
    $status = $_POST['status'];

    if ($product_code == "" || $product_name == "" || $category == "" || $price == "" || $quantity == "") {
        $message = "Please fill all fields.";
    } else if (!is_numeric($price) || $price < 0) {
        $message = "Please enter valid price.";
    } else if (!is_numeric($quantity) || $quantity < 0) {
        $message = "Please enter valid quantity.";
    } else if ($status != "0" && $status != "1") {
        $message = "Please select valid status.";
    } else {

        $sql = "SELECT id FROM products WHERE product_code = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $product_code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $message = "Product code already exists.";
        } else {

            $sql = "INSERT INTO products (product_code, product_name, category, price, quantity, status, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssdis", $product_code, $product_name, $category, $price, $quantity, $status);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php");
                exit();
            } else {
                $message = "Product not added.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="fw-bold mb-0">Add New Product</h4>
                </div>
                <div class="card-body p-4">

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Product Code</label>
                            <input type="text" name="product_code" class="form-control" value="<?php echo htmlspecialchars($product_code); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($product_name); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($category); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($price); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="text" name="quantity" class="form-control" value="<?php echo htmlspecialchars($quantity); ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" <?php if ($status == "1") { echo "selected"; } ?>>Active</option>
                                <option value="0" <?php if ($status == "0") { echo "selected"; } ?>>Inactive</option>
                            </select>
                        </div>

                        <button type="submit" name="submit" class="btn btn-primary">Save</button>
                        <a href="index.php" class="btn btn-secondary">Back</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
