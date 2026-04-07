<?php
$page_title="Edit Flower";
  include "../layout/menu.php";
  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="SELECT * FROM `flowers` where id=$id;";
    $res= $conn->query($sql);
    $commentNum = mysqli_num_rows($res);

    if($res && $commentNum==1){
        $flow= $res->fetch_assoc();
        $title = $flow['title'];
        $image = $flow['image'];
        $cat = $flow['cat_id'];
        $description = $flow['description'];
    }else{
        $_SESSION['flowers']= "<div class='alert alert-danger'>ID is wrong!</div>";
        header("location:showadmin.php");
    }
  }else{
    $_SESSION['flowers']= "<div class='alert alert-danger'>You should take ID!</div>";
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
                    <h3 class="card-title">Edit Flower</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" class="form-control"  value="<?php echo $title ; ?>" name="title" placeholder="Enter First Name">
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
                        <label>Category </label>
                        <select class="custom-select" name="catego">
                            <?php
                                $sql="SELECT * FROM `categories`;";
                                $res= $conn->query($sql);
                                $commentNum = mysqli_num_rows($res);

                                if($res && $commentNum>0){
                                    while($category= $res->fetch_assoc()){
                                        $catid = $category['id'];
                                        $titlecat = $category['title'];
                                        if($cat == $catid ){
                                            echo "<option value=\"$catid\" selected > $titlecat </option>";
                                            continue;
                                        }
                                        echo "<option value=\"$catid\"  > $titlecat </option>";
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
                        <textarea class="form-control" rows="3" placeholder="Enter ..." name="description"><?php echo $description; ?></textarea>
                      </div>
                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" name="edit" class="btn btn-primary">Edit</button>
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

    if(isset($_POST['edit'])){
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
            $image_name="$image";
        }
       
        
        $s = " update flowers set  title='$title',image='$image_name', cat_id='$cat_id' , description='$des' where id=$id";
        $res = mysqli_query($conn,$s);

        if($res){
            $_SESSION['flowers']= "<div class='alert alert-success'>Flower is edited succesfully!</div>";
            echo "<script> window.location.href='showflower.php';</script>";
        }else{
            $_SESSION['flowers']= "<div class='alert alert-danger'>Flower is not edited succesfully!</div>";
            echo "<script> window.location.href='showflower.php';</script>";
        }
    }

?>

</body>

</html>