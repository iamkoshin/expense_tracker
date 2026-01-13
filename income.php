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
                        <h1 class="h3 mb-0 text-gray-800">Income Management</h1>
                        
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        

                        <div class="col-4">
                            <form  action="" method="post">
                                <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Add Income Form</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="amount">Amount</label>
                                        <input type="text" name="amount" id="amount"  class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="source"> Source</label>
                                        <select name="source" id="source" class="form-control" required>
                                            <option value="">-- Select Source --</option>

                                            <?php
                                            
                                            $menus = mysqli_query($conn, "SELECT * FROM income_source");
                                            while ($row = mysqli_fetch_assoc($menus)) {
                                            ?>
                                                <option value="<?php echo $row['id']; ?>">
                                                    <?php echo $row['name']; ?>
                                                </option>
                                            <?php } ?>

                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="note">Note</label>
                                        <input type="text" name="note" id="note"  class="form-control" required>
                                    </div>

                                    

                                    <div class="form-group">
                                        <label for="date">Date</label>
                                        <input type="date" name="date" id="date" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="btn-register">Register</button>
                                    </div>
                                    
                                </div>
                            </div>
                            </form>
                            <?php
                            if(isset($_POST['btn-register'])){
                                $amount = $_POST['amount'];
                                $source = $_POST['source'];
                                $note = $_POST['note'];
                                $date = $_POST['date'];
                            
                                 $insert = mysqli_query($conn, 
                                    "INSERT INTO income (user_id, amount, source_id, note, date)
                                    VALUES ('$user_id', '$amount', '$source', '$note', '$date')");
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
                                                    <th>Source</th>
                                                    <th>Amount</th>
                                                    <th>Note</th>
                                                    <th>Date</th>
                                                    <th>Action</th>                  
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                    if(isset($_POST['btn-edit'])){
                                                    $id = $_POST['id'];
                                                    $amount = $_POST['amount'];
                                                    $source = $_POST['source'];
                                                    $note = $_POST['note'];
                                                    $date = $_POST['date'];
                                                                        
                                                    

                                                    $edit = mysqli_query($conn, "UPDATE income SET amount='$amount', source_id='$source', note='$note', date='$date' WHERE id ='$id'");
                                                    echo "<h1 class='btn btn-success'>Updated Success</h1>";
                                                    }
                                                ?>
                                                <?php
                                                if(isset($_GET['idd'])){
                                                    $id = $_GET['idd'];
                                                    $del = mysqli_query($conn, "DELETE FROM income WHERE id='$id' ");
                                                    echo "<h1 class='btn btn-danger'>Deleted Successfully</h1>";
                                                }
                                                
                                                ?>
                                                <?php
                                                $result = mysqli_query($conn, "
                                                    SELECT 
                                                    i.id,
                                                    i.amount,
                                                    i.note,
                                                    i.date,
                                                    s.name AS source_name
                                                FROM income i
                                                JOIN income_source s ON i.source_id = s.id"
                                                );
                                                while($row = mysqli_fetch_array($result)){?>
                                                <tr>
                                                    <td><?php echo $row['id']; ?></td>
                                                    <td><?php echo $row['source_name']; ?></td>
                                                    <td><?php echo $row['amount']; ?></td>
                                                    <td><?php echo $row['note']; ?></td>
                                                    <td><?php echo $row['date']; ?></td>
                                                    <td>
                                                        <a href="income_edit.php?idd=<?php echo $row['id'];?>" class='btn btn-success' > <i class="fa fa-edit"></i></a> 

                                                        <a href="income.php?idd=<?php echo $row['id'];?>" onclick="return confirm('Ma hubtaa ina delete garaysid?')"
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