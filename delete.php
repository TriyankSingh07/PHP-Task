<?php

require_once "config/db.php";

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = "UPDATE products SET status = -1, updated_at = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Product not deleted.";
    }

} else {
    header("Location: index.php");
    exit();
}

?>
