<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="Boostrap/css/styles1.css">
    <style>
        body{
            background-color:#E0E0F3 ;
        }
</style>
</head>
<body>
<div class="container">
  <div class="alert alert-dark h4 text-center mb-4 mt-4" role="alert">
        เข้าสู่ระบบ
    </div>
    <form action="login_check_member.php" method="post">
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary">Login</button>
      <a class="btn btn-success" href="register_member.php" role="button">Register</a>
      <?php
        if(isset($_SESSION["ERROR"])){
          session_destroy();
        }else{
            echo "<div class ='text-danger'>";
            echo $_SESSION["Error"];
            echo "</div>";
        }
        $_SESSION['Error'] = "";
      ?>
    </form>
  </div>
    
</body>
</html>