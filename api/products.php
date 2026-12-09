<?php

require_once "../config/db.php";

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {

    $search = "";
    if (isset($_GET['search'])) {
        $search = trim($_GET['search']);
    }

    $page = 1;
    if (isset($_GET['page'])) {
        $page = (int) $_GET['page'];
    }
    if ($page < 1) {
        $page = 1;
    }

    $limit = 5;
    if (isset($_GET['limit'])) {
        $limit = (int) $_GET['limit'];
    }
    if ($limit < 1) {
        $limit = 5;
    }

    $offset = ($page - 1) * $limit;

    if ($search != "") {
        $like = "%" . $search . "%";

        $count_sql = "SELECT COUNT(*) as total FROM products
                      WHERE status != -1
                      AND (product_code LIKE ? OR product_name LIKE ? OR category LIKE ?)";
        $count_stmt = mysqli_prepare($conn, $count_sql);
        mysqli_stmt_bind_param($count_stmt, "sss", $like, $like, $like);
        mysqli_stmt_execute($count_stmt);
        $count_result = mysqli_stmt_get_result($count_stmt);
        $count_row = mysqli_fetch_assoc($count_result);
        $total = $count_row['total'];

        $sql = "SELECT * FROM products
                WHERE status != -1
                AND (product_code LIKE ? OR product_name LIKE ? OR category LIKE ?)
                ORDER BY id DESC
                LIMIT ? OFFSET ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssii", $like, $like, $like, $limit, $offset);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        $count_sql = "SELECT COUNT(*) as total FROM products WHERE status != -1";
        $count_result = mysqli_query($conn, $count_sql);
        $count_row = mysqli_fetch_assoc($count_result);
        $total = $count_row['total'];

        $sql = "SELECT * FROM products WHERE status != -1 ORDER BY id DESC LIMIT ? OFFSET ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }

    $products = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }

    echo json_encode(array(
        "status" => "success",
        "page" => $page,
        "limit" => $limit,
        "total" => (int) $total,
        "data" => $products
    ));
    exit();

} else if ($method == "POST") {

    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if ($data == null) {
        echo json_encode(array("status" => "error", "message" => "Invalid JSON"));
        exit();
    }

    $product_code = "";
    $product_name = "";
    $category = "";
    $price = "";
    $quantity = "";
    $status = "1";

    if (isset($data['product_code'])) {
        $product_code = trim($data['product_code']);
    }
    if (isset($data['product_name'])) {
        $product_name = trim($data['product_name']);
    }
    if (isset($data['category'])) {
        $category = trim($data['category']);
    }
    if (isset($data['price'])) {
        $price = $data['price'];
    }
    if (isset($data['quantity'])) {
        $quantity = $data['quantity'];
    }
    if (isset($data['status'])) {
        $status = $data['status'];
    }

    if ($product_code == "" || $product_name == "" || $category == "" || $price === "" || $quantity === "") {
        echo json_encode(array("status" => "error", "message" => "Please fill all fields."));
        exit();
    }

    if (!is_numeric($price) || $price < 0) {
        echo json_encode(array("status" => "error", "message" => "Please enter valid price."));
        exit();
    }

    if (!is_numeric($quantity) || $quantity < 0) {
        echo json_encode(array("status" => "error", "message" => "Please enter valid quantity."));
        exit();
    }

    if ($status != "0" && $status != "1" && $status != 0 && $status != 1) {
        echo json_encode(array("status" => "error", "message" => "Please select valid status."));
        exit();
    }

    $sql = "SELECT id FROM products WHERE product_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $product_code);
    mysqli_stmt_execute($stmt);
    $check = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($check) > 0) {
        echo json_encode(array("status" => "error", "message" => "Product code already exists."));
        exit();
    }

    $sql = "INSERT INTO products (product_code, product_name, category, price, quantity, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssdis", $product_code, $product_name, $category, $price, $quantity, $status);

    if (mysqli_stmt_execute($stmt)) {
        $id = mysqli_insert_id($conn);
        echo json_encode(array(
            "status" => "success",
            "message" => "Product created.",
            "id" => $id
        ));
    } else {
        echo json_encode(array("status" => "error", "message" => "Product not added."));
    }
    exit();

} else {
    echo json_encode(array("status" => "error", "message" => "Method not allowed."));
}

?>
