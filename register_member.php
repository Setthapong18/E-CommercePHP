<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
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
  <div class="alert alert-primary h4 text-center mb-4 mt-4" role="alert">
        สมัครสมาชิก
    </div>
    <form action="insert_register_member.php" method="post">
        <div class="form-group">
        <label for="firstname">First Name:</label>
        <input type="text" class="form-control" id="firstname" name="firstname" required>
      </div>
      <div class="form-group">
        <label for="lastname">Last Name:</label>
        <input type="text" class="form-control" id="lastname" name="lastname" required>
      </div>
      <div class="form-group">
        <label for="Address">Address: </label>
        <input type="text" class="form-control" id="address" name="address" required>
      </div>
      <div class="form-group">
        <label for="phone">TelePhone:</label>
        <input type="number" class="form-control" id="phone" name="phone" required>
      </div>
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary">Register</button>
      <input class="btn btn-danger" type="reset" value="Cancel">
    </form>
  </div>
</body>
</html>
