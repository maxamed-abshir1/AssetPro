<?php
session_start();     // cheking in user ka u loging so sameyey intusan page kan iman
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
}
include("connection.php");
$user_id = $_SESSION["USER_ID"];
$select = "SELECT * from users where S_ID = ?";
$stmt = mysqli_stmt_init($conn);
if (mysqli_stmt_prepare($stmt, $select)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST["change"])) {
    $new_password = $_POST["new_password"];
    $return_password = $_POST["return_password"];
    if (empty($new_password) || empty($return_password)) {
        $error = "Please fill in all required fields";
    } else if ($new_password !== $return_password) {
        $error = "The two passwords do not match! Please check again.";
    } else {
        $hash_password = password_hash($return_password, PASSWORD_DEFAULT);
        $update_password = "UPDATE users set S_PASSWORD = ? where S_ID = ?";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $update_password)) {
            mysqli_stmt_bind_param($stmt, "si", $hash_password, $user_id);
            mysqli_stmt_execute($stmt);
            $_SESSION["changed_password"] = true;
            header("location:profile_view.php");
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>change-password</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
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
            background-color: #fff;
        }

        .cont {
            width: 500px;
            padding: 0.7rem;
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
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
            border: 1px solid hsl(0, 0%, 80%);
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
            border: 1px solid hsl(0, 0%, 80%);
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

        .cancel {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            background: hsl(0, 80%, 90%);
            border: solid 1px hsl(0, 80%, 40%);
            color: hsl(0, 80%, 40%);
            text-decoration: none;
            text-align: center;
        }

        .cancel:hover {
            color: hsl(0, 80%, 40%);
            background: hsl(0, 80%, 85%);
        }

        @media(max-width:800px) {
            .cont {
                width: 90%;
            }
        }

        /* alerts  */
        .dan-alert {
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
                transform: scale(0);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Fade out */
        .hide {
            animation: fadeOut 0.5s ease forwards;
        }
    </style>
</head>

<body>
    <div class="cont">
        <div class="header">
            <span class="title">change password</span>
            <div class="img">
                <img src="uploud_images/<?php echo $row['S_IMAGE'] ?>" alt="">
            </div>
            <?php
            if (!empty($error)) {
                echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $error . '</span>
                    </div>';
            }
            ?>
        </div>
        <form action="#" method="post">
            <div class="row mt-3">
                <div class="col-md-6">
                    <!-- new password  -->
                    <div class="field">
                        <i class="fa-solid fa-lock"></i>
                        <input type="text" class="form-control" name="new_password" placeholder="new password ..">
                    </div>
                </div>
                <!-- confirm password  -->
                <div class="col-md-6">
                    <div class="field">
                        <i class="fa-solid fa-lock"></i>
                        <input type="text" class="form-control" name="return_password" placeholder="comfirm pass ..">
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- cancel botton  -->
                <div class="col-md-6">
                    <a href="profile_view.php" class="cancel">cancel</a>
                </div>
                <!-- change button  -->
                <div class="col-md-6">
                    <button type="submit" class="btn-update" style="width: 100%;" name="change">change</button>
                </div>

            </div>
        </form>

    </div>.

    <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>