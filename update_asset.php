<?php
include("connection.php");

// Redirect to login page if user session is empty
session_start();
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
}
// Get asset ID from URL
$id = $_GET["id"];
// Fetch the asset data using joins to include category and location names
$select_asset = "SELECT asset.ID , asset.LOCATION , asset.CATEGORY, asset.A_NAME , asset.STATUS , asset.PURCHASED_DATE , asset.USER_REGISTER , asset.PHOTO , asset.REGISTRED_DATE , asset.UPDATED_DATE , location.NAME , category.C_NAME FROM asset JOIN location
on asset.LOCATION = location.LOCATION_ID JOIN category ON asset.CATEGORY = category.CATEGORY_ID where ID = ? ";
$stmt = mysqli_stmt_init($conn);
if (mysqli_stmt_prepare($stmt, $select_asset)) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $asset_result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($asset_result);
}
// When the form is submitted
if (isset($_POST["update"])) {
    // Get all values submitted from the asset form
    $asset_name = $_POST["asset_name"];
    $category = $_POST["category"];
    $location = $_POST["location"];
    $status = $_POST["status"];
    $purchased_date = $_POST["purchased_date"];
    $file_name = $_FILES["file"]["name"];
    // Validate that no required field is left empty
    if (empty($asset_name) || empty($category) || empty($location) || empty($status) || empty($purchased_date)) {
        $error = "Please fill in all required fields";
    } else if (!empty($file_name)) { // If an image is uploaded
        $file_tmp_name = $_FILES["file"]["tmp_name"];
        $file_error = $_FILES["file"]["error"];
        $file_size = $_FILES["file"]["size"];

        $file_divided = explode(".", $file_name);
        $file_ext = strtolower(end($file_divided));
        $allowed = array("jpg", "jpeg", "png", "gif", "tiff");
        if (in_array($file_ext, $allowed)) {
            if ($file_error === 0) {
                if ($file_size < 500000) {
                    $file_new_name = uniqid("", true) . "." . $file_ext;
                    $file_new_tmp_name = "uploud_images/" . $file_new_name;
                    // Delete old image if exists
                    if (file_exists("uploud_images/" . $row["PHOTO"])) {
                        unlink("uploud_images/" . $row["PHOTO"]);
                    }
                    // Upload new image
                    move_uploaded_file($file_tmp_name, $file_new_tmp_name);
                    // Update the asset with new image
                    $update = "UPDATE  asset set A_NAME = ?  , CATEGORY = ? , LOCATION = ?, STATUS = ? , PURCHASED_DATE = ?, PHOTO = ? where ID = ? ";
                    $stmt = mysqli_stmt_init($conn);
                    if (mysqli_stmt_prepare($stmt, $update)) {
                        mysqli_stmt_bind_param($stmt, "ssssssi", $asset_name, $category, $location, $status, $purchased_date, $file_new_name, $id);
                        mysqli_execute($stmt);
                        $_SESSION["update_asset"] = "updated";
                        header("location:asset.php");
                    }
                } else {
                    $error = "this image it's to pig ";
                }
            } else {
                $error = "your image has some errors";
            }
        } else {
            $error = "this image is not allowed pls try another image";
        }
    } else {
        // If no image is uploaded
        $update = "UPDATE  asset set A_NAME = ?  , CATEGORY = ? , LOCATION = ?, STATUS = ? , PURCHASED_DATE = ?   where ID = ? ";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $update)) {
            mysqli_stmt_bind_param($stmt, "sssssi", $asset_name, $category, $location, $status, $purchased_date, $id);
            mysqli_execute($stmt);
            $_SESSION["update_asset"] = true;
            header("location:asset.php");
            exit();
        }
    }
}






