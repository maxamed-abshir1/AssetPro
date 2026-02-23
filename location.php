<?php
session_start();
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
}

include("connection.php");
if (isset($_POST["ADD"])) {
    $l_name = strtoupper($_POST["l_name"]);
    if (empty($l_name)) {
        $error = "Please fill in all required fields";
    } else {
        $add = "INSERT INTO location (NAME) values ('$l_name')";
        $add_result = mysqli_query($conn, $add);
        $success = "location has been added successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>location</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="icons/all.min.css">
    <link rel="stylesheet" href="icons/fontawesome.min.css">
    <link rel="stylesheet" href="icons/fontawesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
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

        .card {
            background-color: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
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
            color: hsl(0, 0%, 50%);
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
            padding: 12px;
            border: solid 1px hsl(200, 80%, 90%);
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
                transform: translatey(-10px);
                opacity: 0;
            }

            to {
                transform: translatey(0);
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
    <div class="card m-2"> <!--card-->
        <div class="card-body"> <!--card-body-->
            <div class="flex">
                <!-- Button trigger modal -->
                <button type="button" class="btn-sc p-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    <span>Add location</span>
                </button>
                <!-- error validation  -->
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
                if (!empty($_SESSION["delete_location"])) {

                    echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> location has been deleted successfully. </span>
                    </div>';
                    unset($_SESSION["delete_location"]);
                }

                if (!empty($_SESSION["update_location"])) {
                    echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> location details have been updated successfully.</span>
                    </div>';
                    unset($_SESSION["update_location"]);
                }
                if (!empty($_SESSION["SQL_ERROR"])) {
                    echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>You cant delete this location coz it already has assets.</span>
                    </div>';
                    unset($_SESSION["SQL_ERROR"]);
                }
                ?>
                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog ">
                        <div class="modal-content">
                            <!-- modal body  -->
                            <div class="modal-body p-0">
                                <div class="card"> <!--sub-card-->
                                    <div class="card-body p-3"> <!--body-->
                                        <form action="#" method="post">
                                            <div class="row"> <!--row one in card > 2 columns-->
                                                <!-- location name  -->
                                                <div class=" col-lg-12">
                                                    <div class="field">
                                                        <i class="fa-solid fa-location-dot"></i>
                                                        <input type="text" name="l_name" placeholder="enetr location name">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row"> <!--second row in card > button-->
                                                <div class="col-md-12">
                                                    <input type="submit" class="btn-add" style="width: 100%;" value="ADD" name="ADD">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end modal  -->
                <!-- search box  -->
                <form action="#" method="post">
                    <div class="search-box">
                        <button type="submit" value="search" name="search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                        <input type="text" name="searching" placeholder="Saerch ...">
                    </div>
                </form>
            </div>
            <div class="table-responsive "> <!--search table-->
                <?php
                if (isset($_POST["search"])) {
                    $searching = $_POST["searching"];
                    $select_search = "SELECT * FROM location WHERE LOCATION_ID = '$searching' OR NAME LIKE '%$searching%'";
                    $searching_result = mysqli_query($conn, $select_search);
                    $num_rows = mysqli_num_rows($searching_result);
                    if ($num_rows > 0) {
                        echo '
                          <table>
                            <thead>
                                <tr>
                                <th>ID</th>
                                <th>LOCATION NAME</th>
                                <th>ACTION</th>
                                </tr> 
                            </thead>
                            <tbody>
                        ';

                        while ($row = mysqli_fetch_assoc($searching_result)) {
                            echo "
                            <tr class='my-bg'>
                                <td>" . $row["LOCATION_ID"] . "</td>
                                <td>" . $row["NAME"] . "</td>
                                <td>
                                <a href='update_location.php?id=" . $row['LOCATION_ID'] . "' class='update'><i class='fa-solid fa-pen-to-square'></i></a>
                                </td>
                                <td>
                                <button title=" . $row['LOCATION_ID'] . " data-id=" . $row['LOCATION_ID'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></i></button>
                                </td>
                            </tr>";
                        }

                        echo '
                            </tbody>
                            </table>
                            ';
                    } else {
                        echo "<p style='text-align: center; color: green'>No Result Found.</p>";
                    }
                }
                ?>

            </div>
        </div>
    </div>

    <div class="card m-2 p-5"> <!--card-->
        <h2 class="title">Locations </h2>
        <div class="card-body "> <!--card-->
            <div class="table-responsive"> <!--table-->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>lcation name</th>
                            <th> action </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $select_all = "SELECT * FROM LOCATION ORDER BY LOCATION_ID DESC";
                        $result_selectAll = mysqli_query($conn, $select_all);
                        while ($row = mysqli_fetch_assoc($result_selectAll)) {
                            echo "
                            <tr>
                                <td>" . $row["LOCATION_ID"] . "</td>
                                <td>" . strtoupper($row["NAME"]) . "</td>
                                <td>
                                    <a href='update_location.php?id=" . $row['LOCATION_ID'] . "' class='update'><i class='fa-solid fa-pen-to-square'></i></a>
                                </td>
                                <td>
                                    <button title=" . $row['LOCATION_ID'] . " data-id=" . $row['LOCATION_ID'] . " data-name=" . $row['NAME'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></i></button>   
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="delete_location.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" id="hiddenInput" name="location_id">
                        <div id="deleteContent">
                            <div class="my-modal">
                                <h2>Delete Confirmation</h2>
                                <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                                <div class="actions">
                                    <button type="button" class="cancel-btn" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="delete-btn" name="delete">Yes! delete it</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- modal  -->


    <script>
        setTimeout(() => {
            document.getElementById("alert").classList.add("hide");
        }, 10000);

        let btnId = document.querySelectorAll(".btnId");
        btnId.forEach(btn => {
            btn.addEventListener("click", () => {
                console.log(btn.getAttribute("data-id"))
                let name = btn.getAttribute("data-name")
                let id = btn.getAttribute("data-id")
                let hiddenInput = document.getElementById("hiddenInput");
                hiddenInput.value = btn.getAttribute("data-id");
            })
        })
    </script>
    <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>