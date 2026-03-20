<?php
  session_start();
  include 'con_db.php';

  if(!isset($_SESSION["cus_userid"]))
  {
      $show=header("location:login.php");
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เช็คสถานะคำสั่งซื้อ</title>

    <!-- Bootstrap CSS -->

    <link href="Boostrap/css/bootstrap.min.css" rel="stylesheet">
    <script src="Boostrap/js/bootstrap.bundle.min.js"></script>
<style>
        body{
            background-color:#E0E0F3 ;
        }
</style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
    <div class="alert alert-primary h4 mt-4 text-center" role="alert">
        เช็คสถานะการชำระเงิน
    </div>
    <table class="table table-hover mt-4">
            <tr>
                <th>เลขที่ใบสั่งซื้อ</th>
                <th>ชื่อ-นามสกุล</th>
                <th>ราคารวม</th>
                <th>วันที่สั่งซื้อ</th>
                <th>สถานะการสั่งซื้อ</th>
            </tr>
        <?php
            $sql = "SELECT * FROM tb_order WHERE cus_id = '" .$_SESSION["cus_userid"] ."'";
            $hand = mysqli_query($conn,$sql);
                while($row=mysqli_fetch_array($hand)){
                    $OrderStatus = $row['order_status'];

                
        ?>
            <tr>
                <td><?=$row['orderID']?></td>
                <td><?=$row['cus_name']?></td>
                <td><?=$row['total_price']?></td>
                <td><?=$row['reg_date']?></td>
                <td>
                    <?php if ($OrderStatus == 1){
                        echo "ตรวจสอบการชำระเงิน";
                    } elseif($OrderStatus == 2) {
                        echo "การชำระเงินเสร็จสิ้น";
                    }
                    elseif($OrderStatus == 3) {
                        echo "จัดส่งสินค้าเรียบร้อย";
                    }
                    ?>
                </td>
            </tr>
        <?php
            }
            mysqli_close($conn);
        ?>
        </table>
    </div>
    
</body>
</html>