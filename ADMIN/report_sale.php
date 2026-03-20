<?php include 'con_db.php' ; ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>ADMIN</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php include 'menu_dev.php' ?> 
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                    <div class="alert alert-warning h4 text-center mt-4" role="alert">
                        รายงานการสั่งซื้อสินค้า
                    </div>
                            <div class="card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>เลขที่ใบสั่งซื้อ</th>
                                            <th>วันที่สั่งซื้อ</th>
                                            <th>ลูกค้า</th>
                                            <th>ที่อยู่จัดส่งสินค้า</th>
                                            <th>เบอร์โทร</th>
                                            <th>ราคารวมสุทธิ</th>
                                        </tr>
                                    </thead>
                                <?php
                                    $total_sum =0;
                                    $sql = "SELECT * FROM tb_order WHERE order_status = '2' ORDER BY reg_date DESC";
                                    $result = mysqli_query($conn,$sql);
                                        while ($row=mysqli_fetch_array($result)){
                                    $total_sum = $total_sum + $row['total_price']
                                ?>
                                        <tr>
                                            <td><?=$row['orderID']?></td>
                                            <td><?=$row['reg_date']?></td>
                                            <td><?=$row['cus_name']?></td>
                                            <td><?=$row['address']?></td>
                                            <td><?=$row['telephone']?></td>
                                            <td><?=$row['total_price']?></td>
                                        </tr> 
                                <?php
                                    }
                                    mysqli_close($conn);
                                ?>
                                </table>
                                <div class = "text-end "> <b>
                                    รวมเป็นเงินทั้งหมด <?=number_format($total_sum,2)?> บาท </b>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
                
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>
