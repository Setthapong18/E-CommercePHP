<?php
    include 'con_db.php';
    $ids = $_GET['id'];
    $sql = "SELECT * FROM product WHERE pro_id = '$ids'";
    $hand = mysqli_query($conn,$sql);
    $row1 = mysqli_fetch_array($hand);
?>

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
                        <div class="alert alert-primary h4 text-center " role="alert">
                             แก้ไขข้อมูลสินค้า
                        </div>
                            <div class="card-body">
        
        <form action="update_product.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
              <label for="pid">รหัสสินค้า : </label>
              <input type="text" class="form-control" id="pid" name="pid" readonly value = "<?=$row1['pro_id']?>">
            </div>
            <div class="form-group">
              <label for="pname">ชื่อสินค้า : </label>
              <input type="text" class="form-control" id="pname" name="pname" value = "<?=$row1['pro_name']?>">
            </div>
            <div class="form-group">
              <label for="pname">รายละเอียดสินค้า : </label>
              <textarea class = "form-control" name = "detail" id = "detail" > <?=$row1['detail']?> </textarea>
            </div>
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
            <div class="form-group">
              <label for="username">ราคาสินค้า:</label>
              <input type="text" class="form-control" id="price" name="price" value = <?=$row1['price']?> >
            </div><br>
            <div class="form-group">
              <label for="Amount">จำนวนสินค้า:</label>
              <input type="number" class="form-control" id="num" name="num" value = <?=$row1['amount']?>>
            </div><br>
            <img src="../img/<?=$row1['image']?>" width ="175px" ><br>
            <div class="form-group"><br>
              <label for="productImage">รูปภาพ:</label>
              <input type="file" class="form-control-file" id="file1" name="file1">
              <input type="hidden" class="form-control" id="txtimg" name="txtimg" value = <?=$row1['image']?> >
            </div><br>
            <button type="submit" class="btn btn-success">EDIT</button>
            <a href = "show_product.php" class="btn btn-danger" >Cancle</a>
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
    </body>
</html>
