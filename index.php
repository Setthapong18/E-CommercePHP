<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Product</title>
    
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
    <?php include 'hearder.php'; ?>
    <div class="container mt-4 "style="background-color:#F5E8F7 ; ">
        <div class="row">
            <?php
                include 'con_db.php';
           //คำสั่งแสดงข้อมูล
                $sql = "SELECT * FROM product WHERE amount > 0 ORDER BY pro_id limit 6";
                $hand = mysqli_query($conn,$sql);
                while ($row = mysqli_fetch_array( $hand )){ 
                    $price = $row['price']; 
            ?>
            <div class="col-md-4">
                <div class = "text-center">
                <img src = "img/<?=$row['image'] ?> " width = "200px" hight = "250px" class = "mt-5 p-2 my-2 border"> <br>
                ID: <?=$row['pro_id'] ?><br>
                <h5 class= "text-success"> <?=$row['pro_name'] ?></h5>
                ราคา:<b class= "text-danger"> <?=number_format($price,2)?></b> บาท <br><br>
                <a href = "sh_product_detail.php?id=<?=$row['pro_id']?> " class="btn btn-outline-success " > รายละเอียด </a> 
                </div>
            </div>
        <?php
            }
        ?>
  </div> <!-- END ROW -->
    <br><br><br>
    <?php mysqli_close($conn); ?>
    <div class = "text-center mb-4">
    <a href = "sh_product.php" class="btn btn-info" > แสดงสินค้าทั้งหมด </a>
    </div>
</div><!-- END CONTAINER -->
</body>
</html>