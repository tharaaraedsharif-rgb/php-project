<?php
  include "../config/constents.php"
?>

<!doctype html>
<html lang="en">

<head>
    <title>Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="../build/scss/login/css/style.css">

</head>

<body>
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center mb-5">
                    <h2 class="heading-section">Login</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="login-wrap p-4 p-md-5">
                        <div class="icon d-flex align-items-center justify-content-center">
                            <span class="fa fa-user-o"></span>
                        </div>
                        <h3 class="text-center mb-4">Have an account?</h3>
                        <?php
							if(isset($_SESSION['login_failed'])){
							echo "<h4>".$_SESSION['login_failed']."</h4>";
							unset($_SESSION['login_failed']);
							}
							
							if(isset($_POST['submit'])){
									$username = $_POST['username'];
									$pass = $_POST['password'];

									$sqll = "select * from admins where username='$username' and password='$pass'";
									$res = mysqli_query($conn,$sqll);

									if($res->num_rows>0){
										$_SESSION['login']= $username;
										echo "<script> window.location.href='showadmin.php';</script>";
									}else{
										
										echo "wrong  username or password";
									}
								}

							
						?>
                        <form action="#" method="post" class="login-form">
                            <div class="form-group">
                                <input type="text" class="form-control rounded-left" name="username"
                                    placeholder="Username" required>
                            </div>
                            <div class="form-group d-flex">
                                <input type="password" class="form-control rounded-left" name="password"
                                    placeholder="Password" required>
                            </div>
                            
                            <div class="form-group">
                                <input type="submit" name="submit" value="Login"
                                    class="btn btn-primary rounded submit p-3 px-5">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="../build/scss/login/js/jquery.min.js"></script>
    <script src="../build/scss/login/js/popper.js"></script>
    <script src="../build/scss/login/js/bootstrap.min.js"></script>
    <script src="../build/scss/login/js/main.js"></script>

</body>

</html>