<?php

require_once "../config/db.php";

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

if ($id < 1) {
    echo json_encode(array("status" => "error", "message" => "Product id is required."));
    exit();
}

if ($method == "GET") {

    $sql = "SELECT * FROM products WHERE id = ? AND status != -1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode(array("status" => "success", "data" => $row));
    } else {
        echo json_encode(array("status" => "error", "message" => "Product not found."));
    }
    exit();

} else if ($method == "PUT") {

    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if ($data == null) {
        echo json_encode(array("status" => "error", "message" => "Invalid JSON"));
        exit();
    }

    $sql = "SELECT * FROM products WHERE id = ? AND status != -1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        echo json_encode(array("status" => "error", "message" => "Product not found."));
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

    $sql = "SELECT id FROM products WHERE product_code = ? AND id != ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $product_code, $id);
    mysqli_stmt_execute($stmt);
    $check = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($check) > 0) {
        echo json_encode(array("status" => "error", "message" => "Product code already exists."));
        exit();
    }

    $sql = "UPDATE products SET
            product_code = ?,
            product_name = ?,
            category = ?,
            price = ?,
            quantity = ?,
            status = ?,
            updated_at = NOW()
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssdisi", $product_code, $product_name, $category, $price, $quantity, $status, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(array("status" => "success", "message" => "Product updated."));
    } else {
        echo json_encode(array("status" => "error", "message" => "Product not updated."));
    }
    exit();

} else if ($method == "DELETE") {

    $sql = "SELECT id FROM products WHERE id = ? AND status != -1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        echo json_encode(array("status" => "error", "message" => "Product not found."));
        exit();
    }

    $sql = "UPDATE products SET status = -1, updated_at = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(array("status" => "success", "message" => "Product deleted."));
    } else {
        echo json_encode(array("status" => "error", "message" => "Product not deleted."));
    }
    exit();

} else {
    echo json_encode(array("status" => "error", "message" => "Method not allowed."));
}

?>
