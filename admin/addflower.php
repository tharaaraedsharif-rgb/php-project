<?php
$page_title="Add Flower";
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
                    <h3 class="card-title">Add Flower</h3>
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
                        <label>Category </label>
                        <select class="custom-select" name="catego">
                            <?php
                                $sql="SELECT * FROM `categories`;";
                                $res= $conn->query($sql);
                                $commentNum = mysqli_num_rows($res);

                                if($res && $commentNum>0){
                                    while($category= $res->fetch_assoc()){
                                        $title =  $category['title'];
                                        $catid = $category['id'];
                                        echo "<option value=\"$catid\" > $title</option>";
                                    }
                                }else{
                                    echo "<option value='0'> No Categories </option>";
                                }
                            ?>
                          
                          
                        </select>
                      </div>
                      <!-- textarea -->
                      <div class="form-group">
                        <label>Textarea</label>
                        <textarea class="form-control" rows="3" placeholder="Enter ..." name="description"></textarea>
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
        $cat_id = $_POST['catego'];
        $des= $_POST['description'];

        if(isset($_FILES['image']) && $_FILES['image']['name'] !=""){
            $name=$_FILES['image']['name'];
            $tmpname=$_FILES['image']['tmp_name'];
            $ext = explode('.',$name);
            $ext = end($ext);
            $image_name = "../image/flower/".$title.'.'.$ext;
            move_uploaded_file($tmpname,$image_name);
        }else{
            $image_name="../image/logo.jpg";
        }
        $sql = "INSERT INTO `flowers`(`title`, `image`, `cat_id`, `description`) VALUES ('$title','$image_name','$cat_id','$des')";
        $res = mysqli_query($conn,$sql);

        if($res){
            $_SESSION['flowers']= "<div class='alert alert-success'>Flower is added succesfully!</div>";
            echo "<script> window.location.href='showflower.php';</script>";
        }else{
            $_SESSION['flowers']= "<div class='alert alert-danger'>Flower is not added succesfully!</div>";
            echo "<script> window.location.href='showflower.php';</script>";
        }
    }

?>

</body>

</html>