<?php include 'con_db.php';
    session_start();

    $username = $_POST['username'];
    $password = $_POST['password'];

    //เข้ารหัส SHA512
    $password = hash('sha512',$password);

    $sql = "SELECT * FROM tb_admin WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($result);
        if($row > 0){
            $_SESSION["em_username"] = $row ['username'];
            $_SESSION["emp_pass"] = $row ['password'];
            $_SESSION["emp_userid"] = $row ['id'];
            $_SESSION["name"] = $row ['firstname'];
            $_SESSION["LastName"] = $row ['lastname'];
            $_SESSION["Error"] = "";
                $show = header("location:index.php");
                $_SESSION['Error'] = "";
        }else{
            $_SESSION["Error"] = "<p> Your username or password is invalid </p>";
            $show = header("location:login.php");
        }
    echo $show;
?>