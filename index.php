
<?php

require_once "config/db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$like = "%" . $search . "%";

$limit = 5;

$page = 1;

if (isset($_GET['page'])) {
    $page = (int)$_GET['page'];
}

if ($page < 1) {
    $page = 1;
}

$sql = "SELECT COUNT(*) AS total FROM products
        WHERE status != -1
        AND (product_code LIKE ? OR product_name LIKE ? OR category LIKE ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

$total = $row['total'];

$total_pages = ceil($total / $limit);

if ($total_pages < 1) {
    $total_pages = 1;
}

if ($page > $total_pages) {
    $page = $total_pages;
}

$offset = ($page - 1) * $limit;


$sql = "SELECT * FROM products
        WHERE status != -1
        AND (product_code LIKE ? OR product_name LIKE ? OR category LIKE ?)
        ORDER BY id DESC
        LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sssii", $like, $like, $like, $limit, $offset);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Store products in array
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

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold mb-0">Product Management</h2>

        <div>
            <a href="create.php" class="btn btn-primary">+ Add Product</a>
            <a href="import.php" class="btn btn-outline-success">Import</a>
            <a href="export.php?search=<?php echo urlencode($search); ?>" class="btn btn-outline-secondary">Export</a>
            <a href="api_docs.php" class="btn btn-outline-dark">API Docs</a>
        </div>

    </div>

    <!-- Search -->
    <div class="card border-0 shadow-sm mb-3">

        <div class="card-body">

            <form method="GET" class="d-flex gap-2">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by code, name or category"
                       value="<?php echo htmlspecialchars($search); ?>">

                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Reset
                </a>

            </form>

        </div>

    </div>

    <!-- Product Table -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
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

                        <?php if (count($products) > 0) { ?>

                            <?php foreach ($products as $row) { ?>

                                <tr>

                                    <td class="px-3 fw-semibold">
                                        <?php echo $row['id']; ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?php echo htmlspecialchars($row['product_code']); ?>
                                        </span>
                                    </td>

                                    <td class="fw-semibold">
                                        <?php echo htmlspecialchars($row['product_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['category']); ?>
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

    <?php if ($total_pages > 1) { ?>

        <nav class="mt-3">

            <ul class="pagination">

                <?php if ($page > 1) { ?>

                    <li class="page-item">
                        <a class="page-link"
                           href="index.php?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                            Previous
                        </a>
                    </li>

                <?php } ?>

                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>

                    <li class="page-item <?php if ($page == $i) echo 'active'; ?>">

                        <a class="page-link"
                           href="index.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                            <?php echo $i; ?>
                        </a>

                    </li>

                <?php } ?>

                <?php if ($page < $total_pages) { ?>

                    <li class="page-item">
                        <a class="page-link"
                           href="index.php?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                            Next
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </nav>

    <?php } ?>

</div>

</body>
</html>
