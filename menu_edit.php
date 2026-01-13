<?php 
include "library/conn.php";
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['idd'];
$sooAqri = mysqli_query($conn, "SELECT * FROM menues WHERE menuID = '$id'");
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
                        <h1 class="h3 mb-0 text-gray-800">Edit Menues</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <div class="col-2"></div>

                        <div class="col-8">
                            <form  action="menues.php" method="post">
                                <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Edit Menues Form</h6>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo $kuShub[0]?>" >


                                    <div class="form-group">
                                        <label for="menuname">Menu Name </label>
                                        <input type="text" name="menuName" id="menuname"  class="form-control" value="<?php echo $kuShub[2]?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="menuIcon">Menu Icon </label>
                                        <input type="text" name="menuIcon" id="menuIcon" class="form-control" value="<?php echo $kuShub[3]?>" required>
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