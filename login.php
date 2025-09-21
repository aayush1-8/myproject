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
  $errorfirst = $errorsecond =  "";
 $email = $password = "";

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $email = htmlspecialchars($_POST['email']);
      $password = htmlspecialchars($_POST['password']);
      

      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $errorfirst = 'Valid Email is mandatory';
      }
      if ($password == '') {
          $errorsecond = 'Password is mandatory';
      }


      if ($errorfirst == '' && $errorsecond == '') {
      $sql = "SELECT * FROM profile WHERE emailaddress='$email' and password='$password'";
      $result = $conn->query($sql);
      $row = $result->fetch_assoc();
    if (isset($row)) {
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['name']; 
    $_SESSION['email'] = $row['emailaddress'];      
    $_SESSION['password'] = $row['password'];
    header("Location: ./dashboard.php");
    exit();
}
      }
  }
?>

  <form action="login.php" method="POST">

    <div class="mb-3">
      <label class="form-label">Email address</label>
      <input name="email" type="text" class="form-control" value="<?php echo $email; ?>">
      <p><?php echo $errorfirst; ?></p>
      <div class="form-text">We'll never share your email with anyone else.</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" type="password" class="form-control">
      <p><?php echo $errorsecond; ?></p>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
</body>
</html>