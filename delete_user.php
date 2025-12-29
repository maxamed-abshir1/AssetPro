<?php
include("connection.php");
session_start();
if(empty($_SESSION["USER_ID"])){  // cheking in user ka u loging so sameyey intusan page kan iman
    session_destroy();
    header("location:loging.php");
}
if(isset($_POST["delete"])){
    $user_id = $_POST["user_id"];
    $delete = "DELETE from users where S_ID = ?";
    $stmt = mysqli_stmt_init($conn);
    if(mysqli_stmt_prepare($stmt,$delete)){
        mysqli_stmt_bind_param($stmt , "i" , $user_id);
        mysqli_stmt_execute($stmt);
        $_SESSION["delete_user"] = true ;
        header("location:users/view_all_users.php");
    }
}

?>