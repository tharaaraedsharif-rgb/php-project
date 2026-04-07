<?php
$page_title="Category";
  include "../layout/menu.php"
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <br>

    <!-- Main content -->
    <div class="content">

        <div class="container-fluid">
            <?php
                if(isset($_SESSION['category'])){
                  echo $_SESSION['category'];
                  unset($_SESSION['category']);
                }
            ?>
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
                                        <th>Action</th>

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
                                            <td> <a href=\"editcat.php?id=$id\" class=\"btn btn-warning \" > Edit </a> 

                                            <input type='button'  class=\"btn btn-danger \" onclick='ConfirmDelete()' value='DELETE'></td>
                                            <script type=\"text/javascript\">
                                            function ConfirmDelete()
                                            {
                                                    if (confirm(\"Delete?\"))
                                                        location.href='deletecat.php?id=$id';
                                            }
                                        </script>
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


        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->




<?php
  include "../layout/footer.php"
?>

</body>

</html>