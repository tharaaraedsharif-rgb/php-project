<?php
$page_title="Edit Category";
  include "../layout/menu.php";
  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="SELECT * FROM `categories` where id=$id;";
    $res= $conn->query($sql);
    $commentNum = mysqli_num_rows($res);

    if($res && $commentNum==1){
        $cat= $res->fetch_assoc();
        $title = $cat['title'];
        $image = $cat['imagename'];
        $oldfeatured = $cat['featured'];
        $oldactive = $cat['active'];
    }else{
        $_SESSION['category']= "<div class='alert alert-danger'>ID is wrong!</div>";
        header("location:showadmin.php");
    }
  }else{
    $_SESSION['category']= "<div class='alert alert-danger'>You should take ID!</div>";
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
                    <h3 class="card-title">Edit Category</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" class="form-control" name="title" value="<?php echo $title ; ?> " placeholder="Enter First Name">
                        </div>
                        <div class="form-group">
                        <label for="currentimage">Current image:</label>
                        <img src= "<?php echo $image; ?>" width="50px" alt="null"><br>
                            <label for="exampleInputFile">File input</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="exampleInputFile" name="image">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text">Upload</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-check-label">Featured</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="yes" name="featured" <?php if($oldfeatured == "yes"){ echo 'checked';}?> >
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="no" name="featured" <?php if($oldfeatured == "no"){ echo 'checked';}?> >
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-check-label">Active</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="yes" name="active" <?php if($oldactive == "yes"){ echo 'checked';}?>>
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="no" name="active" <?php if($oldactive == "no"){ echo 'checked';}?>>
                                <label class="form-check-label">No</label>
                            </div>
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
        $ntitle = $_POST['title'];
        $nfeatured = $_POST['featured'];
        $nactive = $_POST['active'];
        if(isset($_FILES['image']) && $_FILES['image']['name'] !=""){
            $name=$_FILES['image']['name'];
            $tmpname=$_FILES['image']['tmp_name'];
            $ext = explode('.',$name);
            $ext = end($ext);
            $nimage_name = "../image/category/".$title.'.'.$ext;
            move_uploaded_file($tmpname,$nimage_name);
        }else{
            $nimage_name="$image";
        }
        $sql = "UPDATE `categories` SET `title`='$ntitle',`imagename`='$nimage_name',`featured`='$nfeatured',`active`='$nactive' WHERE id=$id";
        $res = mysqli_query($conn,$sql);

        if($res){
            $_SESSION['category']= "<div class='alert alert-success'>Category is added succesfully!</div>";
            echo "<script> window.location.href='showcat.php';</script>";
        }else{
            $_SESSION['category']= "<div class='alert alert-danger'>Category is not added succesfully!</div>";
            echo "<script> window.location.href='showcat.php';</script>";
        }
    }

?>

</body>

</html>