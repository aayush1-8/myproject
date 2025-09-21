<?php
session_start();
include './db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> p{ color:red; } </style>
</head>
<body>
<div class="container mt-5">
<?php
  $errorfirst = $errorsecond = $errorthird = "";
  $name = $email = $password = "";

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $name = htmlspecialchars($_POST['name']);
      $email = htmlspecialchars($_POST['email']);
      $password = htmlspecialchars($_POST['password']);
      

      if ($name == '') {
          $errorfirst = 'Name is required';
      }
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $errorsecond = 'Valid Email is mandatory';
      }
      if ($password == '') {
          $errorthird = 'Password is mandatory';
      }


      if ($errorfirst == '' && $errorsecond == '' && $errorthird == '') {
          $sql = "INSERT INTO profile(name,emailaddress,password) VALUES ('$name','$email','$password')";
          $result = $conn->query($sql);
          if ($result === TRUE) {
          header("Location: ./login.php");
          exit();
          }
      }
  }
?>

  <form action="form.php" method="POST">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" type="text" class="form-control" value="<?php echo $name; ?>">
      <p><?php echo $errorfirst; ?></p>
    </div>

    <div class="mb-3">
      <label class="form-label">Email address</label>
      <input name="email" type="text" class="form-control" value="<?php echo $email; ?>">
      <p><?php echo $errorsecond; ?></p>
      <div class="form-text">We'll never share your email with anyone else.</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" type="password" class="form-control">
      <p><?php echo $errorthird; ?></p>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
</body>
</html>