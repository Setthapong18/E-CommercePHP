<?php include 'con_db.php';
    session_start();

    $username = $_POST['username'];
    $password = $_POST['password'];

    //เข้ารหัส SHA512
    //$password = hash('sha512',$password);

    $sql = "SELECT * FROM tb_customer WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($result);
        if($row > 0){
            $_SESSION["cus_username"] = $row ['username'];
            $_SESSION["cus_pass"] = $row ['password'];
            $_SESSION["cus_userid"] = $row ['id'];
            $_SESSION["cus_FirstName"] = $row ['name'];
            $_SESSION["cus_LastName"] = $row ['lastname'];
            $_SESSION["cus_Address"] = $row ['address'];
            $_SESSION["cus_Telephone"] = $row ['telephone'];
            $_SESSION["Error"] = "";
                $show = header("location:sh_product.php");
                $_SESSION['Error'] = "";
        }else{
            $_SESSION["Error"] = "<p> Your username or password is invalid </p>";
            $show = header("location:login.php");
        }
    echo $show;
?>