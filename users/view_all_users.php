<?php
include("../connection.php");
session_start();
if (empty($_SESSION["USER_ID"])) {  // cheking in user ka u loging so sameyey intusan page kan iman
    session_destroy();
    header("location:../loging.php");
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
            font-family: Arial,
                sans-serif;
        }

        body {
            background-color: #f4f6f9;
        }

        .card {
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

        /* alerts  */
        .suc-alert {
            z-index: 99;
            position: absolute;
            top: 10%;
            right: 4%;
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
            top: 5%;
            right: 3%;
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
                transform: translatex(20px);
            }
        }
    </style>
</head>

<body>
    <?php
    if (!empty($_SESSION["delete_user"])) {
        echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span> User has been deleted successfully. </span>
                    </div>';
        unset($_SESSION["delete_user"]);
    }

    if (!empty($_SESSION["update_user"])) {
        echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>User details have been updated successfully</span>
                    </div>';
        unset($_SESSION["update_user"]);
    }
    if (!empty($_SESSION["Added_user"])) {
        echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>User has been added successfully.</span>
                    </div>';
        unset($_SESSION["Added_user"]);
    }
    ?>
    <div class="card m-3 p-5"> <!--second card-->
        <h2 class="title">Registered system users</h2>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>USER NAME</th>
                            <th>EMAIL</th>
                            <th>ROLE</th>
                            <th>PHOTO</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // table ka so celinaya dhamaan xogta database ka users 
                        $select_all = "SELECT users.S_ID , users.S_NAME ,users.S_EMAIL ,users.S_ROLE , users.S_IMAGE , role.NAME FROM users 
                                    JOIN role on users.S_ROLE = role.ID ORDER BY S_ID DESC";
                        $resul_selectAll = mysqli_query($conn, $select_all);
                        while ($row = mysqli_fetch_assoc($resul_selectAll)) {
                            echo "
                        <tr>
                            <td>" . $row["S_ID"] . "</td>
                            <td>" . strtolower($row["S_NAME"]) . "</td>
                            <td>" . $row["S_EMAIL"] . "</td>
                            <td>" . strtoupper($row["NAME"]) . "</td>
                            <td><img src='../uploud_images/" . $row['S_IMAGE'] . "' style='width:40px; height:40px; border-radius:50%'></td>
                            <td>
                                <a href='../update_user.php?id=" . $row['S_ID'] . "' class='update mt-3'><i class='fa-solid fa-pen-to-square'></i></a>
                            </td>
                            <td>
                                <button title=" . $row['S_ID'] . " data-id=" . $row['S_ID'] . " data-name=" . $row['S_NAME'] . " class='delete btnId' data-bs-toggle='modal' data-bs-target='#exampleModal'><i class='fa-solid fa-trash'></i></i></button> 
                            </td>
                        </tr>";
                        }
                        ?>

                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- Modal kan waxu furmaa marki userka click siyo button delete-->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="../delete_user.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" id="hiddenInput" name="user_id">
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
                </form>
            </div>
        </div>
    </div>
    <!-- modal  -->
    <script src="../css/js/bootstrap.bundle.js"></script>
    <script>
        setTimeout(() => {
            document.getElementById("alert").classList.add("hide");
        }, 3000);

        let btnId = document.querySelectorAll(".btnId");
        btnId.forEach(btn => {
            btn.addEventListener("click", () => {
                console.log(btn.getAttribute("data-id"))
                let id = btn.getAttribute("data-id");
                let name = btn.getAttribute("data-name");
                let hiddenInput = document.getElementById("hiddenInput");
                hiddenInput.value = btn.getAttribute("data-id");

            })
        })
    </script>
</body>

</html>