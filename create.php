
<?php

require_once "config/db.php";

if (isset($_POST['submit'])) {

    $product_code = $_POST['product_code'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $sql = "SELECT * FROM products WHERE product_code = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $product_code);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $message = "Product code already exists.";

    } else {

        $sql = "INSERT INTO products
        (product_code, product_name, category, price, quantity, status, created_at, updated_at)
        VALUES
        ('$product_code', '$product_name', '$category', '$price', '$quantity', '$status', NOW(), NOW())";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Product not added.";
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

                        <?php if (isset($message)) { ?>
                            <div class="alert alert-danger">
                                <?php echo $message; ?>
                            </div>
                        <?php } ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Product Code</label>
                                <input type="text" name="product_code" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="product_name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" class="form-control" required>
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="text" name="price" class="form-control" min="0" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="text" name="quantity" class="form-control" min="0" required>
                                </div>

                            </div>

                            <div class="mb-4">
                                <label class="form-label">Status</label>

                                <select name="status" class="form-select">
                                    <option value="1">Active</option>
                                </select>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary">
                                Save
                            </button>

                            <a href="index.php" class="btn btn-secondary">
                                Back
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
