<?php
session_start();
// If no user is logged in, destroy session and redirect to login page
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
}
// Include database connection file
include("connection.php");
$id = $_GET["id"];
// Fetch the category data based on the given ID
$delete = "SELECT * FROM category where CATEGORY_ID = ?";
$stm = mysqli_stmt_init($conn);
if (mysqli_stmt_prepare($stm, $delete)) {
    mysqli_stmt_bind_param($stm, "i", $id);
    mysqli_stmt_execute($stm);
    $result = mysqli_stmt_get_result($stm);
    $row = mysqli_fetch_assoc($result);
}
// When the update form is submitted
if (isset($_POST["update"])) {
    $c_name = strtoupper($_POST["c_name"]);
    if (empty($c_name)) {
        $error = "Please fill in all required fields";
    } else {
        $update = "UPDATE category set C_NAME = ?  WHERE CATEGORY_ID = ?";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $update)) {
            mysqli_stmt_bind_param($stmt, "si", $c_name, $id);
            mysqli_stmt_execute($stmt);
            $_SESSION["update_category"] = true;
            header("location:categories.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update category</title>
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
            flex-direction: column;
            justify-content: space-around;
            align-items: center;
            height: 100vh;
            background-color: #fff;
        }

        .cont {
            width: 400px;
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
            margin: 10px 0px;
            width: 100%;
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
                transform: scale(0.7);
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

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translatey(-10px);
            }
        }
    </style>
</head>

<body>

    <div class="cont">
        <div class="header">
            <span class="title">Update Category</span>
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
            <!-- Category ID Field -->
            <div class="row  g-2">
                <!-- category id  -->
                <div class="col-md-12 ">
                    <div class="field">
                        <i class="fa-solid fa-hashtag"></i>
                        <input type="number" class="form-control" value="<?php echo $row['CATEGORY_ID'] ?>" disabled>
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <!-- Category Name Field -->
                <div class="col-12">
                    <div class="field">
                        <i class="fa-solid fa-layer-group"></i>
                        <input type="text" class="form-control" value="<?php echo $row['C_NAME'] ?>" name="c_name">
                    </div>
                </div>
            </div>
            <!-- Submit Button -->
            <div class="row mt-2">
                <div class="col-12">
                    <button class="btn-update" style="width: 100%;" name="update">UPDATE</button>
                </div>
            </div>
        </form>
    </div>


    <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>