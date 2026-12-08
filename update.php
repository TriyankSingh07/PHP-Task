
<?php

require_once "config/db.php";

$message = "";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

    } else {

        header("Location: index.php");
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}


// Update Product
if (isset($_POST['submit'])) {

    $product_code = trim($_POST['product_code']);
    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    if ($product_code == "" || $product_name == "" || $category == "" || $price == "" || $quantity == "") {

        $message = "Please fill all fields.";

    } else {

        $sql = "SELECT * FROM products
                WHERE product_code = '$product_code'
                AND id != '$id'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            $message = "Product code already exists.";

        } else {

            $sql = "UPDATE products SET
                    product_code = '$product_code',
                    product_name = '$product_name',
                    category = '$category',
                    price = '$price',
                    quantity = '$quantity',
                    status = '$status',
                    updated_at = NOW()
                    WHERE id = '$id'";

            $result = mysqli_query($conn, $sql);

            if ($result) {

                header("Location: index.php");
                exit();

            } else {

                $message = "Product not updated.";

            }
        }
    }

    // Show updated or submitted values in form
    $row['product_code'] = $product_code;
    $row['product_name'] = $product_name;
    $row['category'] = $category;
    $row['price'] = $price;
    $row['quantity'] = $quantity;
    $row['status'] = $status;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Edit Product</h4>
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
                                <input type="text" name="product_code" class="form-control"
                                       value="<?php echo htmlspecialchars($row['product_code']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="product_name" class="form-control"
                                       value="<?php echo htmlspecialchars($row['product_name']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" class="form-control"
                                       value="<?php echo htmlspecialchars($row['category']); ?>" required>
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="number" name="price" class="form-control"
                                           value="<?php echo $row['price']; ?>" min="0" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control"
                                           value="<?php echo $row['quantity']; ?>" min="0" required>
                                </div>

                            </div>

                            <div class="mb-4">
                                <label class="form-label">Status</label>

                                <select name="status" class="form-select">
                                    <option value="1" <?php if ($row['status'] == 1) echo "selected"; ?>>
                                        Active
                                    </option>

                                    <option value="0" <?php if ($row['status'] == 0) echo "selected"; ?>>
                                        Inactive
                                    </option>
                                </select>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary">
                                Update Product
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
