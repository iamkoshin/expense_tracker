<?php include "library/conn.php"?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "library/head.php";?>
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    
                    <div class="col-8 mx-auto">
                        <div class="p-5">
                            
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            </div>
                            
                            <form  action="" method="post">
                                
                                
                                
                                    <div class="form-group">
                                        <label for="fullName">Full Name</label>
                                        <input type="text" name="fullname" id="fullName"  class="form-control" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" id="email" class="form-control" required>
                                        
                                    </div>

                                    <div class="form-group">
                                        <label for="pass">Password </label>
                                        <input type="password" name="password" id="pass" class="form-control" required>
                                    </div>

                                    

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="btn-register">Submit</button>
                                    </div>
                                    
                                
                            </form>
                            <?php
                            if(isset($_POST['btn-register'])){
                                $fname = $_POST['fullname'];
                                $email = $_POST['email'];
                                $pass = $_POST['password'];
                                

                                $insert = mysqli_query($conn, "INSERT INTO users(id, name, email, password) VALUES (null,'$fname','$email','$pass')");
                                echo "<h1 class='btn btn-success'>Registered Success</h1>";
                            }
                            ?>
                            <div class="text-center">
                                <a class="small" href="forgot-password.html">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="login.php">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>