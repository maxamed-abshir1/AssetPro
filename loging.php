<?php
include("connection.php");
session_start();
if (isset($_POST["submit"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    if (empty($email) || empty($password)) {
        $error = "Please fill in all required fields";
    } else {
        $sql = "SELECT * from users where S_EMAIL = ? ";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $num_row = mysqli_num_rows($result);
            if ($num_row > 0) {
                $row = mysqli_fetch_assoc($result);
                if (password_verify($password, $row["S_PASSWORD"])) {
                    $_SESSION["USER_ID"] = $row["S_ID"];
                    $query = "SELECT users.S_ID, role.NAME FROM users JOIN role ON users.S_ROLE = role.ID WHERE users.S_ID = ?";
                    $stmt2 = mysqli_stmt_init($conn);
                    if (mysqli_stmt_prepare($stmt2, $query)) {
                        mysqli_stmt_bind_param($stmt2, "i", $row["S_ID"]);
                        mysqli_stmt_execute($stmt2);
                        $result2 = mysqli_stmt_get_result($stmt2);
                        $q_row = mysqli_fetch_assoc($result2);
                        if ($q_row["NAME"] == "admin") {
                            header("location:admin_dashbord.php");
                            exit();
                        } else if ($q_row["NAME"] == "staff") {
                            header("location:staff_dashboard.php");
                            exit();
                        }
                    } else {
                        $error = "incorrect password or email";
                    }
                } else {
                    $error = "incorrect password or email";
                }
            } else {
                $error = "user not found please try agian";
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
    <title>login page</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="icons/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- google font  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sansation:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #fff;
        }

        /* Card */
        .login-card {
            position: relative;
            width: 360px;
            background: hsl(0, 0%, 100%);
            padding: 60px 36px 36px;
            border-radius: 16px;
            transition:all ease-in-out 0.3s;
            box-shadow:
                0 8px 20px hsl(0, 0%, 0%, 0.12),
                0 2px 6px hsl(0, 0%, 0%, 0.08);
        }
        /* Avatar */
        .avatar {
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            background: hsl(0, 0%, 95%);
            box-shadow:
                0 8px 20px hsl(0, 0%, 0%, 0.12),
                0 2px 6px hsl(0, 0%, 0%, 0.08);
        }

        .avatar img {
            width: 100%;
            height: 100%;
        }

        /* header */
        .header {
            width: 100%;
            text-align: center;
            border-bottom: hsl(0, 0%, 10%);
            margin-bottom: 50px;
        }

        .title {
            margin: 0;
            font-size: 35px;
            font-weight: bold;
            color: hsl(250, 80%, 40%);
            font-family: "Sansation", sans-serif;
        }

        .subTitle {
            font-size: 18px;
            color: hsl(0, 0%, 25%);
            margin-bottom: 5px;
            font-family: "Sansation", sans-serif;
        }

        /* Fields */
        .field {
            position: relative;
            margin-bottom: 18px;
        }

        .field i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: hsl(250, 80%, 40%);
        }
        .field input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border-radius: 8px;
            border: 1px solid hsl(250, 50%, 40%);
            outline: none;
            font-size: 14px;
        }

        .field input:focus {
            border-color: hsl(210, 80%, 55%);
            box-shadow: 0 0 0 2px hsl(210, 80%, 55%, 0.25);
        }

        .field input::placeholder {
            color: hsl(0, 0%, 60%);
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 12px;
            border: solid 1px hsl(250, 80%, 40%);
            border-radius: 8px;
            background-color: hsl(250, 80%, 90%);
            color: hsl(250, 80%, 40%);
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            font-family: "Sansation" , sans-serif;
        }

        .btn:hover {
            background: hsl(250, 80%, 85%);
        }

        /* alerts  */
        .dan-alert {
            display: flex;
            align-items: center;
            margin-top: -10px;
            margin-bottom: 20px;
            gap: 12px;
            padding: 8px 14px;
            background-color: hsl(0, 80%, 90%);
            color: hsl(0, 100%, 40%);
            border: solid 1px hsl(0, 100%, 40%);
            border-radius: 10px;
            animation: slideIn 0.4s ease;
            font-family: "Sansation" , sans-serif;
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
                transform: translatex(1);
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <!-- login image  -->
        <div class='avatar'>
            <img src='img/citycot.jpg'>
        </div>
        <!-- login header  -->
        <div class="header">
            <div class="title">welcome back</div>
            <div class="subTitle">log in to continue</div>
        </div>
        <!-- login form  -->
        <form action="#" method="post">
            <?php
            if (!empty($error)) {
                echo '<div class="dan-alert" id="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>' . $error . '</span>
                    </div>';
            }
            ?>
            <!-- email field  -->
            <div class="field">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder='enter your email'>
            </div>
            <!-- password field  -->
            <div class="field">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder='enter  password'>
                <i class="fa-solid fa-lock eye"></i>
            </div>
            <!-- sin in button  -->
            <button type="submit" class="btn" style="width: 100%;" name="submit">
                <i class="fa-solid fa-right-to-bracket me-2"></i>
                login
            </button>
        </form>
    </div>

    <script src="css/js/bootstrap.bundle.js"></script>
</body>

</html>