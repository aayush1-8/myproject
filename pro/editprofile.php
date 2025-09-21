<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../form.php');
    exit;
}

include '../db.php';

$email = $_SESSION['email'];
$sql = "SELECT * FROM profile WHERE emailaddress='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$errorfirst = $errorsecond = $errorthird = "";
$name = $user['name'];
$newemail = $user['emailaddress'];
$password = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $newemail = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
   
    if ($name == '') {
        $errorfirst = 'Name is required';
    }
    if (!filter_var($newemail, FILTER_VALIDATE_EMAIL)) {
        $errorsecond = 'Valid Email is mandatory';
    }
    if ($password == '') {
        $errorthird = 'Password is mandatory';
    }

    if ($errorfirst == '' && $errorsecond == '' && $errorthird == '') {
       
        $updateSql = "UPDATE profile SET name='$name', emailaddress='$newemail', password='$password' WHERE emailaddress='" . $_SESSION['email'] . "'";
        $updateResult = $conn->query($updateSql);
        
        if ($updateResult === TRUE) {
            $_SESSION['email'] = $newemail;
            header("Location: profile.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - BookNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> p{ color:red; } </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm rounded-3">
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <a href="profile.php" class="btn btn-success me-3">← Back to Profile</a>
                        
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h4 class="mb-0">Edit Profile</h4><br>
                        <img src="../user.png" alt="profile" width="80" height="80" class="rounded-circle">
                    </div>

                    <form action="editprofile.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input name="name" type="text" class="form-control" value="<?php echo $name; ?>">
                            <p><?php echo $errorfirst; ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input name="email" type="text" class="form-control" value="<?php echo $newemail; ?>">
                            <p><?php echo $errorsecond; ?></p>
                            <div class="form-text">We'll never share your email with anyone else.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input name="password" type="password" class="form-control">
                            <p><?php echo $errorthird; ?></p>
                            <div class="form-text">Enter a new password to update your account.</div>
                        </div>
               
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>