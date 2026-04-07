<?php
$page_title="Dashboard";
include "../layout/menu.php"
?>
<div  class="content-wrapper">
    <section class="content">
        <div  class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div  class="row">
                <div style="margin-top: 30px;"  class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?php
                        $sql="SELECT * FROM `categories`;";
                        $res= $conn->query($sql);
                        $commentNum = mysqli_num_rows($res);
                        echo $commentNum;
                        ?></h3>

                        <p>Categories</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <a href="showcat.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div style="margin-top: 30px;" class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?php
                        $sql="SELECT * FROM `admins`;";
                        $res= $conn->query($sql);
                        $commentNum = mysqli_num_rows($res);
                        echo $commentNum;
                        ?></h3>

                        <p>Admins</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <a href="showadmin.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div style="margin-top: 30px;"  class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?php
                        $sql="SELECT * FROM `flowers`;";
                        $res= $conn->query($sql);
                        $commentNum = mysqli_num_rows($res);
                        echo $commentNum;
                        ?></h3>

                        <p>Flowers</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="showflower.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                
            </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Admins</h2>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="table_search" class="form-control float-right"
                                        placeholder="Search">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>username</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                      $sql="select * from admins;";
                                      $res= $conn->query($sql);
                                      $commentNum = mysqli_num_rows($res);

                                      if($res && $commentNum>0){
                                        while($admin= $res->fetch_assoc()){
                                          $id=$admin['id'];
                                          $username=$admin['username'];
                                          $fname = $admin['fname'];
                                          $lname = $admin['lname'];
                                          
                                          echo "<tr>
                                            <td>$id</td>
                                            <td>$username</td>
                                            <td>$fname</td>
                                            <td>$lname</td>
                                           
                                          </tr>";
                                        }
                                      }else{
                                        echo "No Admins!";
                                      }
                                      

                                      
                                  ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Categories</h2>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="table_search" class="form-control float-right"
                                        placeholder="Search">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Featured</th>
                                        <th>Active</th>
                                        

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                      $sql="SELECT * FROM `categories`;";
                                      $res= $conn->query($sql);
                                      $commentNum = mysqli_num_rows($res);

                                      if($res && $commentNum>0){
                                        while($category= $res->fetch_assoc()){
                                          $id=$category['id'];
                                          $title = $category['title'];
                                          $imagename = $category['imagename'];
                                          $featured = $category['featured'];
                                          $active = $category['active'];
                                          
                                          echo "<tr>
                                            <td>$id</td>
                                            <td>$title</td>
                                            <td><img src='$imagename' width='50px' ></td>
                                            <td>$featured</td>
                                            <td>$active</td>
                                            
                                          </tr>";
                                        }
                                      }else{
                                        echo "No Categories!";
                                      }
                                      

                                      
                                  ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>

<?php

  include "../layout/footer.php";
?>

</body>

</html>