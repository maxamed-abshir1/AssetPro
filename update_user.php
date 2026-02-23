<?php
include("connection.php");
session_start();       // cheking in user ka u loging so sameyey intusan page kan iman
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
    exit();
}

$id = $_GET["id"];
$select = "SELECT * from users where S_ID = ?";
$stmt = mysqli_stmt_init($conn);
mysqli_stmt_prepare($stmt, $select);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);


if (isset($_POST["submit"])) {
    $user_name = $_POST["user_name"];
    $role = $_POST["role"];
    $file_name = $_FILES["file"]["name"];

    if (empty($user_name) || empty($role)) {
        $error = "Please fill in all required fields";
    } else {
        if (!empty($file_name)) {   // cheking if user wants change the image 
            $file_tmp_name = $_FILES["file"]["tmp_name"];
            $file_size = $_FILES["file"]["size"];
            $file_error = $_FILES["file"]["error"];
            $file_type = $_FILES["file"]["type"];

            $file_divided = explode(".", $file_name);
            $file_ext = strtolower(end($file_divided));
            $allowed = array("jpg", "jpeg", "png", "gif", "tiff");

            if (in_array($file_ext, $allowed)) {
                if ($file_error === 0) {
                    if ($file_size < 500000) {
                        $file_new_name = uniqid("", true) . "." . $file_ext;
                        $file_new_tmp_name = "uploud_images/" . $file_new_name;
                        // deleting old image 
                        if (file_exists("uploud_images/" . $row["S_IMAGE"])) {
                            unlink("uploud_images/" . $row["S_IMAGE"]);
                        }
                        // uplouding new image 
                        move_uploaded_file($file_tmp_name, $file_new_tmp_name);
                        $update1 = "UPDATE users set S_NAME = ?  , S_ROLE = ? , S_IMAGE = ? where S_ID = ?";
                        $stmt = mysqli_stmt_init($conn);
                        if (mysqli_stmt_prepare($stmt, $update1)) {
                            mysqli_stmt_bind_param($stmt, "sssi", $user_name, $role, $file_new_name, $id);
                            mysqli_stmt_execute($stmt);
                            $_SESSION["update_user"] = true;
                            header("location:users/view_all_users.php");
                        }
                    } else {
                        $error = "your image is to pig";
                    }
                } else {
                    $error = "this image has some error";
                }
            } else {
                $error = "this image is not allowed ply try another one ";
            }
        } else { // if user wants change only the other fields
            $update1 = "UPDATE users set S_NAME = ?  , S_ROLE = ?  where S_ID = ?";
            $stmt = mysqli_stmt_init($conn);
            if (mysqli_stmt_prepare($stmt, $update1)) {
                mysqli_stmt_bind_param($stmt, "ssi", $user_name, $role, $id);
                mysqli_stmt_execute($stmt);
                $_SESSION["update_user"] = true;
                header("location:users/view_all_users.php");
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
    <title>update_user</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="jquery/jquery.min.js">
    <link rel="stylesheet" href="icons/all.min.css">
    <link rel="stylesheet" href="icons/fontawesome.min.css">
    <link rel="stylesheet" href="icons/fontawesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .cont {
            position: relative;
            width: 600px;
            padding: 0.7rem;
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow:
                0 8px 20px hsl(0, 0%, 0%, 0.12),
                0 2px 6px hsl(0, 0%, 0%, 0.08);
        }



        .cont .header {
            padding: 10px;
            overflow: hidden;
            margin: -10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.8rem;
        }

        .cont .header .title {
            color: #6c757d;
            font-size: 18px;
            font-weight: 500;
            text-align: center;
        }

        .header .img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
        }

        .header .img img {
            width: 100%;
            height: 100%;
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

        .field input::placeholder {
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


        .btn-update {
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

        .btn-update:hover {
            background: hsl(100, 85%, 85%);
        }

        @media(max-width:800px) {
            .cont {
                width: 90%;
            }
        }

        /* alerts  */
        .dan-alert {
            position: absolute;
            top: 0%;
            right: 3%;
            z-index: 99;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px;
            margin: 10px 0px;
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
                transform: translatex(0);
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
                transform: translatex(10px);
            }
        }
    </style>
</head>

<body>
    <div class="cont">
        <?php
        if (!empty($error)) {
            echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $error . '</span>
                    </div>';
        }
        ?>
        <div class="header">
            <div class="title">
                Update user info
            </div>
            <div class="img">
                <img src="uploud_images/<?php echo $row['S_IMAGE'] ?>" alt="">
            </div>
        </div>
        <form action="#" method="post" enctype="multipart/form-data">
            <div class="row  g-2">
                <!-- user id  -->
                <div class="col-md-4 ">
                    <div class="field">
                        <i class="fa-solid fa-hashtag"></i>
                        <input type="number" value="<?php echo $row['S_ID'] ?>" disabled>
                    </div>
                </div>
                <!-- user name  -->
                <div class="col-md-4">
                    <div class="field">
                        <i class="fa-solid fa-user-plus"></i>
                        <input type="text" value="<?php echo $row['S_NAME'] ?>" name="user_name">
                    </div>
                </div>
                <!-- role  -->
                <div class="col-md-4">
                    <div class="field">
                        <i class="fa-solid fa-lock"></i>
                        <select id="" class="form-select" name="role">
                            <?php
                            $sql1 = "SELECT * FROM role WHERE ID != " . $row['S_ROLE'] . "";
                            $result1 = mysqli_query($conn, $sql1);
                            while ($row1 = mysqli_fetch_assoc($result1)) {
                                echo "
                                        <option value='" . $row1['ID'] . "'>" . $row1['NAME'] . "</option>
                                        ";
                            }

                            $sql2 = "SELECT * FROM role WHERE ID = " . $row['S_ROLE'] . "";
                            $result2 = mysqli_query($conn, $sql2);
                            $row2 = mysqli_fetch_assoc($result2);
                            echo "<option selected value='" . $row2['ID'] . "'>" . $row2['NAME'] . "</option>";


                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row mt-1 g-2">
                <!-- suer email  -->
                <div class="col-md-6">
                    <div class="field">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" value="<?php echo $row['S_EMAIL'] ?>" name="email" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="field">
                        <i class="fa-solid fa-image"></i>
                        <input type="file" name="file">
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <!-- update button  -->
                <div class="col-12">
                    <button class="btn-update" name="submit">upadate</button>
                </div>
            </div>
        </form>
    </div>


    <script src="css/js/bootstrap.bundle.js"></script>
    <script>
        setTimeout(() => {
                document.getElementById("alert").classList.add("hide");
            }, 10000);
    </script>
</body>

</html>