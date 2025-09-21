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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - BookNest</title>
    <style>
        .brown-shadow {
  box-shadow: 0 4px 6px -1px rgba(139, 69, 19, 0.4), 0 2px 4px -1px rgba(139, 69, 19, 0.2);
}
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card brown-shadow rounded-3">
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <a href="../dashboard.php" class="btn btn-success me-3">← Back to Dashboard</a>
                        
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h4 class="mb-0 text-center">MY PROFILE</h4><br>
                        <img src="../user.png" alt="profile" width="120" height="120" class="rounded-circle mb-3">
                        <h5 class="card-title"><?php echo htmlspecialchars($user['name']); ?></h5>
                        <p class="text-muted">Administrator</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-muted">Name</h6>
                                    <p class="card-text"><?php echo htmlspecialchars($user['name']); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-muted">Email Address</h6>
                                    <p class="card-text"><?php echo htmlspecialchars($user['emailaddress']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">User ID</h6>
                            <p class="card-text"><?php echo htmlspecialchars($user['id']); ?></p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-center">
                        <a href="editprofile.php" class="btn btn-primary">Edit Profile</a>
                        <a href="delete.php" class="btn btn-outline-danger">Delete Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>