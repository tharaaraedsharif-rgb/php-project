<?php
  include "../config/constents.php";
  include "../config/check_login.php";
?>
<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?></title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">




</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="index3.html" class="brand-link">
                <img src="../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
                    style="opacity: .8">
                <span class="brand-text font-weight-light">AdminLTE 3</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">
                            <?php 
                                $user= $_SESSION['login']; 

                                $sqll = "select * from admins where username='$user' ";
		                            $res = mysqli_query($conn,$sqll);
                                $commentNum = mysqli_num_rows($res);

                                if($res && $commentNum>0){
                                  while($admin= $res->fetch_assoc()){
                                    $fname = $admin['fname'];
                                    $lname = $admin['lname'];

                                    echo $fname.' '.$lname;
                                  }
                                }
                             ?>
                        </a>
                    </div>
                </div>



                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                        <li class="nav-item">
                            <a href="dash.php" class="nav-link">
                                <p>
                                  Dashboard
                                </p>
                            </a>

                        </li>
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link">

                                <p>
                                    Admin
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../admin/addadmin.php" name="addadmin" class="nav-link ">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add Admin</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../admin/showadmin.php" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Show Admin</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link ">

                                <p>
                                    Category
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../admin/addcat.php" name="addadmin" class="nav-link ">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add Category</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../admin/showcat.php" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Show Categories</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link ">

                                <p>
                                    Flowers
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="../admin/addflower.php" name="addadmin" class="nav-link ">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add Flower</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="../admin/showflower.php" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Show Flowers</p>
                                    </a>
                                </li>
                            </ul>
                        </li>


                        <li class="nav-item">
                            <a href="logout.php" class="nav-link">
                                <p>
                                    Logout
                                </p>
                            </a>

                        </li>

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>