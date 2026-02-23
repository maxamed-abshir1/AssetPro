<?php
session_start();
include("connection.php");  // Include the database connection file
if (empty($_SESSION["USER_ID"])) {  // cheking in user ka u loging so sameyey intusan page kan iman
    session_destroy();
    header("location:loging.php");
}
// Get the user based on the session ID
$id = $_SESSION["USER_ID"];  // Get the user ID from the session              
$select = "SELECT * from users where S_ID = ?";
$stmt = mysqli_stmt_init($conn);
mysqli_stmt_prepare($stmt, $select);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (isset($_POST["ADD_ASSET"])) {
    // Get all values submitted from the asset form
    $asset_name = $_POST["asset_name"];
    $category = $_POST["category"] ?? '';
    $location = $_POST["location"] ?? '';
    $status = $_POST["status"] ?? '';
    $purchased_date = $_POST["purchased_date"];
    $file_name = $_FILES["file"]["name"];
    // Validate that no required field is left empty
    if (empty($asset_name) && empty($category) && empty($location) && empty($status) && empty($purchased_date)  && empty($file_name)) {
        $error = "Please fill in all required fields";
    } 
    elseif(empty($asset_name)) {
        $error = "Missing Asset Name | Please enter a value.";
    } 
    elseif(empty($category)){
        $error = "Missing Asset Category | Please enter a value.";
    }
    elseif(empty($location)){
        $error = "Missing Asset Location | Please enter a value.";
    }
    elseif(empty($status)){
        $error = "Missing Asset Status | Please enter a value.";
    }
    elseif(empty($purchased_date)){
        $error = "Missing Asset Purchased-Date | Please enter a value.";
    }
    elseif(empty($file_name)){
        $error = "Missing Asset Photo | Please enter a Image.";
    }
    else {
        // Prepare the uploaded file
        $file_tmp_name = $_FILES["file"]["tmp_name"];
        $file_error = $_FILES["file"]["error"];
        $file_size = $_FILES["file"]["size"];
        // Get file extension
        $file_divided = explode(".", $file_name);
        $file_ext = strtolower(end($file_divided));
        $allowed = array("jpg", "jpeg", "png", "gif", "tiff");
        if (in_array($file_ext, $allowed)) {
            if ($file_error === 0) {
                if ($file_size < 500000) {
                    // Create a unique name for the file
                    $file_new_name = uniqid("", true) . "." . $file_ext;
                    $file_new_tmp_name = "uploud_images/" . $file_new_name;
                    move_uploaded_file($file_tmp_name, $file_new_tmp_name);
                    // Insert asset into the database
                    $insert = "INSERT INTO asset ( A_NAME , CATEGORY , LOCATION , STATUS , PURCHASED_DATE , USER_REGISTER , PHOTO  ) 
                                values (? ,?, ?, ?, ?, ?, ? )";
                    $stmt = mysqli_stmt_init($conn);
                    if (mysqli_stmt_prepare($stmt, $insert)) {
                        mysqli_stmt_bind_param($stmt, "sssssss", $asset_name, $category, $location, $status, $purchased_date, $row['S_NAME'], $file_new_name);
                        mysqli_stmt_execute($stmt);
                        $success = " Asset has been added successfully.";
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
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>asset</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"> <!--bootstrap link-->
    <link rel="stylesheet" href="icons/all.min.css"> <!--icons local file-->
    <link rel="stylesheet" href="icons/fontawesome.min.css"> <!---->
    <script src="jquery/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com"> <!--google fonts links-->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial,
                sans-serif;
        }

        body {
            background-color: #f4f6f9;
        }

        .title {
            color: #6c757d;
            font-weight: bold;
            font-size: 18px;
        }

        /* Modal box */
        .my-modal {
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            animation: scaleIn 0.3s ease;
        }

        .modal-content h2 {
            margin-bottom: 10px;
            color: hsl(0, 80%, 40%);
        }

        .modal-content p {
            color: #555;
            margin-bottom: 20px;
        }

        /* Buttons */
        .actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .cancel-btn {
            flex: 1;
            padding: 10px;
            background: #fff;
            color: #000;
            text-decoration: none;
            border-radius: 6px;
        }

        .cancel-btn:hover {
            background: hsl(0, 0%, 95%);
        }

        .delete-btn {
            flex: 1;
            padding: 10px;
            background-color: hsl(0, 80%, 90%);
            color: hsl(0, 100%, 40%);
            border: solid 1px red;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .delete-btn:hover {
            background-color: hsl(0, 80%, 85%);
        }

        /*form styling*/
        .form-box {
            display: block;
            background: hsl(0, 0%, 100%);
            padding: 30px;
            width: 100%;
            max-width: 360px;
            border-radius: 14px;
            box-shadow: 0 10px 25px hsl(0, 0%, 0%, 0.15);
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
            text-decoration: none;
        }

        .btn-add:hover {
            background: hsl(100, 85%, 85%);
        }

        /*table styling*/
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            color: hsl(0, 0%, 30%);
        }

        thead th {
            padding: 16px;
            text-align: left;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 0.4px;
        }

        tbody tr {
            transition: 0.25s;
        }

        tbody tr:hover {
            background: hsl(0, 0%, 96%);
        }

        tbody td {
            padding: 14px 16px;
            font-size: 14px;
            color: #6c757d;
            border-bottom: 1px solid hsl(0, 0%, 90%);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .update {
            padding: 10px;
            border-radius: 10px;
            background: hsla(45, 89%, 85%, 1.00);
            color: #343a40;
            font-weight: bold;
            border: solid 1px hsl(45, 90%, 40%);
        }

        .delete {
            padding: 10px;
            border-radius: 10px;
            background: hsl(0, 80%, 90%);
            color: hsl(0, 80%, 40%);
            border: solid 1px hsl(0, 80%, 40%);
        }

        /*search bar styling*/
        .search-box {
            position: relative;
            width: 320px;
            flex: 1;
        }

        .search-box button {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: hsl(0, 0%, 55%);
            font-size: 16px;
            border: none;
            background-color: transparent;
        }

        .search-box input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border-radius: 10px;
            border: 1px solid hsl(0, 0%, 50%);
            outline: none;
            font-size: 14px;
            transition: 0.3s;
            background: hsl(0, 0%, 100%);
        }

        .search-box input:focus {
            border-color: hsl(200, 75%, 55%);
            box-shadow: 0 0 0 3px hsl(200, 75%, 55%, 0.25);
        }

        .search-box input::placeholder {
            color: hsl(0, 0%, 60%);
        }

        /* custome buttons*/
        .btn-dr {
            width: 150px;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #343a40;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-pr {
            width: 150px;
            padding: 10px;
            border: solid 1px hsl(200, 80%, 40%);
            border-radius: 8px;
            background: hsl(200, 80%, 90%);
            color: hsl(200, 80%, 40%);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-sc {
            width: 150px;
            border: solid 1px hsl(100, 80%, 40%);
            border-radius: 8px;
            background: hsl(100, 80%, 90%);
            color: hsl(100, 80%, 40%);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-cancel {
            width: 100%;
            padding: 10px;
            border: solid 1px hsl(0, 80%, 40%);
            border-radius: 8px;
            background: hsl(0, 80%, 90%);
            color: hsl(0, 80%, 40%);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-create {
            width: 100%;
            padding: 10px;
            border: solid 1px hsl(100, 80%, 40%);
            border-radius: 8px;
            background: hsl(100, 80%, 90%);
            color: hsl(100, 80%, 40%);
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        /* alerts  */
        .suc-alert {
            z-index: 99;
            position: absolute;
            top: 17%;
            left: 2%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px;
            background: hsl(100, 80%, 90%);
            color: hsl(100, 80%, 40%);
            border: solid 1px hsl(100, 80%, 40%);
            border-radius: 10px;
            box-shadow: 0 10px 25px hsl(0, 0%, 0%, 0.15);
            animation: slideIn 0.4s ease;
        }

        .suc-alert i {
            font-size: 18px;
        }

        .dan-alert {
            z-index: 99;
            position: absolute;
            top: 17%;
            left: 2%;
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
                transform: translatex(-20px);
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
                transform: translatex(-20px);
            }
        }
    </style>
</head>

<body>


    <div class="contianer">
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
        if (!empty($_SESSION["delete_asset"])) {
            echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> Asset has been deleted successfully. </span>
                    </div>';
            unset($_SESSION["delete_asset"]);
        }
        if (!empty($_SESSION["update_asset"])) {
            echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> Asset details have been updated successfully. </span>
                    </div>';
            unset($_SESSION["update_asset"]);
        }
        if (!empty($_SESSION["SUCCESS"])) {
            echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>' . $_SESSION["SUCCESS"] . '</span>
                    </div>';
            unset($_SESSION["SUCCESS"]);
        }
        if (!empty($_SESSION["ERROR"])) {
            echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $_SESSION["ERROR"] . '</span>
                    </div>';
            unset($_SESSION["ERROR"]);
        }
        if (!empty($_SESSION["SQL_ERROR"])) {
            echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $_SESSION["SQL_ERROR"] . '</span>
                    </div>';
            unset($_SESSION["SQL_ERROR"]);
        }
        if (!empty($_SESSION["import"])) {
            echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $_SESSION["import"] . '</span>
                    </div>';
            unset($_SESSION["SQL_ERROR"]);
        }
        ?>
        <div class="card m-2"> <!--first card-->
            <div class="card-body">
                <div class="flex"> <!--contianer isku haayo model-button import-field and search-tab-->
                    <!-- Button trigger modal -->
                    <button type="button" class="btn-sc p-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <span>Add Asset</span>
                    </button>
                    <!-- import excel  -->
                    <form action="import_excel.php" method="post" enctype="multipart/form-data">
                        <div class="input-group">
                            <input type="file" class="form-control" name="import_file" id="file">
                            <button class="btn-pr" type="submit" name="import">
                                <label for="file"><i class="fa-solid fa-upload"></i></label for="">
                                Excel
                            </button>
                        </div>
                    </form>
                    <!-- This is the modal popup for adding a new asset -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog mt-2 modal-xl">
                            <div class="modal-content">
                                <form action="#" method="post" enctype="multipart/form-data">
                                    <!-- modal body  -->
                                    <div class="modal-body p-0 ">
                                        <div class="card m-2 border-0"> <!--sub-card-->
                                            <div class="card-body"> <!--c_body-->
                                                <div class="row"> <!--row 1-->
                                                    <!-- asset name  -->
                                                    <div class="col-md-4 ">
                                                        <div class="field">
                                                            <i class="fa-solid fa-cart-shopping"></i>
                                                            <input type="text" class="form-control" name="asset_name" placeholder="asset name">
                                                        </div>
                                                    </div>
                                                    <!-- category  -->
                                                    <div class="col-md-4">
                                                        <div class="field">
                                                            <i class="fa-solid fa-layer-group"></i>
                                                            <select name="category">
                                                                <option value="" disabled selected>category</option>
                                                                <?php
                                                                $select_category = "SELECT * FROM category ORDER BY CATEGORY_ID DESC";
                                                                $category_result = mysqli_query($conn, $select_category);
                                                                while ($category_row = mysqli_fetch_assoc($category_result)) {
                                                                    echo "<option value='" . $category_row['CATEGORY_ID'] . "'>" . $category_row["C_NAME"] . "</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- location -->
                                                    <div class="col-md-4">
                                                        <div class="field">
                                                            <i class="fa-solid fa-building"></i>
                                                            <select class="form-select" name="location">
                                                                <option value="" disabled selected>location</option>
                                                                <?php
                                                                $select_location = "SELECT * FROM location";
                                                                $location_result = mysqli_query($conn, $select_location);
                                                                while ($location_row = mysqli_fetch_assoc($location_result)) {
                                                                    echo "<option value='" . $location_row['LOCATION_ID'] . "'>" . $location_row["NAME"] . "</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-3 g-2"> <!--row 2-->
                                                    <!-- status  -->
                                                    <div class="col-md-4">
                                                        <div class="field">
                                                            <i class="fa-solid fa-spinner"></i>
                                                            <select class="form-select" name="status">
                                                                <option value="" disabled selected>status</option>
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
                                                            <input type="date" class="form-control" name="purchased_date" placeholder="purchased date">
                                                        </div>
                                                    </div>
                                                    <!-- asset photo  -->
                                                    <div class="col-md-4 ">
                                                        <div class="field">
                                                            <i class="fa-solid fa-image"></i>
                                                            <input type="file" class="form-control" name="file" placeholder="photo">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row gb-1">
                                                    <div class="col-md-6">
                                                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">cancel</button>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <button type="submit" class="btn-create" name="ADD_ASSET">ADD</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- end add model  -->
                    <!-- search  -->
                    <form action="" method="post">
                        <div class="search-box my-2">
                            <input type="text" placeholder="search..." name="searching">
                            <button type="submit" value="search" name="search_btn">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <!--search table-->
                <div class="table-responsive mt-5">
                    <?php
                    if (isset($_POST["search_btn"])) {
                        $searching = $_POST["searching"]; // The value entered in the search field
                        // Search in asset ID, asset name, location , or status
                        $select_all = "SELECT asset.ID , asset.A_NAME , asset.STATUS , asset.PURCHASED_DATE , asset.USER_REGISTER , asset.PHOTO , asset.REGISTRED_DATE , asset.UPDATED_DATE , location.NAME , category.C_NAME FROM asset JOIN location
                            on asset.LOCATION = location.LOCATION_ID JOIN category ON asset.CATEGORY = category.CATEGORY_ID where asset.ID = '$searching' or asset.A_NAME like '%$searching%'  or asset.STATUS LIKE '%$searching%' or category.C_NAME LIKE '%$searching%' ";
                        $select_all_result = mysqli_query($conn, $select_all);
                        $num_rows = mysqli_num_rows($select_all_result);
                        if ($num_rows > 0) {
                            echo '<table >
                                    <thead>
                                        <tr>
                                            <th>asset id</th>
                                            <th>asset name</th>
                                            <th>location</th>
                                            <th>category</th>
                                            <th>purchased date</th>
                                            <th>user registred</th>
                                            <th>status</th>
                                            <th>photo</th>
                                            <th>action</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                            while ($row1 = mysqli_fetch_assoc($select_all_result)) {
                                echo "<tr> 
                                <td>" . $row1['ID'] . "</td>
                                <td>" . $row1['A_NAME'] . "</td>
                                <td>" . $row1['NAME'] . "</td>
                                <td>" . $row1['C_NAME'] . "</td>
                                <td>" . $row1['PURCHASED_DATE'] . "</td>
                                <td>" . $row1['USER_REGISTER'] . "</td>
                                <td>" . $row1['STATUS'] . "</td>
                                <td><img src='uploud_images/" . $row1['PHOTO'] . "' style='width:50px; height:50px; border-radius:50%;'></img></td>
                                <td><a href='update_asset.php?id=" . $row1['ID'] . "' class='update'><i class='fa-solid fa-pen-to-square'></i></a>
                                <button title=" . $row1['ID'] . " data-id=" . $row1['ID'] . " data-name=" . $row1['A_NAME'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></button></td>
                                </tr>";
                            }
                            echo '
                                </tbody>
                                </table>';
                        } else {
                            echo "<p style='text-align: center; color: green'>No Result Found.</p>";
                        }
                    }
                    ?>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end card-one  -->
        <!--second card-->
        <div class="card mx-2 p-3">
            <div class="flex"> <!--c_header-->
                <span class="title">Registered Assets</span>
                <div>
                    <button class="btn-pr" type="button" class="button" data-bs-toggle="modal" data-bs-target="#export">
                        Export Excel <br>
                    </button>
                </div>
            </div>
            <div class="card-body "> <!--c_body-->
                <div class="table-responsive">
                    <table> <!--table-->
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>asset name</th>
                                <th>category </th>
                                <th>loction </th>
                                <th>registered date</th>
                                <th>user registered</th>
                                <th>status</th>
                                <th>photo</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $select_all = "SELECT asset.ID , asset.A_NAME , asset.STATUS , asset.PURCHASED_DATE , asset.USER_REGISTER , asset.PHOTO , asset.REGISTRED_DATE , asset.UPDATED_DATE , location.NAME , category.C_NAME FROM asset JOIN location
                on asset.LOCATION = location.LOCATION_ID JOIN category ON asset.CATEGORY = category.CATEGORY_ID ORDER BY ID DESC ";
                            $select_all_result = mysqli_query($conn, $select_all);
                            while ($row1 = mysqli_fetch_assoc($select_all_result)) {
                                echo "<tr> 
                    <td>" . $row1['ID'] . "</td>
                    <td>" . $row1['A_NAME'] . "</td>
                    <td>" . $row1['C_NAME'] . "</td>
                    <td>" . $row1['NAME'] . "</td>
                    <td>" . $row1['REGISTRED_DATE'] . "</td>
                    <td>" . $row1['USER_REGISTER'] . "</td>
                    <td>" . $row1['STATUS'] . "</td>
                    <td><img src='uploud_images/" . $row1['PHOTO'] . "' style='width:40px; height:40px; border-radius:50%;' ></img></td>
                    <td><a href='update_asset.php?id=" . $row1['ID'] . "' class='update '><i class='fa-solid fa-pen-to-square'></i></a> </td>
                    <td><button title=" . $row1['ID'] . " data-id=" . $row1['ID'] . " data-name=" . $row1['A_NAME'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></button></td>
                    </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- delete Modal -->
        <!-- This is the delete confirmation modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="delete_asset.php" method="post">
                        <!-- modal body  -->
                        <div class="modal-body">
                            <input type="hidden" id="hiddenInput" name="asset_id">
                            <div id="deleteModal">
                                <div class="my-modal">
                                    <h2>Delete Confirmation</h2>
                                    <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                                    <div class="actions">
                                        <button type="button" class="cancel-btn" data-bs-dismiss="modal">cancel</button>
                                        <button type="submit" class="delete-btn" name="delete">yes! delete it </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end modal body  -->
                    </form>
                </div>
            </div>
        </div>
        <!-- modal  -->


        <!-- export model  -->
        <div class="modal fade" id="export" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- modal body  -->
                    <div class="modal-body">
                        <div id="deleteModal">
                            <div class="my-modal">
                                <h2 style="color:hsl(200, 80%, 40%);">Your data will be downloaded as an Excel file.</h2>
                                <p>This process will convert all the available records into an Excel format, allowing you to download and use the file for reporting, analysis, or backup purposes.</p>
                                <div class="actions">
                                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">CANCEL</button>
                                    <a href="export_excel.php" class="btn-add">
                                        <span>Download <i class="fa-solid fa-download"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end modal body  -->
                </div>
            </div>
        </div>
        <!-- end expor model  -->



        <!-- javascript code       -->
        <script>
            setTimeout(() => {
                document.getElementById("alert").classList.add("hide");
            }, 10000);

            $("#btn-close").click(function() {
                $(".error").fadeOut()
                $(".success").fadeOut()
            })

            let btnId = document.querySelectorAll(".btnId");
            btnId.forEach(btn => {
                btn.addEventListener("click", () => {
                    let hiddenInput = document.getElementById("hiddenInput");
                    hiddenInput.value = btn.dataset.id;

                })
            })
        </script>
        <!--link bootstrap_javascript-->
        <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>