
<?php

require_once "config/db.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "UPDATE products SET status = -1 WHERE id = '$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {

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