?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Asset</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"> <!--bootstrap link-->
    <link rel="stylesheet" href="icons/all.min.css"> <!--icons local file-->
    <link rel="stylesheet" href="icons/fontawesome.min.css"> <!---->
    <script src="jquery/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"> <!--google fonts links-->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 100vh;
            background-color: #fff;
            flex-direction: column;
        }

        .update {
            width: 650px;
            padding: 1rem;
            background-color: #fff;
            border-radius: 5px;
            box-shadow:
                0 8px 20px hsl(0, 0%, 0%, 0.12),
                0 2px 6px hsl(0, 0%, 0%, 0.08);
            position: relative;
        }

        .update-title {
            text-align: center;
            padding: 10px;
            height: 20%;
            color: #6c757d;
            font-weight: bold;
            font-size: 18px;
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
            color: hsl(0, 0%, 50%);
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
            background: hsl(100, 80%, 80%);
        }

        .btn-cancel {
            width: 100%;
            padding: 12px;
            border: solid 1px hsl(0, 80%, 40%);
            border-radius: 8px;
            background: hsl(0, 80%, 90%);
            color: hsl(0, 80%, 40%);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }

        .btn-cancel:hover {
            background: hsl(0, 80%, 80%);
            color: hsl(0, 80%, 40%);
        }

        /* alerts  */
        .dan-alert {
            z-index: 99;
            position: absolute;
            top: 4%;
            right: 2%;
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

    <div class="update">
        <?php
        if (!empty($error)) {
            echo '<div class="dan-alert" id="alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>' . $error . '</span>
                </div>';
        }
        ?>
        <div class="update-title nunito">
            <img src="uploud_images/<?php echo $row['PHOTO'] ?>" alt="img" style='width: 80px; height:80px; border-radius:50%;'>
            <h3>Update Asset</h3>
        </div>
        <div>
            <form action="#" method="post" enctype="multipart/form-data">
                <div class="row mt-5"> <!--row 1-->
                    <!-- asset name  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <input type="text" name="asset_name" value="<?php echo $row['A_NAME'] ?>">
                        </div>
                    </div>
                    <!-- categories  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-layer-group"></i>
                            <select name="category">
                                <?php
                                $select_old_category = "SELECT * FROM category where CATEGORY_ID = " . $row['CATEGORY'] . "";
                                $old_category_result = mysqli_query($conn, $select_old_category);
                                $old_category_row = mysqli_fetch_assoc($old_category_result);
                                echo "<option value='" . $old_category_row['CATEGORY_ID'] . " selected'>" . $old_category_row['C_NAME'] . "</option>";

                                $select_category = "SELECT * FROM category WHERE CATEGORY_ID != " . $row['CATEGORY'] . "";
                                $category_result = mysqli_query($conn, $select_category);
                                while ($category_row = mysqli_fetch_assoc($category_result)) {
                                    echo "<option value='" . $category_row['CATEGORY_ID'] . "'>" . $category_row["C_NAME"] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- location  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-building"></i>
                            <select name="location">
                                <?php
                                $select_old_location = "SELECT * FROM location where LOCATION_ID = " . $row['LOCATION'] . "";
                                $old_location_result = mysqli_query($conn, $select_old_location);
                                $old_location_row = mysqli_fetch_assoc($old_location_result);
                                echo "<option value='" . $old_location_row['LOCATION_ID'] . " selected'>" . $old_location_row['NAME'] . "</option>";

                                $select_location = "SELECT * FROM location WHERE LOCATION_ID != " . $row['LOCATION'] . "";
                                $location_result = mysqli_query($conn, $select_location);
                                while ($location_row = mysqli_fetch_assoc($location_result)) {
                                    echo "<option value='" . $location_row['LOCATION_ID'] . "'>" . $location_row["NAME"] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row"> <!--row 2-->
                    <!-- status  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-spinner"></i>
                            <select name="status">
                                <?php
                                $select_asset_status = "SELECT STATUS FROM asset where ID = " . $row['ID'] . " ";
                                $status_result = mysqli_query($conn, $select_asset_status);
                                $status_row = mysqli_fetch_assoc($status_result);
                                echo "<option value='" . $status_row['STATUS'] . "' selected>" . $status_row['STATUS'] . "</option>"
                                ?>
                                <option value="availabe">availabe</option>
                                <option value="in use">in Use</option>
                                <option value="retired">retired</option>
                                <option value="damaged">damaged</option>
                                <option value="lost">lost</option>
                                <option value="Under_Maintenance ">Under Maintenance </option>
                            </select>
                        </div>
                    </div>
                    <!-- purchased date  -->
                    <div class="col-md-4 ">
                        <div class="field">
                            <i class="fa-solid fa-clock"></i>
                            <input type="date" class="form-control" name="purchased_date" value="<?php echo $row['PURCHASED_DATE'] ?>">
                        </div>
                    </div>
                    <!-- photo  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-image"></i>
                            <input type="file" class="form-control" name="file">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- register date  -->
                    <div class="col-md-6">
                        <div class="field">
                            <i class="fa-solid fa-clock"></i>
                            <input type="datetime" class="form-control" value="<?php echo $row['REGISTRED_DATE'] ?>" readonly>
                        </div>
                    </div>
                    <!-- update date  -->
                    <div class="col-md-6">
                        <div class="field">
                            <i class="fa-solid fa-clock"></i>
                            <input type="datetime" class="form-control" value="<?php echo $row['UPDATED_DATE'] ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-6">
                        <a href="asset.php" class="btn-cancel">Cancel</a>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn-update" name="update">UPDATE</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        setTimeout(() => {
            document.getElementById("alert").classList.add("hide");
        }, 3000);
        $("#btn-close").click(function() {
            $(".error").fadeOut()
            $(".success").fadeOut()
        })
    </script>
    <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>