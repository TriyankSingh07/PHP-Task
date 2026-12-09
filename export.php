
<?php

require_once "config/db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=products.csv");

$output = fopen("php://output", "w");

fputcsv($output, array(
    "id",
    "product_code",
    "product_name",
    "category",
    "price",
    "quantity",
    "status",
    "created_at",
    "updated_at"
));

if ($search != "") {

    $search = "%" . $search . "%";

    $sql = "SELECT * FROM products
            WHERE status != -1
            AND (product_code LIKE ? OR product_name LIKE ? OR category LIKE ?)
            ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $search, $search, $search);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "SELECT * FROM products
            WHERE status != -1
            ORDER BY id DESC";

    $result = mysqli_query($conn, $sql);
}

while ($row = mysqli_fetch_assoc($result)) {

    fputcsv($output, array(
        $row['id'],
        $row['product_code'],
        $row['product_name'],
        $row['category'],
        $row['price'],
        $row['quantity'],
        $row['status'],
        $row['created_at'],
        $row['updated_at']
    ));

}

fclose($output);
exit();

?>
