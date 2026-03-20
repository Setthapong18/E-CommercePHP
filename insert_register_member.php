<?php include 'con_db.php';

    //รับค่าตัวแปลจาก REGISTER
    $name = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $address = $_POST['address'];
    $telephone = $_POST['phone'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    //เข้ารหัส SHA512
    //$password = hash('sha512',$password);

    //เพิ่มข้อมูลในตาราง MEMBER
    $sql = "INSERT INTO tb_customer (name,lastname,address,telephone,username,password) VALUES ('$name','$lastname','$address','$telephone','$username','$password')";
    $result = mysqli_query($conn,$sql);
        if($result){
            echo "<script> alert('บันทึกข้อมูลสำเร็จ');</script>" ;
            echo "<script> window.location='login.php';</script>" ;
        }else{
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            echo "<script> alert('บันทึกข้อมูลไม่สำเร็จ');</>" ;
        }
mysqli_close($conn);
?>