
<?php

require_once "config/db.php";

// $sql = "SELECT * FROM products ORDER BY id DESC";
$sql = "SELECT * FROM products WHERE status != -1 ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$products = array();

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Product Management</h2>

            <a href="create.php" class="btn btn-primary">
                + Add Product
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Product Listing</h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-dark">
                            <tr>
                                <th class="py-3 px-3">#</th>
                                <th class="py-3">Product Code</th>
                                <th class="py-3">Product Name</th>
                                <th class="py-3">Category</th>
                                <th class="py-3">Price</th>
                                <th class="py-3">Quantity</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($result) > 0) { ?>

                                <?php foreach ($products as $row) { ?>

                                    <tr>
                                        <td class="px-3 fw-semibold">
                                            <?php echo $row['id']; ?>
                                        </td>

                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?php echo $row['product_code']; ?>
                                            </span>
                                        </td>

                                        <td class="fw-semibold">
                                            <?php echo $row['product_name']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['category']; ?>
                                        </td>

                                        <td class="fw-semibold">
                                            ₹<?php echo $row['price']; ?>
                                        </td>

                                        <td>
                                            <?php echo $row['quantity']; ?>
                                        </td>

                                        <td>
                                            <?php if ($row['status'] == 1) { ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php } else { ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php } ?>
                                        </td>

                                        <td class="text-center">
                                            <a href="update.php?id=<?php echo $row['id']; ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>

                                            <a href="delete.php?id=<?php echo $row['id']; ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this product?');">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        No Products Found
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>

</body>
</html>
