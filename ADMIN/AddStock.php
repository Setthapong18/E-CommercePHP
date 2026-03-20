<?php
    include 'con_db.php';
    $ids = $_GET['id'];
    $sql = "SELECT * FROM product WHERE pro_id = '$ids'";
    $hand = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($hand);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Stock</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="alert alert-primary mt-4 h3 text-center" role="alert">
  เพิ่มจำนวนสินค้าสต็อก
</div>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          Add Stock
        </div>
        <div class="card-body">
          <form action="UP_Stock.php" method="POST">
            <div class="form-group">
              <label for="pid">รหัสสินค้า : </label>
              <input type="text" class="form-control" id="pid" name="pid" readonly value = "<?=$row['pro_id']?>">
            </div>
            <div class="form-group">
              <label for="pname">ชื่อสินค้า : </label>
              <input type="text" class="form-control" id="pname" name="pname" readonly readonly value = "<?=$row['pro_name']?>">
            </div>
            <div class="form-group">
              <label for="pnum"> เพิ่มจำนวนสินค้า : </label>
              <input type="number" class="form-control" id="pnum" name="pnum" required>
            </div>
            <button type="submit" class="btn btn-success">Add Stock</button>
            <a href = "index.php" class="btn btn-danger" >Cancle</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
