<?php
    session_start();
    include 'con_db.php';
    $cusName=$_POST['cus_name'];
    $cusAddress=$_POST['cus_add'];
    $cusTel=$_POST['cus_tel'];
    $dmonth = date("F");
    $cusID = $_SESSION["cus_userid"];

    $sql = "INSERT INTO tb_order (cus_id,cus_name,address,telephone,total_price,order_status,dateMonth) VALUES ('$cusID','$cusName','$cusAddress','$cusTel','" . $_SESSION["sum_price"] . "','1','$dmonth')";
    mysqli_query($conn,$sql);

    $orderID = mysqli_insert_id($conn);
    $_SESSION["order_id"] = $orderID ; 
        for ($i=0; $i <= (int)$_SESSION["intLine"]; $i++){
            if(($_SESSION["strProductID"][$i]) != ""){
            //ดึงข้อมูลสินค้า
            $sql1 = "SELECT * FROM product WHERE pro_id = '" .$_SESSION["strProductID"][$i] ."' ";
            $result1 = mysqli_query($conn,$sql1);
            $row1 = mysqli_fetch_array($result1);
            $price = $row1['price'];
            $total = $_SESSION["strQty"][$i] * $price;
            
            $sql2 = "INSERT INTO order_detail(orderID,pro_id,orderPrice,orderQTY,Total) VALUES ('$orderID','" . $_SESSION["strProductID"][$i] ."','$price','" . $_SESSION["strQty"][$i] . "','$total')";
                if(mysqli_query($conn,$sql2)){
                    //ตัดสต็อกสินค้า
                    $sql3 = "UPDATE product SET amount = amount - '" . $_SESSION["strQty"][$i] . "' WHERE pro_id = '" . $_SESSION["strProductID"][$i] ."' ";
                    mysqli_query($conn,$sql3);
                    echo "<script> window.location= 'print_order.php' </script>";
                }
            }
        }
    mysqli_close($conn);
    unset($_SESSION["intLine"]);
    unset($_SESSION["strQty"]);
    unset($_SESSION["strProductID"]);
    unset($_SESSION["sum_price"]);
?>