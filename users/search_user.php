<?php 
include("../connection.php");
session_start();
if(empty($_SESSION["USER_ID"])){  // cheking in user ka u loging so sameyey intusan page kan iman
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
        body{
            background-color: #f4f6f9;
        }
        .card{
            background: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border: none;
        }
        .my-btn{
            background-color: #123;
            border: none;
            color: white;
            border-radius: 5px 5px 5px 5px;
            border-radius: 20px ;
        }
        .nunito{
            font-family: "nunito";
        }
        .winky{
            font-family: "winky sans";
            font-weight: 400;
        }
        .my-search{
            border: none;
            width: 90%;
            padding-left: 1.4rem;
            font-size: 20px;
            border-radius: 20px ;
            box-shadow: 0px 0px 1px 0.1px black;
            outline: none;
            font-family: "winky sans";
        }
        th{
            text-wrap: nowrap;
        }
        @media(max-width:700px){
        .my-search{
            width: 80%;
        }
        .card{
            margin: 0;
        }
        }
        @media(max-width:500px){
        .my-search{
            width: 60%;
        }
     }
     .search-container {
      display: flex;
      align-items: center;
      width: 100%;
      border-radius: 25px;
      border: 1px solid #ccc;
      padding-right:5px;
      gap: 5px;
    }

    .search-container input {
      width: 100%;
      padding: 8px 100px 8px 16px;
      font-size: 16px;
      outline: none;
      transition: 0.3s ease;
      border: none;
      border-radius: 25px;
      background: none;
    }
    .search-container i {
      font-size: 20px;
      transform: translateX(10px);
    }

    .search-container button {
      color: #9b9b9b;
      border: none;
      border-radius: 20px;
      padding: 8px 16px;
      cursor: pointer;
      font-size: 14px;
      background-color: transparent;
    }
    </style>
</head>
<body>
<!-- <div class="contianer"></div> -->
<div class="alert alert-dark m-2 alert-dismissible fade show" role="alert">
  <strong>Find Users!</strong> <br>This page allows you to search for users using their names, emails, or other related information. It can be used to find users in the system with various search options .
  <button type="button" class="btn-close " data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<div class="card m-2 border-0"> <!--card-->
    <div class="card-body"> <!--c-body-->
        <div> <!--search-->
            <form action="#" method="post">
                <div class="search-container mb-3">
                    <input type="text"  placeholder="search user ..." name="search_user">
                    <button type="submit" value="search" name="searching">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
        
                        <?php
                        if(isset($_POST["searching"])){   // suerka marki u search sameyo iyo tableka ay xogta kaso muqan lahey

                            $search_user = $_POST["search_user"];
                            $sql_select = "SELECT users.S_ID , users.S_NAME ,users.S_EMAIL ,users.S_ROLE , users.S_IMAGE , role.NAME FROM users 
                                    JOIN role on users.S_ROLE = role.ID where S_NAME LIKE '%$search_user%' OR S_ID = '$search_user' OR S_EMAIL LIKE '%$search_user%'  OR role.NAME LIKE '%$search_user%' " ;
                            $search_result = mysqli_query($conn , $sql_select) ;
                            $num_row = mysqli_num_rows($search_result);
                            if($num_row > 0){
                                echo '
                                    <div class="table-responsive"> <!--search table-->
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>user id</th>
                                                <th>user name</th>
                                                <th>user email</th>
                                                <th>user role</th>
                                                <th>Photo</th>
                                                <th>action</th>
                                            </tr> 
                                        </thead>
                                        <tbody>
                                ';
                                    while($row = mysqli_fetch_assoc($search_result)){
                                        echo "
                                        <tr> 
                                        <td>".$row["S_ID"]."</td>
                                        <td>".$row["S_NAME"]."</td>
                                        <td>".$row["S_EMAIL"]."</td>
                                        <td>".$row["NAME"]."</td>
                                        <td><img src='../uploud_images/".$row['S_IMAGE']."' style='width:70px; height:50px; border-radius:50%'></td>
                                        <td>
                                            <a href='../update_user.php?id=".$row['S_ID']."' class='btn btn-info mt-3'><i class='fa-solid fa-pen-to-square'></i></a>
                                            <button title=".$row['S_ID']." data-id=".$row['S_ID']." class='btn btn-warning mt-3 btnId' data-bs-toggle='modal' data-bs-target='#exampleModal'><i class='fa-solid fa-trash'></i></i></button> 
                                        </td>
                                        </tr>
                                        ";
                        }
                        echo '
                        </tbody>
                        </table>';
                    } else{
                        echo "<p style='text-align: center; color: green'>No Result Found.</p>";
                    }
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
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">DELETE </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="../delete_user.php" method="post">
          <div class="modal-body">
            <input type="hidden"  id="hiddenInput" name="user_id">
            <span id="showId"  ></span>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
            <button type="submit" class="btn btn-primary" name="delete">YES !! delete it </button>
          </div>
      </form>
    </div>
  </div>
</div>
<!-- modal  -->
<script src="../css/js/bootstrap.bundle.js"></script>   
<script>
    let btnId = document.querySelectorAll(".btnId");
          
    btnId.forEach(btn => {
        btn.addEventListener("click", ()=> {
            console.log(btn.getAttribute("data-id"))
            let showId = document.getElementById("showId");   
            showId.innerHTML = "do you want delete the user has this ID = "+btn.getAttribute("data-id");
            let hiddenInput = document.getElementById("hiddenInput"); 
            hiddenInput.value = btn.getAttribute("data-id");

        })
    })
    

</script>
</body>
</html>