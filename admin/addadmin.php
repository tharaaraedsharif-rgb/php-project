
<?php
$page_title="Add Admin";
  include "../layout/menu.php";
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<br>
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Add Admin</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="" method="post">
                    <div class="card-body">
                    <div class="form-group">
                            <label>User Name</label>
                            <input type="text" class="form-control" name="username" placeholder="Enter First Name">
                        </div>
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="fname" placeholder="Enter First Name">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="lname" placeholder="Enter Last Name">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Password">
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
        $username= $_POST['username'];
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $password = md5($_POST['password']);

        $sql = "INSERT INTO `admins`(`username`,`fname`, `lname`, `password`) VALUES ('$username','$fname','$lname','$password')";
        $res = mysqli_query($conn,$sql);

        if($res){
            $_SESSION['admin']= "<div class='alert alert-success'>Admin is added succesfully!</div>";
            echo "<script> window.location.href='showadmin.php';</script>";
        }else{
            $_SESSION['admin']= "<div class='alert alert-danger'>Admin is not added succesfully!</div>";
            echo "<script> window.location.href='showadmin.php';</script>";
        }
    }

?>

</body>

</html>