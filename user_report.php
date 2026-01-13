<?php 
include "library/conn.php";
include "library/head.php";

$id = $_GET['idd'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Report</title>

    <style>
        body{
            background: #F2F2F2;

        }

        .container{
            background: white;
            height: 100%;
        }
        .row{
            justify-content: center;
        }
        .topheader{
            text-align: center;
            padding: 25px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="topheader text-center">
                <h2 class="h2">Expense User Report</h2>
            </div>
            <table class="table table-bordered table-sm">
                <tr>
                    <th>ID</th>
                    <th>Fullname</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Date</th>
                </tr>
                <tbody>
                    <?php
                        $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
                        while($row = mysqli_fetch_array($result)){?>
                        <tr>
                            <td><?php echo $row[0]?> </td>
                            <td><?php echo $row[1]?> </td>
                            <td><?php echo $row[2]?> </td>
                            <td><?php echo $row[3]?> </td>
                            <td><?php echo $row[4]?> </td>
                            <?php }
                            ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>