<?php
   include "layout_user/header.php";

   if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="SELECT * FROM `categories` where id=$id;";
    $res= $conn->query($sql);
    $commentNum = mysqli_num_rows($res);

    if($res && $commentNum>0){
        while($category= $res->fetch_assoc()){
            $title = $category['title'];
                                          
        }
    }
   

   
  }else{
    $_SESSION['flowers']= "<div class='alert alert-danger'>You should take ID!</div>";
    header("location:index.php");
  }



?>


    <section>
        <div id="main_slider" class="carousel slide banner-main" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#main_slider" data-slide-to="0" class="active"></li>
                <li data-target="#main_slider" data-slide-to="1"></li>
                <li data-target="#main_slider" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="container">
                        <div class="row marginii">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="carousel-caption ">
                                    <h1>Welcome To The <strong class="color">Nutrients Plants</strong></h1>
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum is
                                        that it has a more-or-less normal distribution of letters, as opposed to using
                                    </p>
                                    <a class="btn btn-lg btn-primary" href="index.php#about" role="button">About</a>
                                    <a class="btn btn-lg btn-primary" href="#contact" role="button">Contact US</a>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="img-box">
                                    <figure><img src="images/gyufyufyu.png" alt="img" /></figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="container">
                        <div class="row marginii">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="carousel-caption ">
                                    <h1>Welcome To The <strong class="color">Nutrients Plants</strong></h1>
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum is
                                        that it has a more-or-less normal distribution of letters, as opposed to using
                                    </p>
                                    <a class="btn btn-lg btn-primary" href="#" role="button">About</a>
                                    <a class="btn btn-lg btn-primary" href="#" role="button">Contact US</a>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="img-box ">
                                    <figure><img src="images/gyufyufyu.png" alt="img" /></figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="container">
                        <div class="row marginii">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="carousel-caption ">
                                    <h1>Welcome To The <strong class="color">Nutrients Plants</strong></h1>
                                    <p>It is a long established fact that a reader will be distracted by the readable
                                        content of a page when looking at its layout. The point of using Lorem Ipsum is
                                        that it has a more-or-less normal distribution of letters, as opposed to using
                                    </p>
                                    <a class="btn btn-lg btn-primary" href="#" role="button">About</a>
                                    <a class="btn btn-lg btn-primary" href="#" role="button">Contact US</a>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <div class="img-box">
                                    <figure><img src="images/gyufyufyu.png" alt="img" /></figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="prev">
                <i class='fa fa-angle-left'></i></a>
            <a class="carousel-control-next" href="#main_slider" role="button" data-slide="next">
                <i class='fa fa-angle-right'></i>
            </a>
        </div>
    </section>
    <!-- plant -->

    <div id="gallery" class="Gallery">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2><?php echo "Rose ".$title ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid margin-r-l">
            <div class="row">

                <?php

                            $sql="SELECT * FROM `flowers` where cat_id=$id;";
                            $res= $conn->query($sql);
                            $commentNum = mysqli_num_rows($res);
                            if($res && $commentNum>0){
                                while($category= $res->fetch_assoc()){
                                $image = $category['image'];
                                $cat_id = $category['cat_id'];
                                $description = $category['description'];
                                
                                echo "
                                <div class=\"col-xl-3 col-lg-3 col-md-3 col-sm-12 thumb\">
                                    <div class=\"Gallery-box\">
                                            <figure>
                                                <a href=\"$image\" class=\"fancybox\" rel=\"ligthbox\">
                                                    <img style=\"height:300px\" src=\"$image\" class=\"zoom img-fluid \" alt=\"n\">
                                                </a>
                                                <span class=\"hoverle\">
                                                    <a href=\"$image\" class=\"fancybox\" rel=\"ligthbox\">View</a>
                                                </span>
                                            </figure>
                                    </div>
                                </div>
                                
                                ";
                                }
                            }
                        ?>


            </div>
        </div>
    </div>


    </div>
    </div>
    </div>



    <!-- end plant -->

    <!-- end about -->
    <!--Gallery -->

    <!-- end Gallery -->

    <?php
         include "layout_user/footer.php";
      ?>

</body>

</html>