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
    <div class="container mt-4" >
        <div class="row">
            <?php
                include 'con_db.php';
            //คำสั่งแบ่งหน้าเพจ
            $perpage = 6;
                if (isset($_GET['page'])){
                    $page = $_GET['page'];
                } else {
                    $page = 1;
                }
            $start = ($page -1) * $perpage;

           //คำสั่งแสดงข้อมูล
           $key_word = @$_POST['keyword'];
                if($key_word != ""){
                    $sql = "SELECT * FROM product WHERE pro_id = '$key_word' or pro_name like '%$key_word%' or price <= '$key_word' ORDER BY pro_id limit {$start} , {$perpage}";    
                }else{
                    $sql = "SELECT * FROM product ORDER BY pro_id limit {$start} , {$perpage}";
                }
                $hand = mysqli_query($conn,$sql);
                while ($row = mysqli_fetch_array( $hand )){ 
                    $price = $row['price'];
                    $amount1 = $row['amount'] ;
            ?>
            <div class="col-md-4">
                <div class = "text-center">
                <img src = "img/<?=$row['image'] ?> " width = "200px" hight = "250px" class = "mt-5 p-2 my-2 border"> <br>
                ID: <?=$row['pro_id'] ?><br>
                <h5 class= "text-success"> <?=$row['pro_name'] ?></h5>
                ราคา:<b class= "text-danger"> <?=number_format($price,2)?></b> บาท <br><br>
                <?php
                    if($amount1 <= 0){ ?>
                        <a href = "#" class="btn btn-danger mt-3 disabled" > สินค้าหมด </a>
                <?php }else{ ?>
                        <a href = "sh_product_detail.php?id=<?=$row['pro_id']?> " class="btn btn-outline-success " > รายละเอียด </a>
                <?php  } ?>
                </div>
            </div>
        <?php
            }
        ?>
  </div> <!-- END ROW -->
        <?php
            $sql1 = "SELECT * FROM product";
            $query1 = mysqli_query($conn,$sql1);
            $total_record = mysqli_num_rows($query1);
            $total_page = ceil($total_record / $perpage );
        ?>
    <br><br><br>
    <nav aria-label="Page navigation example mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item"><a class="page-link" href="sh_product.php?page=1">Previous</a></li>
            <?php for ($i=1;$i <= $total_page;$i++) {?>
            <li class="page-item"><a class="page-link" href="sh_product.php?page=<?=$i?> "><?=$i?></a></li>
            <?php } ?>
            <li class="page-item"><a class="page-link" href="sh_product.php?page=<?=$total_page?>">Next</a></li>
        </ul>
    </nav>
    <?php mysqli_close($conn); ?>
</div><!-- END CONTAINER -->
</body>
</html>