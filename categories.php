<?php
include("connection.php");
session_start();
// Retrieve the user ID from the session
$userId = $_SESSION["USER_ID"];
if (empty($_SESSION["USER_ID"])) {
    session_destroy();
    header("location:loging.php");
    exit();
}
// Get the user based on the session ID
$select_user = "SELECT * FROM users WHERE S_ID = ?";
$stmt = mysqli_stmt_init($conn);
if (mysqli_stmt_prepare($stmt, $select_user)) {
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
}

// When the form for adding a category is submitted
if (isset($_POST["ADD"])) {
    $category_name =strtoupper( $_POST["category_name"]);
    // Check if the category name is empty
    if (empty($category_name)) {
        $error = "Missing Category Name | Please enter a value.";
    } else {
        // Insert the new category with the assigned user into the database
        $insert = "INSERT INTO category (C_NAME , ASSIGNED) values (?,?)";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $insert)) {
            mysqli_stmt_bind_param($stmt, "ss", $category_name, strtolower($user['S_NAME']));
            mysqli_stmt_execute($stmt);
            $success = "Category has been added successfully . ";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>category</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="icons/all.min.css">
    <link rel="stylesheet" href="icons/fontawesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&family=Winky+Sans:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial,
            sans-serif;
    }

    body {
        background-color: #fff;
        margin: 0;
    }

    .card {
        background-color: #fff;
        box-shadow:
            0 8px 20px hsl(0, 0%, 0%, 0.12),
            0 2px 6px hsl(0, 0%, 0%, 0.08);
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
        background: hsl(200, 80%, 40%);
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

<body>
    <div class="contianer">

        <!-- first card  -->
        <div class="card m-2">
            <div class="card-body" style="border-radius: 5px;"> <!--card-body-->
                <div class="flex">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn-sc p-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <span>Add Category</span>
                    </button>
                    <!-- validation  -->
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
                    if (!empty($_SESSION["delete_category"])) {
                        echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> Category has been deleted successfully .</span>
                    </div>';
                        unset($_SESSION["delete_category"]);
                    }

                    if (!empty($_SESSION["update_category"])) {
                        echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Category details have been updated successfully</span>
                    </div>';
                        unset($_SESSION["update_category"]);
                    }
                    if (!empty($_SESSION["SQL_ERROR"])) {
                        echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>you cant delete this category coz its has assets</span>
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
                                                <div class="row"> <!--first row contians 3 columns-->
                                                    <!-- category name  -->
                                                    <div class=" col-12 mb-2">
                                                        <div class="field">
                                                            <i class="fa-solid fa-layer-group"></i>
                                                            <input type="text" class="form-control" name="category_name" placeholder="catrgory name">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">cancel</button>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="submit" class="btn-add" name="ADD" value="ADD">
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
                    <!-- search  -->
                    <form action="#" method="post">
                        <div class="search-box">
                            <button type="submit" class="" value="search" name="submit">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                            <input type="text" placeholder="search ..." name="searching">
                        </div>
                    </form>
                </div>
            </div> <!--end card body-->
            <div class="table-responsive">
                <!--searchig table-->
                <?php
                // If the user submits a search request
                if (isset($_POST["submit"])) {
                    $searching = $_POST["searching"];
                    // Search for a category by ID or partial name match
                    $select_search = "SELECT * from category WHERE CATEGORY_ID = '$searching' OR C_NAME LIKE '%$searching%'";
                    $searching_result = mysqli_query($conn, $select_search);
                    $now_rows1 =  mysqli_num_rows($searching_result);
                    // If results are found
                    if ($now_rows1 > 0) {
                        // Display search results in a table
                        echo '
                                    <table>
                                    <thead>
                                        <tr>
                                            <th>category id</th>
                                            <th>category name</th>
                                            <th>assigned</th>
                                            <th>action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    ';
                        while ($row = mysqli_fetch_assoc($searching_result)) {
                            echo "
                                            <tr>
                                            <td>" . $row["CATEGORY_ID"] . "</td>
                                            <td>" . $row["C_NAME"] . "</td>
                                            <td>" . $row["ASSIGNED"] . "</td>
                                            <td><a href='update_category.php?id=" . $row['CATEGORY_ID'] . "' class='update' ><i class='fa-solid fa-pen-to-square'></a></td>
                                            <td><button title=" . $row['CATEGORY_ID'] . " data-id=" . $row['CATEGORY_ID'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></i></button></td>                                        </tr>
                                            ";
                        }

                        echo '
                                    </tbody>
                                    </table>';
                    } else {
                        // Display message when no result is found
                        echo "<p style='text-align: center; color: green'>No Result Found.</p>";
                    }
                }
                ?>
                </tbody>
                </table>
            </div> <!-- end search table  -->
        </div> <!-- end card  -->
    </div> <!-- end container  -->


    <div class="card m-2 p-4"><!--SECOND CARD-->
        <h3 class="title">Categories</h3>
        <div class="car-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>category id</th>
                            <th>category name</th>
                            <th>assigned</th>
                            <th> action </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all categories from the database, ordered by most recent first
                        $select = "SELECT * from category ";
                        $result = mysqli_query($conn, $select);
                        // Loop through each category and display its details
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "
                <tr>
                <td>" . $row["CATEGORY_ID"] . "</td>
                <td>" . strtoupper($row["C_NAME"]) . "</td>
                <td>" . $row["ASSIGNED"] . "</td>
                <td><a href='update_category.php?id=" . $row['CATEGORY_ID'] . "' class='update' ><i class='fa-solid fa-pen-to-square'></a></td>
                <td><button title=" . $row['CATEGORY_ID'] . " data-id=" . $row['CATEGORY_ID'] . " data-name=" . $row['C_NAME'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#deleteModal'><i class='fa-solid fa-trash'></i></i></button></td>
                </tr>
                ";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- delte Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="delete_category.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" id="hiddenInput" name="category_id">
                        <div id="deleteContent">
                            <div class="my-modal">
                                <h2>Delete Confirmation</h2>
                                <p>Are you sure you want to delete this item? This action cannot be undone.</p>
                                <div class="actions">
                                    <button type="button" class="cancel-btn" data-bs-dismiss="modal">CANCEL</button>
                                    <button type="submit" class="delete-btn" name="delete">YES !! delete it </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end modal  -->

    <!--link boostrap-javascript -->
    <script src="css/js/bootstrap.bundle.js"></script>
    <script src="jquery/jquery.min.js"></script>
    <script>
        setTimeout(() => {
            document.getElementById("alert").classList.add("hide");
        }, 10000);


        // Handle the click event for delete buttons
        let btnId = document.querySelectorAll(".btnId");
        btnId.forEach(btn => {
            btn.addEventListener("click", () => {
                console.log(btn.getAttribute("data-id"))
                // Set the ID value in the hidden input field from delete model for submission
                let hiddenInput = document.getElementById("hiddenInput");
                hiddenInput.value = btn.getAttribute("data-id");

            })
        })
    </script>
</body>

</html>