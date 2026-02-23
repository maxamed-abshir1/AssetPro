<?php
session_start();
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
    exit();
}

include("connection.php");

try {
    if (isset($_POST["delete"])) {

        $location_id = $_POST["location_id"];

        $delete = "DELETE FROM location WHERE LOCATION_ID = ?";
        $stmt = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt, $delete)) {
            mysqli_stmt_bind_param($stmt, "i", $location_id);
            mysqli_stmt_execute($stmt);
            // Haddii delete guuleysto
            $_SESSION["delete_location"] = true;
        }
    }
} catch (Exception $e) {
    $_SESSION["SQL_ERROR"] = true;
    header("location:location.php");
    exit();
}
