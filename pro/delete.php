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

$errorconfirm = "";
$confirmpassword = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $confirmpassword = htmlspecialchars($_POST['confirmpassword']);
    
    if ($confirmpassword == '') {
        $errorconfirm = 'Password confirmation is required';
    } else if ($confirmpassword != $user['password']) {
        $errorconfirm = 'Password does not match';
    }

    if ($errorconfirm == '') {
        $deleteSql = "DELETE FROM profile WHERE emailaddress='$email'";
        $deleteResult = $conn->query($deleteSql);
        
        if ($deleteResult === TRUE) {
            session_unset();
            session_destroy();
            header("Location: ../form.php");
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
    <title>Delete Account - BookNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> p{ color:red; } </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm rounded-3 border-danger">
                <div class="card-header bg-white border-danger">
                    <div class="d-flex align-items-center">
                        <a href="profile.php" class="btn btn-outline-secondary me-3">← Back to Profile</a>
                        <h4 class="mb-0 text-danger">Delete Account</h4>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <img src="../user.png" alt="profile" width="80" height="80" class="rounded-circle mb-3">
                        <h5><?php echo htmlspecialchars($user['name']); ?></h5>
                    </div>

                    <div class="alert alert-danger">
                        <strong>Warning!</strong> This action cannot be undone. Your account and all associated data will be permanently deleted.
                    </div>

                    <form action="delete.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Confirm your password to delete account</label>
                            <input name="confirmpassword" type="password" class="form-control" placeholder="Enter your current password">
                            <p><?php echo $errorconfirm; ?></p>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">Delete My Account</button>
                            <a href="profile.php" class="btn btn-outline-secondary">Cancel</a>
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