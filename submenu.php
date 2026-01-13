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
                        <h1 class="h3 mb-0 text-gray-800">Create Sub Menues</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        

                        <div class="col-4">
                            <form  action="" method="post">
                                <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Sub Menu Registration Form</h6>
                                </div>
                                <div class="card-body">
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
                                        <input type="text" name="subname" id="menuname"  class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="menuIcon">Sub Menu Icon </label>
                                        <input type="text" name="icon" id="menuIcon" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="url">Sub Menu Url </label>
                                        <input type="text" name="url" id="url" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="btn-register">Register</button>
                                    </div>
                                    
                                </div>
                            </div>
                            </form>
                            <?php
                            if(isset($_POST['btn-register'])){
                                $mmenu = $_POST['mainmenu'];
                                $mname = $_POST['subname'];
                                $icon = $_POST['icon'];
                                $url = $_POST['url'];
                                $date = date("Y-m-d"); 
                            
                                 $insert = mysqli_query($conn, 
                                    "INSERT INTO submenues (menuID, user_id, subMenuName, menuIcon, menuUrl, regDate)
                                    VALUES ('$mmenu', '$user_id','$mname', '$icon', '$url', '$date')");
                                echo "<h1 class='btn btn-success'>Register Success</h1>";
                            }
                            ?>
                            
                        </div>
                        
                        <div class="col-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Expenses </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Main Menu</th>
                                                    <th>Submenu Name</th>
                                                    <th>Submenu icon</th>
                                                    <th>Submenu Url</th>
                                                    <th>Action</th>                  
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                    if(isset($_POST['btn-edit'])){
                                                    $id = $_POST['id'];
                                                    $mmenu = $_POST['mainmenu'];
                                                    $smname = $_POST['subname'];
                                                    $icon = $_POST['icon'];
                                                    $url = $_POST['url'];
                                                                          
                                                    

                                                    $edit = mysqli_query($conn, "UPDATE submenues SET menuID='$mmenu', subMenuName='$smname', menuIcon='$icon', menuUrl='$url' WHERE submenuID ='$id'");
                                                    echo "<h1 class='btn btn-success'>Updated Success</h1>";
                                                    }
                                                ?>
                                                <?php
                                                if(isset($_GET['idd'])){
                                                    $id = $_GET['idd'];
                                                    $del = mysqli_query($conn, "DELETE FROM submenues WHERE submenuID='$id' ");
                                                    echo "<h1 class='btn btn-danger'>Deleted Successfully</h1>";
                                                }
                                                
                                                ?>
                                                <?php
                                                $result = mysqli_query($conn, "
                                                    SELECT 
                                                    s.submenuID,
                                                    s.subMenuName,
                                                    s.menuIcon,
                                                    s.menuUrl,
                                                    m.menuName AS menu_name
                                                FROM submenues s
                                                JOIN menues m ON s.menuID = m.menuID"
                                                );
                                                while($row = mysqli_fetch_array($result)){?>
                                                <tr>
                                                    <td><?php echo $row['submenuID']; ?></td>
                                                    <td><?php echo $row['menu_name']; ?></td>
                                                    <td><?php echo $row['subMenuName']; ?></td>
                                                    <td><?php echo $row['menuIcon']; ?></td>
                                                    <td><?php echo $row['menuUrl']; ?></td>
                                                    <td>
                                                        <a href="submenu_edit.php?idd=<?php echo $row['submenuID'];?>" class='btn btn-success' > <i class="fa fa-edit"></i></a> 

                                                        <a href="submenu.php?idd=<?php echo $row['submenuID'];?>" onclick="return confirm('Ma hubtaa ina delete garaysid?')"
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