<?php
    include 'con_db.php';
    $p_id = $_POST['p_id'];
    $p_name = $_POST['p_name'];
    $p_detail = $_POST['detail'];
    $typeID = $_POST['typeID'];
    $price = $_POST['price'];
    $num = $_POST['num'];

    // Check การซ้ำของ ID สินค้า ที่มีในตารางหรือไม่
        $check = "SELECT * FROM product WHERE pro_id = '$p_id' ";
        $hand = mysqli_query($conn,$check);
        $num1 = mysqli_num_rows ($hand);
        if($num1 > 0 ){
            echo "<script> alert('รหัสสินค้านี้มีอยู่ในระบบแล้ว'); </script>";
            echo "<script> window.location = 'fr_product.php'; </script>";
        }

    //อัพโหลดรูปภาพ
    if (is_uploaded_file($_FILES['file1']['tmp_name'])) {
        $new_image_name = 'pro_'.uniqid().".".pathinfo(basename($_FILES['file1']['name']), PATHINFO_EXTENSION);
        $image_upload_path = "../img/".$new_image_name;
        move_uploaded_file($_FILES['file1']['tmp_name'],$image_upload_path);
        } else {
        $new_image_name = "";
    }

    //คำสั่งเพิ่มข้อมูลในตาราง Product
    $sql = "INSERT INTO product (pro_id,pro_name,detail,type_id,price,amount,image) 
        VALUES('$p_id','$p_name','$p_detail','$typeID','$price','$num','$new_image_name') ";
    $result = mysqli_query($conn,$sql);
    if ($result) {
        echo "<script> alert('บันทึกข้อมูลเรียบร้อย'); </script>";
        echo "<script> window.location = 'index.php'; </script>";
    }else{
        echo "<script> alert('ไม่สามารถบันทึกข้อมูลได้'); </script>";
    }
?>