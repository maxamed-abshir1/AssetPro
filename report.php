<?php
include("connection.php");
session_start();     // cheking in user ka u loging so sameyey intusan page kan iman
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="icons/all.min.css">
    <link rel="stylesheet" href="icons/fontawesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <title>report page</title>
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
            color: hsl(0, 0%, 60%);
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

        /* alerts  */
        .dan-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px;
            margin: 10px auto;
            width: 300px;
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
    <div class="card m-2 p-3">
        <span class="title">Filter Asset </span>
        <div class="card-body">
            <form action="#" method="post">
                <div class="row">
                    <!-- status  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-spinner"></i>
                            <select id="" class="form-select" name="status">
                                <option value="" selected disabled>Status</option>
                                <option value="availabe">availabe</option>
                                <option value="in use">in Use</option>
                                <option value="retired">retired</option>
                                <option value="damaged">damaged</option>
                                <option value="lost">lost</option>
                                <option value="Under_Maintenance ">Under Maintenance </option>
                            </select>
                        </div>
                    </div>
                    <!-- category  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="nav-icon fa-solid fa-layer-group"></i>
                            <select id="" class="form-select" name="category">
                                <option value="" selected disabled>category</option>
                                <?php
                                $select_category = "SELECT * FROM category ORDER BY CATEGORY_ID DESC";
                                $category_result = mysqli_query($conn, $select_category);
                                while ($category_row = mysqli_fetch_assoc($category_result)) {
                                    echo "<option value='" . $category_row['C_NAME'] . "'>" . $category_row["C_NAME"] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <!-- location  -->
                    <div class="col-md-4">
                        <div class="field">
                            <i class="fa-solid fa-location-dot"></i>
                            <select class="form-select" name="location">
                                <option value="" disabled selected>location</option>
                                <?php
                                $select_location = "SELECT * FROM location";
                                $location_result = mysqli_query($conn, $select_location);
                                while ($location_row = mysqli_fetch_assoc($location_result)) {
                                    echo "<option value='" . $location_row['NAME'] . "'>" . $location_row["NAME"] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <!-- filter button  -->
                    <div class="col-md-4">
                        <button type="submit" name="filter" class="btn-pr" style="width: 100%;">
                            <span>filter</span>
                            <i class="fa-solid fa-filter"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="card m-2 p-3">
        <span class="title">Result</span>
        <div class="card-body">
            <div class="table-responsive">
                <?php
                if (isset($_POST["filter"])) {
                    $status = $_POST["status"] ?? '';
                    $category = $_POST["category"] ?? '';
                    $location = $_POST["location"] ?? '';
                    $find = "SELECT * FROM asset 
                                JOIN location ON asset.LOCATION = location.LOCATION_ID 
                                JOIN category ON asset.CATEGORY = category.CATEGORY_ID";

                    $conditions = [];
                    // Haddii user-ku uu galiyo status
                    if (!empty($status)) {
                        $conditions[] = "asset.STATUS LIKE '$status'";
                    }
                    // Haddii user-ku uu galiyo category
                    if (!empty($category)) {
                        $conditions[] = "category.C_NAME LIKE '%$category%'";
                    }
                    // Haddii user-ku uu galiyo location
                    if (!empty($location)) {
                        $conditions[] = "location.NAME LIKE '%$location%'";
                    }
                    if (count($conditions) > 0) {
                        $find .= " WHERE " . implode(" AND ", $conditions);
                    }

                    $select_all_result = mysqli_query($conn, $find);
                    $num_rows = mysqli_num_rows($select_all_result);
                    if ($num_rows > 0) {
                        echo '<table>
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
                            <td><img src='uploud_images/" . $row1['PHOTO'] . "' style='width:40px; border-radius:50%;'></img></td>
                            <td><a href='update_asset.php?id=" . $row1['ID'] . "' class='update'><i class='fa-solid fa-pen-to-square'></i></a> </td>
                            <td><button title=" . $row1['ID'] . " data-id=" . $row1['ID'] . " data-name=" . $row1['A_NAME'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></button></td>
                            </tr>";
                        }
                        echo '
                            </tbody>
                            </table>';
                    } else {
                        echo '<div class="dan-alert" id="alert">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span> No asset records are found </span>
                            </div>';
                    }
                }

                if (isset($_POST["delete"])) {
                    $asset_id = $_POST["asset_id"];
                    $delete = "DELETE from asset where ID = ?";
                    $stmt = mysqli_stmt_init($conn);
                    if (mysqli_stmt_prepare($stmt, $delete)) {
                        mysqli_stmt_bind_param($stmt, "i", $asset_id);
                        mysqli_stmt_execute($stmt);
                        echo '<div class="dan-alert" id="alert">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span> Asset has been deleted successfully </span>
                            </div>';
                    }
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
                <form action="#" method="post">
                    <div class="modal-body">
                        <input type="hidden" id="hiddenInput" name="asset_id">
                        <div id="deleteModal">
                            <div id="deleteModal">
                                <div class="my-modal">
                                    <h2>Delete Confirmation</h2>
                                    <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                                    <div class="actions">
                                        <button type="button" class="cancel-btn" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="delete-btn" name="delete">Yes! delete it </button>
                                    </div>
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
        let btnId = document.querySelectorAll(".btnId");
        btnId.forEach(btn => {
            btn.addEventListener("click", () => {
                console.log(btn.getAttribute("data-id"))
                let showId = document.getElementById("showId");
                showId.innerHTML = " do you want delete this asset  <strong>name</strong> : " + btn.dataset.name + " <strong>id</strong> : " + btn.dataset.id
                let hiddenInput = document.getElementById("hiddenInput");
                hiddenInput.value = btn.dataset.id;

            })
        })
    </script>
    <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>