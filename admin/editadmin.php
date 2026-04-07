<?php
$page_title="Edit Admin";
  include "../layout/menu.php";
  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="select * from admins where id=$id;";
    $res= $conn->query($sql);
    $commentNum = mysqli_num_rows($res);

    if($res && $commentNum==1){
        $admin= $res->fetch_assoc();
        $fname = $admin['fname'];
        $lname = $admin['lname'];
    }else{
        $_SESSION['admin']= "<div class='alert alert-danger'>ID is wrong!</div>";
        header("location:showadmin.php");
    }
  }else{
    $_SESSION['admin']= "<div class='alert alert-danger'>You should take ID!</div>";
    header("location:showadmin.php");
  }
 
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <br>
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Edit Admin</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="" method="post">
                    <div class="card-body">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="fname" value="<?php echo $fname ?>"  placeholder="Enter First Name">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="lname" value="<?php echo $lname ?>" placeholder="Enter Last Name">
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

    if(isset($_POST['submit'])){
        $fn_name = $_POST['fname'];
        $ln_name = $_POST['lname'];
        

        $sql = "UPDATE `admins` SET `fname`='$fn_name',`lname`='$ln_name' WHERE id = '$id';";
        $res = mysqli_query($conn,$sql);

        if($res){
            $_SESSION['admin']= "<div class='alert alert-success'>Edit is succesfully!</div>";
            echo "<script> window.location.href='showadmin.php';</script>";
        }else{
            $_SESSION['admin']= "<div class='alert alert-danger'>Edit is not succesfully!</div>";
            echo "<script> window.location.href='showadmin.php';</script>";
        }
    }

?>

</body>

</html>