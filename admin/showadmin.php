<?php
$page_title="Admin";
  include "../layout/menu.php"
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <br>

    <!-- Main content -->
    <div class="content">

        <div class="container-fluid">
            <?php
                if(isset($_SESSION['admin'])){
                  echo $_SESSION['admin'];
                  unset($_SESSION['admin']);
                }
            ?>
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
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th style="text-align: center;">Action</th>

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
                                          $fname = $admin['fname'];
                                          $lname = $admin['lname'];
                                          
                                          echo "<tr>
                                            <td>$id</td>
                                            <td>$fname</td>
                                            <td>$lname</td>
                                            <td> <a href=\"editadmin.php?id=$id\" class=\"btn btn-warning \" > Edit </a> 
                                            <a href=\"editPass.php?id=$id\" class=\"btn btn-primary \"> Edit Password </a> 
                                            <input type='button'  class=\"btn btn-danger \" onclick='ConfirmDelete()' value='DELETE'></td>
                                            <script type=\"text/javascript\">
                                            function ConfirmDelete()
                                            {
                                                    if (confirm(\"Delete?\"))
                                                        location.href='deleteadmin.php?id=$id';
                                            }
                                        </script>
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