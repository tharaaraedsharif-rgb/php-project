<?php
    $page_title="Add Category";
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
                    <h3 class="card-title">Add Category</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" class="form-control" name="title" placeholder="Enter First Name">
                        </div>
                        <div class="form-group">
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
                                <input class="form-check-input" type="radio" value="yes" name="featured">
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="no" name="featured">
                                <label class="form-check-label">No</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-check-label">Active</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="yes" name="active">
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="no" name="active">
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
        $title = $_POST['title'];
        // $image = $_POST['image'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];
        if(isset($_FILES['image']) && $_FILES['image']['name'] !=""){
            $name=$_FILES['image']['name'];
            $tmpname=$_FILES['image']['tmp_name'];
            $ext = explode('.',$name);
            $ext = end($ext);
            $image_name = "../image/category/".$title.'.'.$ext;
            move_uploaded_file($tmpname,$image_name);
        }else{
            $image_name="../image/logo.jpg";
        }
        $sql = "INSERT INTO `categories`( `title`, `imagename`, `featured`, `active`) VALUES ('$title','$image_name','$featured','$active')";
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