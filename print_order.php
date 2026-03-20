<?php 
    session_start();
    include 'con_db.php';
    $sql = "SELECT * FROM tb_order WHERE orderID = '" . $_SESSION["order_id"] . "' ";
    $result = mysqli_query($conn,$sql);
    $rs = mysqli_fetch_array($result);
    $total_price = $rs['total_price'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการสั่งซื้อ</title>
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
<div class="container">
  <div class="row">
    <div class="col-md-10">
    <div class="alert alert-success h4 text-center mb-4 mt-4" role="alert">
        การสั่งซื้อเสร็จสมบูรณ์
    </div>
    เลขที่การสั่งซื้อ: <?=$rs['orderID']?> <br>
    เลขที่สมาชิก: <?=$rs['cus_id']?> <br>
    ชื่อ - นามสกุล (ลูกค้า) : <?=$rs['cus_name']?> <br>
    ที่อยู่การจัดส่ง : <?=$rs['address']?> <br>
    เบอร์โทรศัพท์ : <?=$rs['telephone']?> <br>
    <br>
    <div class="card mb-4 mt-4">
        <div class="card-body">
    <table class="table table-striped table-hover">
  <thead>
    <tr>
      <th>รหัสสินค้า</th>
      <th>ชื่อสินค้า</th>
      <th>ราคา</th>
      <th>จำนวน</th>
      <th>ราคารวม</th>
    </tr>
  </thead>
    <?php
        $sql1 = "SELECT * FROM order_detail d,product p WHERE d.pro_id=p.pro_id AND d.orderID = '" . $_SESSION["order_id"] . "' ";
        $result1 = mysqli_query($conn,$sql1);
        while ($row = mysqli_fetch_array($result1)){
    ?>
    <tr>
      <td><?=$row['pro_id']?></td>
      <td><?=$row['pro_name']?></td>
      <td><?=$row['orderPrice']?></td>
      <td><?=$row['orderQTY']?></td>
      <td><?=$row['Total']?></td>
    </tr>
  <?php
    }
  ?>
</table>
    <h6 class= "text-end text-danger">รวมเป็นเงิน: <?=number_format($total_price,2)?> บาท </h6> 
    </div>
    <div class = "text-center">
        *** กรุณาชำระเงินภายใน 2 วัน หลังจากทำการสั่งซื้อ ชำระเงินผ่าน ธนาคาร กสิกรไทย บัญชี เด็กดี มาก เลขที่บัญชี 123-456789 <br><br>
    </div>
    </div>
    <div class = "text-center">
    <a href ="sh_product.php" class="btn btn-success">Back</a>
    <button onclick = "window.print()" class="btn btn-success"> Print </button>
    </div>
    </div>
  </div>
</div>
</body>
</html>