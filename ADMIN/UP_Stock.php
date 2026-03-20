<?php
    include 'con_db.php';
    $ids = $_POST['pid'];
    $num = $_POST['pnum'];

    $sql = "UPDATE product SET amount = amount + $num WHERE pro_id = '$ids' ";
    $result = mysqli_query($conn,$sql);
    if($result){
        echo "<script> alert ('อัพเดตจำนวนสินค้าเสร็จเรียบร้อยแล้ว'); </script>";
        echo "<script> window.location = 'index.php'; </script>";
    }else{
        echo "<script> alert ('ไม่สามารถอัพเดตจำนวนสินค้าได้') </script>";
    }
    mysqli_close($conn);
?>