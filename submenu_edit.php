<?php 
include "library/conn.php";
$id = $_GET['idd'];
$sooAqri = mysqli_query($conn, "SELECT * FROM submenues WHERE submenuID = '$id'");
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
                        <h1 class="h3 mb-0 text-gray-800">Update Expenses</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <div class="col-2"></div>

                        <div class="col-8">
                            <form  action="submenu.php" method="post">
                                <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Submenu Edit Form</h6>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo $kuShub[0]?>" >


                                    


                                    <div class="form-group">
                                        <label for="mainmenu">Main Menu</label>
                                        <select name="mainmenu" id="mainmenu" class="form-control" required>
                                            <option value="">-- Select Main Menu --</option>

                                            <?php
                                            
                                            $menus = mysqli_query($conn, "SELECT * FROM menues");
                                            while ($row = mysqli_fetch_assoc($menus)) {
                                            ?>
                                                <option value="<?php echo $row['menuID']; ?>">
                                                    <?php echo $row['menuName']; ?>
                                                </option>
                                            <?php } ?>

                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="menuname">SubMenu Name </label>
                                        <input type="text" name="subname" id="menuname"  class="form-control" value="<?php echo $kuShub[3]?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="menuIcon">Sub Menu Icon </label>
                                        <input type="text" name="icon" id="menuIcon" class="form-control" value="<?php echo $kuShub[4]?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="url">Sub Menu Url </label>
                                        <input type="text" name="url" id="url" class="form-control" value="<?php echo $kuShub[5]?>" required>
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