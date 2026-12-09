
<?php

require_once "config/db.php";

$message = "";
$total = 0;
$success = 0;
$failed = 0;
$errors = array();

if (isset($_POST['submit'])) {

    if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] != 0) {
        $message = "Please select a CSV file.";
    }
    else {

        $ext = strtolower(pathinfo($_FILES['csv_file']['name'], PATHINFO_EXTENSION));

        if ($ext != "csv") {
            $message = "Only CSV file is allowed.";
        }
        else {

            $handle = fopen($_FILES['csv_file']['tmp_name'], "r");

            if ($handle) {

                $row_no = 0;
                $imported_codes = array();

                while (($data = fgetcsv($handle)) !== false) {

                    $row_no++;

                    if ($row_no == 1) {
                        continue;
                    }

                    if (count($data) == 1 && trim($data[0]) == "") {
                        continue;
                    }

                    $total++;

                    if (count($data) < 6) {
                        $failed++;
                        $errors[] = "Row " . $row_no . ": Missing columns.";
                        continue;
                    }

                    $product_code = trim($data[0]);
                    $product_name = trim($data[1]);
                    $category = trim($data[2]);
                    $price = trim($data[3]);
                    $quantity = trim($data[4]);
                    $status = trim($data[5]);

                    $error = "";

                    if ($product_code == "" || $product_name == "" || $category == "" || $price == "" || $quantity == "") {
                        $error = "Mandatory fields are missing.";
                    }
                    else if (!is_numeric($price) || $price < 0 || $price != (int)$price) {
                        $error = "Invalid price.";
                    }
                    else if (!is_numeric($quantity) || $quantity < 0 || $quantity != (int)$quantity) {
                        $error = "Invalid quantity.";
                    }
                    else if ($status != "0" && $status != "1") {
                        $error = "Invalid status.";
                    }
                    else if (in_array($product_code, $imported_codes)) {
                        $error = "Duplicate product code in CSV.";
                    }
                    else {

                        $sql = "SELECT id FROM products WHERE product_code = ?";
                        $stmt = mysqli_prepare($conn, $sql);
                        mysqli_stmt_bind_param($stmt, "s", $product_code);
                        mysqli_stmt_execute($stmt);
                        $check = mysqli_stmt_get_result($stmt);

                        if (mysqli_num_rows($check) > 0) {
                            $error = "Product code already exists.";
                        }

                        mysqli_stmt_close($stmt);
                    }

                    if ($error != "") {
                        $failed++;
                        $errors[] = "Row " . $row_no . ": " . $error;
                    }
                    else {

                        $sql = "INSERT INTO products
                        (product_code, product_name, category, price, quantity, status, created_at, updated_at)
                        VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";

                        $stmt = mysqli_prepare($conn, $sql);

                        mysqli_stmt_bind_param($stmt, "sssiii",
                            $product_code,
                            $product_name,
                            $category,
                            $price,
                            $quantity,
                            $status
                        );

                        if (mysqli_stmt_execute($stmt)) {
                            $success++;
                            $imported_codes[] = $product_code;
                        }
                        else {
                            $failed++;
                            $errors[] = "Row " . $row_no . ": Product not inserted.";
                        }

                        mysqli_stmt_close($stmt);
                    }
                }

                fclose($handle);
            }
            else {
                $message = "Unable to read CSV file.";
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
    <title>Import Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">
                    <h4 class="fw-bold mb-0">Import Products</h4>
                </div>

                <div class="card-body p-4">

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php } ?>

                    <p>CSV Columns: product_code, product_name, category, price, quantity, status</p>
                    <p>Status: 1 = Active, 0 = Inactive. First row should be header.</p>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Select CSV File</label>
                            <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                        </div>

                        <button type="submit" name="submit" class="btn btn-success">Import Products</button>
                        <a href="index.php" class="btn btn-secondary">Back</a>

                    </form>

                    <?php if (isset($_POST['submit']) && $message == "") { ?>

                        <hr>

                        <h5 class="fw-bold">Import Report</h5>

                        <p>Total Records: <?php echo $total; ?></p>
                        <p class="text-success">Successful: <?php echo $success; ?></p>
                        <p class="text-danger">Failed: <?php echo $failed; ?></p>

                        <?php if (count($errors) > 0) { ?>

                            <h6 class="mt-3">Error Details:</h6>

                            <?php foreach ($errors as $error) { ?>
                                <div class="text-danger">
                                    <?php echo htmlspecialchars($error); ?>
                                </div>
                            <?php } ?>

                        <?php } ?>

                    <?php } ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
