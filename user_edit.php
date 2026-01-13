<?php 
include "library/conn.php";
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['idd'];
$sooAqri = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
$kuShub = mysqli_fetch_array($sooAqri);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "library/head.php";?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        
        <?php include "library/sidebar.php";?>
        

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include "library/navbar.php";?>
            
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Create Users</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <div class="col-2"></div>

                        <div class="col-8">
                            <form  action="users2.php" method="post">
                                <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">User Edit Form</h6>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo $kuShub[0]?>" >

                                    <div class="form-group">
                                        <label for="fullName">Fullname </label>
                                        <input type="text" name="fullname" id="fullName"  class="form-control" value="<?php echo $kuShub[1]?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" id="email" class="form-control" value="<?php echo $kuShub[2]?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="pass">Password </label>
                                        <input type="text" name="password" id="pass" class="form-control" value="<?php echo $kuShub[3]?>" required>
                                    </div>

                                    

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="btn-edit">Update</button>
                                    </div>
                                    
                                </div>
                            </div>
                            </form>
                            
                            
                        </div>
                        <div class="col-2"></div>
                    </div>

                    <!-- Content Row -->

                    

                    <!-- Content Row -->
                    
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include "library/footer.php";?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <?php include "library/logout.php";?>

    <!-- Bootstrap core JavaScript-->
    <?php include "library/script.php";?>

</body>

</html>