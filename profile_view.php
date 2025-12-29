<?php 
session_start();
if(empty($_SESSION["USER_ID"])){
    session_destroy();
    header("location:loging.php");
}
include("connection.php");
if(empty($_SESSION["USER_ID"])){
    session_destroy();
    header("location:loging.php");
}

    $user_id = $_SESSION["USER_ID"];
    $select = "SELECT users.S_ID , users.S_NAME ,users.S_EMAIL ,users.S_ROLE , users.S_IMAGE , role.NAME FROM users 
    JOIN role on users.S_ROLE = role.ID  where S_ID = ?";
    $stmt = mysqli_stmt_init($conn);
    if(mysqli_stmt_prepare($stmt , $select)){
        mysqli_stmt_bind_param($stmt , "i" , $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
    }
    
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>profile view</title>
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

        @media(max-width:800px) {
            .cont {
                width: 90%;
            }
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

        /* Fade out */
        .hide {
            animation: fadeOut 0.5s ease forwards;
        }

    </style>
</head>
<body>
    <div class="cont">
        <div class="header">
                <span class="title">Your Info</span>
            <div class="img">
                <img src="uploud_images/<?php echo $row['S_IMAGE']?>" alt="">
            </div>
            <?php 
            if(!empty($_SESSION["updated_profile"])){
                echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> Your profile information has been updated.</span>
                    </div>';
                    unset($_SESSION["updated_profile"]);
            }
            if(!empty($_SESSION["changed_password"])){
                echo '<div class="suc-alert" id="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span> Your password has been changed. </span>
                    </div>';
                    unset($_SESSION["changed_password"]);
            }
            ?>
        </div>
        <div class="row mt-3">
            <!-- id  -->
            <div class="col-6">
                <div class="field">
                    <i class="fa-solid fa-hashtag"></i>
                    <input type="number" class="form-control" value="<?php echo $row['S_ID']?>" disabled>
                </div>
            </div>
            <!-- name  -->
            <div class="col-md-6">
                <div class="field">
                    <i class="fa-solid fa-user-plus"></i>
                    <input type="text" class="form-control" value="<?php echo $row['S_NAME']?>" disabled>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- email  -->
             <div class="col-md-6">
                 <div class="field">
                     <i class="fa-solid fa-envelope"></i>
                     <input type="text" class="form-control" value="<?php echo $row['S_EMAIL']?>" disabled>
                 </div>
             </div>
            <!-- role  -->
            <div class="col-md-6">
                <div class="field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="text" class="form-control" value="<?php echo $row['NAME']?>" disabled>
                </div>
            </div>
        </div>
        <div class="row">
            <!--edit page -->
            <div class="col-md-12">
                <a href="update_profile.php" class="btn-update" style="width: 100%; display:block; text-align:center; ">EDIT</a>
            </div>
        </div>
    </div>
<script src="css/js/bootstrap.bundle.js"></script>    
</body>
</html>