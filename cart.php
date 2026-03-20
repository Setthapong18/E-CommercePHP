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
    <title> CART </title>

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
    <br><br>
    <div class="container">
        <form action="insert_cart.php" method="post">
            <div class="row">
                <div class="col-md-10">
                <div class="alert alert-primary h4 text-center mb-4 mt-4" role="alert">
                    การสั่งซื้อสินค้า !!!
                </div>
                    <table class = "table table-hover">
                        <tr>
                            <th> ลำดับที่ </th>
                            <th> ชื่อสินค้า </th>
                            <th> ราคา </th>
                            <th> จำนวน </th>
                            <th> ราคารวม </th>
                            <th> เพิ่ม - ลด </th>
                            <th> ลบ</th>
                        </tr>
                    <?php
                        $Total = 0;
                        $sumPrice = 0;
                        $m = 1;
                        $sumTotal = 0 ;

                        if(isset($_SESSION["intLine"])) {   //เช็คว่าแถวเป็นค่าว่างมั๊ย ถ้าไม่เป็นค่าว่างให้ทำงานใน {}
                            for ($i=0; $i <= (int)$_SESSION["intLine"]; $i++){
                                if(($_SESSION["strProductID"][$i]) != ""){
                                $sql1 = "select * from product where pro_id = '".$_SESSION["strProductID"][$i] ."' ";
                                $result1 = mysqli_query($conn,$sql1);
                                $row_pro = mysqli_fetch_array($result1);

                                $_SESSION["price"] = $row_pro['price'];
                                $Total = $_SESSION["strQty"][$i];
                                $sum = $Total * $row_pro['price'];
                                $sumPrice =(float) $sumPrice + $sum;
                                $_SESSION["sum_price"] = $sumPrice;
                                $sumTotal = $sumTotal+ $Total;
                    ?>
                        <tr>
                            <td><?=$m?></td>
                            <td>
                                <img src="img/<?=$row_pro['image']?> " width = "80px" hight = "100px" class = "border">
                                <?=$row_pro ['pro_name']?>
                            </td>
                            <td><?=$row_pro ['price']?></td>
                            <td><?=$_SESSION["strQty"][$i]?></td>
                            <td><?=$sumPrice?></td>
                            <td>
                                <a href = "order.php?id=<?=$row_pro ['pro_id']?>" class="btn btn-outline-info" >+</a>
                                <?php if($_SESSION["strQty"][$i] > 1){?>
                                <a href = "order_del.php?id=<?=$row_pro ['pro_id']?>" class="btn btn-outline-info" >-</a>
                                <?php } ?>
                            </td>
                            <td><a href = "pro_delete.php?Line=<?=$i?>"><img src= "img/delete.png" width = "30"> </a></td>
                        </tr>
                    <?php
                        $m=$m+1;
                        }
                    }
                }
                    ?>
                <tr>
                    <td class = "text-end" colspan = "4">รวมเป็นเงิน</td>
                    <td class = "text-center"><?=$sumPrice?></td>
                    <td>บาท</td>
                </tr>
                    </table>
                    <p class = "text-end">จำนวนสินค้าที่สั่งซื้อ <?=$sumTotal?> </p>
                    <div style = "text-align:right">
                    <a href = "sh_product.php"><button type="button" class="btn btn-outline-success">เลือกสินค้า</button></a> | 
                    <button type="submit" class="btn btn-outline-success">ยืนยันสินค้า</button>
                    </div>
                </div>
            </div>
            <br><br>
            <div class="row">
                <div class="col-md-4">
                <div class="alert alert-primary h5 text-center md-4 " role="alert">
                    ข้อมูลสำหรับการจัดส่งสินค้า !!!
                </div> 
                    ชื่อ - นามสกุล :
                    <textarea class="from-control mt-4 " name="cus_name" rows="1"> <?=$_SESSION["cus_FirstName"]?> <?=$_SESSION["cus_LastName"]?> </textarea>
                    ที่อยู่จัดส่งสินค้า : 
                    <textarea class="from-control mt-4 " name="cus_add" rows="2"> <?=$_SESSION["cus_Address"]?></textarea><br> 
                    เบอร์โทรศัพท์ :
                    <input type="text" name="cus_tel" class= "from-control mt-4 " value = <?=$_SESSION["cus_Telephone"]?> >
                    <br><br><br>
                </div>
            </div> 
        </from>
    </div>
</body>
</html>