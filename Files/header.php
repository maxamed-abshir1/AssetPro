<?php
include("connection.php");
// ini_set('session.cookie_lifetime', 0);
session_start();
if(empty($_SESSION["USER_ID"])){
    session_destroy();
    header("location:loging.php");
}
$user_id = $_SESSION["USER_ID"]; 
$select = "SELECT * from users where S_ID = ?";  
$stmt = mysqli_stmt_init($conn);
if(mysqli_stmt_prepare($stmt , $select)){
    mysqli_stmt_bind_param($stmt , "i" , $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
}
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Asset Admin Panel</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"
    />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
      integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg="
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI="
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="css/adminlte.css" />
 
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="icons/all.min.css">   <!--icons local file-->
    <link rel="stylesheet" href="icons/fontawesome.min.css"> 
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="home.php" class="nav-link" target="iframe">Home</a></li>
          </ul>
          <!--end::Start Navbar Links-->
          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Navbar Search-->
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <!--end::Navbar Search-->
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="uploud_images/<?php echo $row['S_IMAGE'] ?>"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline"><?php echo $row["S_NAME"] ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end  ">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="uploud_images/<?php echo $row['S_IMAGE'] ?>"
                    class="user-image rounded-circle shadow"
                    alt="User Image"
                  />
                  <p>
                    <?php echo $row["S_NAME"]?>
                  </p>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="profile_view.php" class="btn btn-default " target="iframe">Profile</a>
                  <a href="logout.php" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" >
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand" >
          <!--begin::Brand Link-->
          <a href="#" class="brand-link" >
            <!--begin::Brand Image-->
            <img
              src="img/citycot.jpg"
              alt=" Logo"
              class="brand-image opacity-75 shadow"
              style="border-radius: 5px;"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Asset Admin Panel</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="menu"
              data-accordion="false"
              
            >
              <li class="nav-item menu-open" >
                <a href="home.php" class="nav-link active" target="iframe">
                    <i class="nav-icon fa-solid fa-house"></i>
                  <p>
                    Overview
                  </p>
                </a>
                
              </li>
              <li class="nav-item">
                <a href="asset.php" class="nav-link" target="iframe">
                  <i class="nav-icon fa-solid fa-cart-shopping"></i>
                  <p>Manage Assets</p>
                </a>
              </li>
              <li class="nav-item ">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa-solid fa-user-plus"></i>
                  <p>
                   User Management
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="users/add_new_user.php" class="nav-link" target="iframe">
                      <i class="nav-icon fa-solid fa-plus"></i>
                      <p>Create User</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="users/view_all_users.php" class="nav-link" target="iframe">
                      <i class="nav-icon fa-solid fa-eye"></i>
                      <p>See All Users </p>
                    </a>
                  </li>
                </ul>
              </li>
              
              <li class="nav-item ">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa-solid fa-layer-group"></i>
                  <p>
                   Categories
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="categories.php" class="nav-link" target="iframe">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>system categoreis</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item menu-open">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-table"></i>
                  <p>
                      Data Tables
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="report.php" class="nav-link" target="iframe">
                      <i class="nav-icon fa-solid fa-pencil"></i>
                      <p>Report</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="location.php" class="nav-link" target="iframe">
                      <i class="nav-icon fa-solid fa-location-dot"></i>
                      <p>location</p>
                    </a>
                  </li>
                  
                </ul>
              </li>
              <li class="nav-item menu-open" >
                <a href="#" class="nav-link">
                  <i class="nav-icon fa-solid fa-gear"></i>
                  <p>
                    Settings 
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="profile_view.php" class="nav-link" target="iframe">
                      <i class="nav-icon fa-regular fa-user"></i>
                      <p>Profile</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                      <i class=" nav-icon fa-solid fa-right-from-bracket"></i>
                      <p> logout </p>
                    </a>
                  </li>
                </ul>
              </li>
              
          </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
