<nav class="navbar navbar-expand-lg navbar-light " style = "background-color : #DBCDE3 ;">
  <div class="container">
    <a class="navbar-brand" href="index.php"> My Shop IS CRAZY </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent" >
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">หน้าหลัก</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="sh_product.php">สินค้า</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            การชำระเงิน
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="check_order.php">เช็คสถานะการสั่งซื้อสินค้า</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Login
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="login.php">Login</a></li>
            <li><a class="dropdown-item" href="register_member.php">Register</a></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="ADMIN/index.php">Admin</a>
        </li>
       <?php
          if(isset($_SESSION["cus_FirstName"])){
       ?>
        <li class="nav-item ">
          <a class="nav-link ">ยินดีต้อนรับคุณ <?=$_SESSION["cus_FirstName"]?> <?=$_SESSION["cus_LastName"]?></a>
        </li>
        <?php
          }
       ?>
      </ul>
    </div>
    
  </div>
</nav>