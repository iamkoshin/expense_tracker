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
                                    <h6 class="m-0 font-weight-bold text-primary">Income Source Registration</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="srcName">Source Name </label>
                                        <input type="text" name="srcName" id="srcName"  class="form-control" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="description">Description </label>
                                        <!-- <input type="text" name="menuIcon" id="menuIcon" class="form-control" required> -->
                                        <input type="text" name="description" class="form-control" id="description">
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="btn-register">Register</button>
                                    </div>
                                    
                                </div>
                            </div>
                            </form>
                            <?php
                            if(isset($_POST['btn-register'])){
                                $srcName = $_POST['srcName'];
                                $descr = $_POST['description'];
                                $date = date("Y-m-d"); 
                            
                                $insert = mysqli_query($conn, "INSERT INTO income_source (id, user_id, name, description, created_at) 
                                VALUES(null, '$user_id', '$srcName','$descr', '$date')");
                                echo "<h1 class='btn btn-success'>Register Success</h1>";
                            }
                            ?>
                            
                        </div>
                        <div class="col-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Income Source</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Source Name</th>
                                                    <th>Description</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                    
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                    if(isset($_POST['btn-edit'])){
                                                    $id = $_POST['id'];
                                                    $srcName = $_POST['srcName'];
                                                    $descr = $_POST['description'];
                                                    
                                                    

                                                    $edit = mysqli_query($conn, "UPDATE income_source SET name='$srcName', description='$descr' WHERE id ='$id'");
                                                    echo "<h1 class='btn btn-success'>Updated Success</h1>";
                                                    }
                                                ?>
                                                <?php
                                                if(isset($_GET['idd'])){
                                                    $id = $_GET['idd'];
                                                    $del = mysqli_query($conn, "DELETE FROM income_source WHERE id='$id' ");
                                                    echo "<h1 class='btn btn-danger'>Deleted Successfully</h1>";
                                                }
                                                
                                                ?>
                                                <?php
                                                $result = mysqli_query($conn, "SELECT * FROM income_source");
                                                while($row = mysqli_fetch_array($result)){?>
                                                <tr>
                                                    <td><?php echo $row[0]?> </td>
                                                    <td><?php echo $row[2]?> </td>
                                                    <td><?php echo $row[3]?> </td>
                                                    <td><?php echo $row[4]?> </td>
                                                    <td>
                                                        <a href="income_source_edit.php?idd=<?php echo $row[0];?>" class='btn btn-success' > <i class="fa fa-edit"></i></a> 

                                                        <a href="income_source.php?idd=<?php echo $row[0];?>" onclick="return confirm('Ma hubtaa ina delete garaysid?')"
                                                        class='btn btn-danger' > <i class="fa fa-trash"></i></a>

                                                        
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