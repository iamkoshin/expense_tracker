<?php include "library/conn.php";
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['id'];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <?php include "library/head.php";?>

    

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include "library/sidebar.php";?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include "library/navbar.php";?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Create Menues</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        

                        <div class="col-4">
                            <form  action="" method="post">
                                <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Menu Registration Form</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="menuname">Menu Name </label>
                                        <input type="text" name="menuName" id="menuname"  class="form-control" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="menuIcon">Menu Icon </label>
                                        <input type="text" name="menuIcon" id="menuIcon" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="btn-register">Register</button>
                                    </div>
                                    
                                </div>
                            </div>
                            </form>
                            <?php
                            if(isset($_POST['btn-register'])){
                                $mname = $_POST['menuName'];
                                $micon = $_POST['menuIcon'];
                                $date = date("Y-m-d"); 
                            
                                $insert = mysqli_query($conn, "INSERT INTO menues (menuID, user_id, menuName, menuIcon, menuUrl, regDate) VALUES(null, '$user_id','$mname','$micon','#', '$date')");
                                echo "<h1 class='btn btn-success'>Register Success</h1>";
                            }
                            ?>
                            
                        </div>

                        <div class="col-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Menues</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Menu Name</th>
                                                    <th>icon</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                    
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                    if(isset($_POST['btn-edit'])){
                                                    $id = $_POST['id'];
                                                    $mname = $_POST['menuName'];
                                                    $micon = $_POST['menuIcon'];
                                                    
                                                    
                                                    

                                                    $edit = mysqli_query($conn, "UPDATE menues SET menuName='$mname', menuIcon='$micon' WHERE menuID ='$id'");
                                                    echo "<h1 class='btn btn-success'>Updated Success</h1>";
                                                    }
                                                ?>
                                                <?php
                                                if(isset($_GET['idd'])){
                                                    $id = $_GET['idd'];
                                                    $del = mysqli_query($conn, "DELETE FROM menues WHERE menuID='$id' ");
                                                    echo "<h1 class='btn btn-danger'>Deleted Successfully</h1>";
                                                }
                                                
                                                ?>
                                                <?php
                                                $result = mysqli_query($conn, "SELECT * FROM menues");
                                                while($row = mysqli_fetch_array($result)){?>
                                                <tr>
                                                    <td><?php echo $row[0]?> </td>
                                                    <td><?php echo $row[2]?> </td>
                                                    <td><?php echo $row[3]?> </td>
                                                    <td><?php echo $row[5]?> </td>
                                                    
                                                    <td>
                                                        <a href="menu_edit.php?idd=<?php echo $row[0];?>" class='btn btn-success' > <i class="fa fa-edit"></i></a> 

                                                        <a href="menues.php?idd=<?php echo $row[0];?>" onclick="return confirm('Ma hubtaa ina delete garaysid?')"
                                                        class='btn btn-danger' > <i class="fa fa-trash"></i></a>

                                                        
                                                    </td>
                                                </tr>
                                                <?php }
                                                ?>
                                            </tbody>
                                            
                                            
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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