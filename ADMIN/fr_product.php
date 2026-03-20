<?php include 'con_db.php' ; ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>ADMIN</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php include 'menu_dev.php' ?> 
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="card mb-4 mt-4">
                <div class ="row">
            <div class = "col-sm-4">
                        <div class="alert alert-success h4 text-center " role="alert">
                             เพิ่มข้อมูลสินค้า
                        </div>
                            <div class="card-body">
        
        <form action="insert_product.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
        <label for="productID">รหัสสินค้า:</label>
        <input type="text" class="form-control" id="p_id" name="p_id" placeholder="กรอกรหัสสินค้า" require>
    </div> <br>
      <div class="form-group">
        <label for="lastname">ชื่อสินค้า:</label>
        <input type="text" class="form-control" id="p_name" name="p_name" placeholder="กรอกชื่อสินค้า" required>
      </div><br>
      <div class="form-group">
        <label for="phone">รายละเอียดสินค้า:</label>
        <input type="text" class="form-control" id="detail" name="detail"  placeholder="กรอกรายละเอียดสินค้า" require>
      </div><br>
      <div class="form-group">
      <label for="productType">ประเภทสินค้า:</label>
      <select class="form-control" id="typeID" name="typeID">
      <?php
                $sql = "SELECT * FROM type ORDER BY type_name";
                $hand = mysqli_query($conn,$sql);
                while($row = mysqli_fetch_array($hand) ){ 
            ?>
            <option value="<?=$row['type_id']?>"> <?=$row['type_name']?> </option>
        <?php
            }
            mysqli_close($conn);
        ?>
      </select>
    </div><br>
      <div class="form-group">
        <label for="username">ราคาสินค้า:</label>
        <input type="text" class="form-control" id="price" name="price" placeholder="กรอกราคาสินค้า" required>
      </div><br>
      <div class="form-group">
        <label for="Amount">จำนวนสินค้า:</label>
        <input type="number" class="form-control" id="num" name="num" placeholder="กรอกจำนวนสินค้า" required>
      </div><br>
      <div class="form-group">
      <label for="productImage">รูปภาพ: </label>
      <input type="file" class="form-control-file" id="file1" name="file1">
    </div><br>
      <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
      <input class="btn btn-danger" type="reset" value="Cancel">
    </form>
    </div>
</div>
                            </div>
                        </div>
                    </div>
                </main>
                
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>

        <script>
            function del(mypage){
                var agree=confirm('คุณต้องการยกเลิกใบสั่งซื้อสินค้าหรือไม่ ?');
                    if(agree){
                        window.location=mypage;
                    }
            }
        </script>
                <script>
            function pay(mypage1){
                var agree=confirm('คุณต้องการปรับสถานะการชำระเงินหรือไม่ ?');
                    if(agree){
                        window.location=mypage1;
                    }
            }
        </script>
    </body>
</html>
