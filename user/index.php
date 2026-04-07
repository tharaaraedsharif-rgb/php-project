<?php
   include "layout_user/header.php";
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
                                    <a class="btn btn-lg btn-primary" href="#about" role="button">About</a>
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
    <div id="plant" class="plants">
        <div class="container">
            <div class="row">
                <div class="col-md-12 ">
                    <div class="titlepage">
                        <h2>Categories</h2>
                        <span>looking at its layout. The point of using Lorem Ipsumletters, as opposed to usingl</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <?php 
                     $sql="SELECT * FROM `categories` where featured='yes' and active='yes' limit 3 ;";
                     $res= $conn->query($sql);
                     $commentNum = mysqli_num_rows($res);

                     if($res && $commentNum>0){
                        while($category= $res->fetch_assoc()){
                           $id=$category['id'];
                           $title = $category['title'];
                           $imagename = $category['imagename'];

                           echo "
                           <div class=\"col-xl-4 col-lg-4 col-md-6 col-sm-12\">
                           <div class=\"plants-box\" style=\"height:300px\">
                                 <figure>
                                    <a href=\"category.php?id=$id\">
                                    <img  style=\"height:250px\" src=\"$imagename\" alt=\"img\" />
                                    </a>
                                 </figure>
                                 <h3> $title</h3>
                              
                                 
                    
                                 
                           </div>
                        </div>";

                        }
                     }
               ?>

            </div>
        </div>
    </div>



    <!-- end plant -->
    <!-- about -->
    <div id="about" class="about">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="about-box">
                            <h2>
                                <?php
                                 $sql="SELECT * FROM `flowers`;";
                                 $res= $conn->query($sql);
                                 $commentNum = mysqli_num_rows($res);
                                 echo $commentNum;
                              ?>
                            </h2>
                            <div class="white-bg">
                                <span>Flowers</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="about-box">
                            <h2>
                                <?php
                                 $sql="SELECT * FROM `categories`;";
                                 $res= $conn->query($sql);
                                 $commentNum = mysqli_num_rows($res);
                                 echo $commentNum;
                              ?>
                            </h2>
                            <div class="white-bg">
                                <span>Categories</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="about-box">
                            <h2><?php
                                 $sql="SELECT * FROM `user`;";
                                 $res= $conn->query($sql);
                                 $commentNum = mysqli_num_rows($res);
                                 echo $commentNum;
                              ?></h2>
                            <div class="white-bg">
                                <span>Users</span>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                    <div class="about-box">
                        <div class="titlepage">
                            <h2>About US</h2>
                            <span>It is a long established fact that a reader will be distracted by the readable content
                                of a page when looking at its layout. The point of using Lorem Ipsum is that it has a
                                more-or-less normal distribution of letters, as opposed to using 'Content here, content
                                here', making it look like readable English. Many desktop publishing packages and It is
                                a long established fact that a reader will be distracted by the readable content of a
                                page when looking at its layout. The point of using Lorem Ipsum is that it has a
                                more-or-less normal distribution of letters, as opposed to using 'Content here, content
                                here', making it look like readable English. Many desktop publishing packages and web
                                pageweb page</span>
                            <div class="read-more">
                                <a href="#">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end about -->
    <!--Gallery -->


    <div id="gallery" class="Gallery">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2>Our Gallery </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid margin-r-l">
            <div class="row">


                <?php

                            $sql="SELECT * FROM `flowers` limit 12;";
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
                                                    <img  style=\"height:300px\" src=\"$image\" class=\"zoom img-fluid \" alt=\"n\">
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
    <!-- end Gallery -->
    
    <?php
         include "layout_user/footer.php";
      ?>
</body>

</html>