<?php

session_start();
if (empty($_SESSION["USER_ID"])) {  // cheking in user ka u loging so sameyey intusan page kan iman
    session_destroy();
    header("location:../loging.php");
}

include("../connection.php");
if (isset($_POST["submit"])) {
    // storing variable with form uniuq names 
    $user_name = $_POST["user_name"];
    $email = $_POST["email"];
    $password_1 = $_POST["password_1"];
    $password_2 = $_POST["password_2"];
    $role = $_POST["role"] ?? '';
    $file_name = $_FILES["file"]["name"];
    // cheking if user miss the field 
    if (empty($user_name) && empty($email) && empty($password_1) && empty($password_2) && empty($file_name) && empty($role)) {
        $error = "Please fill in all required fields";
    }
    elseif (empty($user_name)){
        $error = "Missing User Name | Please enter a value.";
    }
    elseif (empty($email)){
         $error = "Missing User Email | Please enter a value.";
    }
    elseif (empty($password_1)){
         $error = "Missing User New Password | Please enter a value.";
    }
    elseif (empty($password_2)){
         $error = "Missing Confirm Password | Please enter a value.";
    }
    elseif (empty($file_name)){
         $error = "Missing User Image | Please enter a Photo.";
    }
    elseif (empty($role)){
         $error = "Missing User Role | Please enter a value.";
    }
    else {
        $select_email = "SELECT * FROM users WHERE S_EMAIL = '$email'"; // cheking  gmail si aan userka u qadan gmail user kale horey ulaha
        $email_result = mysqli_query($conn, $select_email);
        if (mysqli_num_rows($email_result) > 0) {
            $error = "This gmail has already taken pls try another gmail";
        } else {

            // stroting variable with file from form 
            $file_tmp_name = $_FILES["file"]["tmp_name"];
            $file_size = $_FILES["file"]["size"];
            $file_error = $_FILES["file"]["error"];
            $file_type = $_FILES["file"]["type"];

            $file_divided = explode(".", $file_name);
            $file_ext = strtolower(end($file_divided));
            $allowed = array("jpg", "jpeg", "png", "gif", "tiff");

            if (in_array($file_ext, $allowed)) { // cheking in sawirka la ogal yahay 
                if ($file_error === 0) {
                    if ($file_size < 500000) {
                        $file_new_name = uniqid("", true) . "." . $file_ext;
                        $file_new_tmp_name = "../uploud_images/" . $file_new_name;
                        move_uploaded_file($file_tmp_name, $file_new_tmp_name);
                        if ($password_1 == $password_2) {
                            $hash_password = password_hash($password_2, PASSWORD_DEFAULT);
                            $insert = "INSERT into users (S_NAME , S_EMAIL , S_PASSWORD , S_ROLE , S_IMAGE) 
                            VALUES (?,?,?,?,?)
                            ";
                            $stmt = mysqli_stmt_init($conn);
                            if (mysqli_stmt_prepare($stmt, $insert)) {
                                mysqli_stmt_bind_param($stmt, "sssis", $user_name, $email, $hash_password, $role, $file_new_name);
                                mysqli_stmt_execute($stmt);
                                $_SESSION["Added_user"] = true;
                                header("location:view_all_users.php");
                                exit();
                            }
                            $result = mysqli_query($conn, $insert);
                            $success = "Now you added new user";
                        } else {
                            $error = "The two passwords do not match! Please check again.";
                        }
                    } else {
                        $error = "your image is too big";
                    }
                } else {
                    $error = "There's some errors in your file";
                }
            } else {
                $error = "This image is not allowed | pls try another one";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>users</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../icons/all.min.css">
    <link rel="stylesheet" href="../icons/fontawesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fff;
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        .card {
            width: 70%;
            background-color: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .title {
            color: #6c757d;
            font-size: 18px;
            font-weight: 500;
        }

        .field {
            position: relative;
            margin-bottom: 18px;

        }

        .field i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: hsl(0, 0%, 55%);
            font-size: 15px;
        }

        .field input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border-radius: 8px;
            border: 1px solid hsl(0, 0%, 50%);
            outline: none;
            font-size: 14px;
        }

        .field input:focus {
            border-color: hsl(100, 80%, 40%);
            ;
            box-shadow: 0 0 0 2px hsl(100, 75%, 55%, 0.2);
        }

        .field input::placeholder,
        .field select {
            color: hsl(0, 0%, 30%);
        }

        .field select {
            width: 100%;
            padding: 12px 40px 12px 40px;
            border-radius: 8px;
            border: 1px solid hsl(0, 0%, 50%);
            font-size: 14px;
            background: hsl(0, 0%, 100%);
            outline: none;
            cursor: pointer;
            appearance: none;
            color: hsl(0, 0%, 30%);
        }

        .field select:focus {
            border-color: hsl(100, 80%, 40%);
            box-shadow: 0 0 0 2px hsl(100, 75%, 55%, 0.2);
        }


        .btn-add {
            width: 100%;
            padding: 12px;
            border: solid 1px hsl(100, 80%, 40%);
            border-radius: 8px;
            background: hsl(100, 80%, 90%);
            color: hsl(100, 80%, 40%);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: hsl(100, 85%, 85%);
        }

        /* alerts  */
        .dan-alert {
            z-index: 99;
            position: absolute;
            top: 5%;
            right: 4%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px;
            background-color: hsl(0, 80%, 90%);
            color: hsl(0, 100%, 40%);
            border: solid 1px hsl(0, 100%, 40%);
            border-radius: 10px;
            box-shadow: 0 10px 25px hsl(0, 0%, 0%, 0.15);
            animation: slideIn 0.4s ease;
        }

        .dan-alert i {
            font-size: 18px;
        }

        @keyframes slideIn {
            from {
                transform: translatex(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Fade out */
        .hide {
            animation: fadeOut 0.5s ease forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translatex(20px);
            }
        }
    </style>
</head>

<body>


    <div class="card m-2 p-3">
        <?php
        if (!empty($error)) {
            echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $error . '</span>
                    </div>';
        }
        if (!empty($success)) {
            echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>' . $success . '</span>
                    </div>';
        }
        ?><!--sub-card-->
        <div class="title">create a user</div>
        <div class="card-body "> <!--c-body-->
            <form action="#" method="post" enctype="multipart/form-data">
                <div class="row mt-3"> <!--row one > 3 columns -->
                    <!-- user name  -->
                    <div class="col-md-6 mb-2">
                        <div class="field">
                            <i class="fa-solid fa-user-plus"></i>
                            <input type="text" name="user_name" placeholder="user name">
                        </div>
                    </div>
                    <!-- role  -->
                    <div class="col-md-6">
                        <div class="field">
                            <i class="fa-solid fa-lock"></i>
                            <select class="form-select" name="role">
                                <option value="" disabled selected>Role</option>
                                <?php
                                $sql = "SELECT * FROM role";  // role
                                $result = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "
                                        <option value='" . $row['ID'] . "'>" . $row['NAME'] . "</option>
                                        ";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row mt-3"> <!-- row two > 3 columns -->
                    <!-- email  -->
                    <div class=" col-md-6 mb-2">
                        <div class="field">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" placeholder="email ">
                        </div>
                    </div>
                    <!-- user image  -->
                    <div class=" col-md-6 mb-3">
                        <div class="field">
                            <i class="fa-solid fa-image"></i>
                            <input type="file" name="file">
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <!-- password  -->
                    <div class=" col-md-4 mb-2">
                        <div class="field">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password_1" placeholder="password ..">
                        </div>
                    </div>
                    <!-- confirm password  -->
                    <div class=" col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password_2" placeholder="confirm ..">
                        </div>
                    </div>
                    <div class=" col-md-4">
                        <button type="submit" class="btn-add" style="width: 100%;" name="submit">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Create</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="../css/js/bootstrap.bundle.js"></script>
    <script>
        setTimeout(() => {
            document.getElementById("alert").classList.add("hide");
        }, 10000);
    </script>
</body>

</html>