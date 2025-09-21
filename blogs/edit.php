<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
    exit;
}
include '../db.php';

// Check if the 'id' parameter is set to prevent undefined array key warning
if (isset($_GET['id'])) {
    $editid = $_GET['id'];
} else {
    // Redirect to a safe page if no ID is provided
    header('Location: ./index.php');
    exit;
}

$sql = "SELECT * FROM blog WHERE id='$editid'";
$result = $conn->query($sql);
$title = $description = $author = $date = '';
$current_image = '';

if ($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();
    $title = $row['title'];
    $description = $row['description'];
    $author = $row['author'];
    $date = $row['date'];
    $current_image = $row['image']; // Store the current image path
} else {
    // Handle case where no blog post is found with that ID
    header('Location: ./index.php');
    exit;
}

// Initialize all error variables, including imageerror
$titleerror = $deserror = $authorerror = $dateerror = $imageerror = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
    $title = htmlspecialchars($_POST['blogtitle']);
    $description = htmlspecialchars($_POST['blogdescription']);
    $author = htmlspecialchars($_POST['blogauthor']);
    $date = htmlspecialchars($_POST['blogdate']);
    
    // Set default filepath to the current image
    $filepath = $current_image;
    
    // Handle file upload only if a new file is selected
    if (!empty($_FILES["image"]["name"])) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $filepath = "uploads/" . $filename;
        
        // Basic file validation and upload
        if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
            // New file uploaded successfully, now delete the old one
            if (!empty($current_image) && file_exists($current_image)) {
                unlink($current_image);
            }
        } else {
            $imageerror = "Sorry, there was an error uploading your file.";
        }
    }
    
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

    // Update the database only if there are no errors
    if (empty($titleerror) && empty($deserror) && empty($authorerror) && empty($dateerror) && empty($imageerror)) {
        // Corrected SQL query with 'image' field
        $sql2 = "UPDATE blog SET title='$title', description='$description', author='$author', date='$date', image='$filepath' WHERE id='$editid'";
        $result2 = $conn->query($sql2);
        
        if ($result2 === TRUE) {
            header("Location: ./index.php");
            exit();
        } else {
            echo "<p class='text-danger text-center'>Error: " . $conn->error . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Blog Post</title>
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
            <h2 class="card-title text-center mb-4"><strong>Edit Existing Blog Post</strong></h2>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?id=<?php echo htmlspecialchars($editid); ?>" method="POST" enctype="multipart/form-data">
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
              </div>
              <div class="mb-3">
                <label for="blogImage" class="form-label">Blog Image</label>
                <input name="image" type="file" class="form-control" id="blogImage">
                <small class="text-danger"><?php echo $imageerror; ?></small>
              </div>
              <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary btn-md">Save Changes</button>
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