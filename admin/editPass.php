<?php
$page_title="Edit Password";
  include "../layout/menu.php";
  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="select * from admins where id=$id;";
    $res= $conn->query($sql);
    $commentNum = mysqli_num_rows($res);

    if($res && $commentNum==1){
        $admin= $res->fetch_assoc();
        $oldpass = $admin['password'];
    }else{
        $_SESSION['admin']= "<div class='alert alert-danger'>ID is wrong!</div>";
        echo "<script> window.location.href='showadmin.php';</script>";
    }
  }else{
    $_SESSION['admin']= "<div class='alert alert-danger'>You should take ID!</div>";
    echo "<script> window.location.href='showadmin.php';</script>";
  }
  
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <br>
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <?php
                if(isset($_POST['submit'])){
                    $oldpassword = $_POST['oldpassword'];
                    $new_password= $_POST['new_password'];
                    $confirm_password= $_POST['confirm_password'];

                    if($oldpass == $oldpassword){
                        if($new_password == $confirm_password){
                            $new_password = md5($new_password);
                            $sql = "UPDATE `admins` SET `password`='$new_password' WHERE id = '$id';";
                            $res = mysqli_query($conn,$sql);

                            if($res){
                                $_SESSION['admin']= "<div class='alert alert-success'>Edit is succesfully!</div>";
                                echo "<script> window.location.href='showadmin.php';</script>";
                            }else{
                                $_SESSION['admin']= "<div class='alert alert-danger'>Edit is not succesfully!</div>";
                                echo "<script> window.location.href='showadmin.php';</script>";
                            }
                        }else{
                            echo "<div class='alert alert-danger'>password miss match!</div>";
                        }
                    }else{
                        echo "<div class='alert alert-danger'>Old password is not correcte!</div>";
                    }     
            }
            ?>
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Edit Password Admin</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="" method="post">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="exampleInputPassword1">Current Password</label>
                            <input type="password" class="form-control" name="oldpassword" placeholder="Password">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputPassword1">New Password</label>
                            <input type="password" class="form-control" name="new_password" placeholder="Password">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputPassword1">Confirm Password</label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="Password">
                        </div>

                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>

                    </div>

                </form>
            </div>


        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php
    include "../layout/footer.php";

    

?>

</body>

</html>