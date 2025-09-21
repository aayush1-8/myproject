<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
    exit;
}
include '../db.php';
$image='';
$imageerror = $titleerror = $deserror = $authorerror = $dateerror = '';
$title = $description = $author = $date = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
    $title = htmlspecialchars($_POST['blogtitle']);
    $description = htmlspecialchars($_POST['blogdescription']);
    $author = htmlspecialchars($_POST['blogauthor']);
    $date = htmlspecialchars($_POST['blogdate']);
    $image= $_FILES['image'];
    $filename = $image['name'];
    $filepath = 'uploads/'. $filename;
    
    // Validation
    if (empty($title)) {
        $titleerror = 'Title is required';
    }
    if (empty($description)) {
        $deserror = 'Description is mandatory';
    }
    if (empty($author)) {
        $authorerror = 'Author is mandatory';
    }
    if (empty($date)) {
        $dateerror = 'Date is mandatory';
    }
    if (empty($filename)){
      $imageerror = 'image is required';
    }


    if (empty($titleerror) && empty($deserror) && empty($authorerror) && empty($dateerror) && empty($imageerror)) {
      if(move_uploaded_file($image['tmp_name'], $filepath)) {
        $sql = "INSERT INTO blog (title, description, author, date, image) VALUES ('$title', '$description', '$author', '$date', '$filepath')";
        $result = $conn->query($sql);
        
        if ($result === TRUE) {
            header("Location: ./index.php");
            exit();
        } else {
            echo "<p class='text-danger text-center'>Error: " . $conn->error . "</p>";
        }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Blog Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
  <?php include './sidebar.php'; ?>
  <div class="flex-grow-1">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
      <div class="container-fluid">
        <button class="btn btn-primary d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
          ☰
        </button>
        <form class="d-none d-md-flex ms-auto me-3">
          <input class="form-control" type="search" placeholder="Search..." aria-label="Search">
        </form>
      </div>
    </nav>

    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card p-4 shadow">
            <h2 class="card-title text-center mb-4">Create New Blog Post</h2>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="blogTitle" class="form-label">Title</label>
                <input name="blogtitle" type="text" class="form-control" id="blogTitle" value="<?php echo htmlspecialchars($title); ?>">
                <small class="text-danger"><?php echo $titleerror; ?></small>
              </div>

              <div class="mb-3">
                <label for="blogDescription" class="form-label">Description</label>
                <textarea name="blogdescription" class="form-control" id="blogDescription" rows="6"><?php echo htmlspecialchars($description); ?></textarea>
                <small class="text-danger"><?php echo $deserror; ?></small>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="blogAuthor" class="form-label">Author</label>
                  <input name="blogauthor" type="text" class="form-control" id="blogAuthor" value="<?php echo htmlspecialchars($author); ?>">
                  <small class="text-danger"><?php echo $authorerror; ?></small>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="blogDate" class="form-label">Date</label>
                  <input name="blogdate" type="date" class="form-control" id="blogDate" value="<?php echo htmlspecialchars($date); ?>">
                  <small class="text-danger"><?php echo $dateerror; ?></small>
                </div>
                <div class="mb-3">
                <label for="blogImage" class="form-label">Blog Image</label>
                <input name="image" type="file" class="form-control" id="blogImage">
                <small class="text-danger"><?php echo $imageerror; ?></small>
              </div>
              
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Submit Post</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </div>
</div>
</body>
</html>
