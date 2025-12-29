<?php
include("connection.php");
session_start();
if(empty($_SESSION["USER_ID"])){  // cheking in user ka u loging so sameyey intusan page kan iman
    session_destroy();
    header("location:loging.php");
}

if(isset($_POST["delete"])){
    $asset_id = $_POST["asset_id"];
    $delete = "DELETE from asset where ID = ?";
    $stmt = mysqli_stmt_init($conn);
    if(mysqli_stmt_prepare($stmt,$delete)){
        mysqli_stmt_bind_param($stmt , "i" , $asset_id);
        mysqli_stmt_execute($stmt);
        $_SESSION["delete_asset"] = true ;
        header("location:asset.php");
        
    }
}

?>