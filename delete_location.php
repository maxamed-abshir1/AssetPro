<?php
session_start();
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
    exit();
}

include("connection.php");

if (isset($_POST["delete"])) {

    $location_id = $_POST["location_id"];

    $delete = "DELETE FROM location WHERE LOCATION_ID = ?";
    $stmt = mysqli_stmt_init($conn);

    if (mysqli_stmt_prepare($stmt, $delete)) {
        mysqli_stmt_bind_param($stmt, "i", $location_id);
        mysqli_stmt_execute($stmt);

        // Haddii delete guuleysto
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION["delete_location"] = true;
        }
        // Haddii location uu leeyahay records ku xiran (FK error)
        else if (mysqli_errno($conn) == 1451) {
            $_SESSION["SQL_ERROR"] = true;
        }

        header("location:location.php");
        exit();
    }
}
?>
