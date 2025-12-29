<?php
include("connection.php");
session_start();

if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
    exit();
}

if (isset($_POST["delete"])) {

    $category_id = $_POST["category_id"];

    $delete = "DELETE FROM category WHERE CATEGORY_ID = ?";
    $stmt = mysqli_stmt_init($conn);

    if (mysqli_stmt_prepare($stmt, $delete)) {
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        mysqli_stmt_execute($stmt);

        // Haddii delete guuleysto
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION["delete_category"] = true;
        } 
        // Haddii category leeyahay assets (foreign key)
        else if (mysqli_errno($conn) == 1451) {
            $_SESSION["SQL_ERROR"] = true;
        }

        header("location:categories.php");
        exit();
    }
}
?>
