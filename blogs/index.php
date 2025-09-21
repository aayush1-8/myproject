<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
    exit;
}
include '../db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BookNest - Blog Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    /* Enhanced Global Styles */
    html, body {
      height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      overflow-x: hidden;
    }

    /* Enhanced Main Content */
    .main-content {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px 0 0 20px;
      overflow-y: auto;
      min-height: 100vh;
      position: relative;
    }

    /* Enhanced Top Navigation */
    .top-navbar {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(0,0,0,0.05);
      padding: 1rem 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .top-navbar .btn-primary {
      background: linear-gradient(45deg, #3498db, #2980b9);
      border: none;
      border-radius: 25px;
      font-size: 1rem;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .top-navbar .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
    }

    .top-navbar .form-control {
      border-radius: 25px;
      border: 1px solid rgba(0,0,0,0.1);
      background: rgba(255,255,255,0.8);
      transition: all 0.3s ease;
    }

    .top-navbar .form-control:focus {
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
      border-color: #3498db;
    }

    /* Enhanced Table Container */
    .table-container {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
      margin: 2rem;
      border: none;
    }

    .table-responsive {
      border-radius: 20px;
      overflow: hidden;
    }

    /* Enhanced Table */
    .table {
      margin: 0;
      border: none;
    }

    .table thead th {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
      color: #ffffff;
      border: none;
      padding: 1.25rem 1rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.875rem;
      position: relative;
    }

    .table tbody td {
      padding: 1rem;
      border: none;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      vertical-align: middle;
      transition: all 0.3s ease;
    }

    .table tbody tr {
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background: linear-gradient(90deg, rgba(52, 152, 219, 0.05) 0%, rgba(255,255,255,1) 100%);
      transform: scale(1.01);
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .table tbody tr:last-child td {
      border-bottom: none;
    }

    /* Enhanced Action Buttons */
    .action-buttons {
      display: flex;
      gap: 0.5rem;
      align-items: center;
    }

    .action-buttons .btn {
      border-radius: 20px;
      padding: 0.5rem 1rem;
      font-size: 0.875rem;
      font-weight: 500;
      border: none;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    .action-buttons .btn-warning {
      background: linear-gradient(45deg, #f39c12, #e67e22);
      color: #ffffff;
    }

    .action-buttons .btn-warning:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
    }

    .action-buttons .btn-danger {
      background: linear-gradient(45deg, #e74c3c, #c0392b);
      color: #ffffff;
    }

    .action-buttons .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
    }

    .action-buttons .btn a {
      color: inherit;
      text-decoration: none;
    }

    /* Enhanced Blog Image */
    .blog-image {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      object-fit: cover;
      border: 3px solid rgba(52, 152, 219, 0.2);
      transition: all 0.3s ease;
    }

    .blog-image:hover {
      transform: scale(1.1);
      border-color: #3498db;
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }

    /* Enhanced Text Truncation */
    .text-truncate-custom {
      max-width: 200px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* Page Header */
    .page-header {
      background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(155, 89, 182, 0.1) 100%);
      padding: 2rem;
      margin: 1.5rem;
      border-radius: 20px;
      border-left: 5px solid #3498db;
    }

    .page-header h1 {
      color: #2c3e50;
      font-weight: 700;
      margin: 0;
      font-size: 2rem;
    }

    .page-header p {
      color: #666;
      margin: 0.5rem 0 0 0;
      font-size: 1.1rem;
    }

    /* Responsive Enhancements */
    @media (max-width: 991.98px) {
      .main-content {
        border-radius: 0;
      }

      .table-container {
        margin: 1rem;
      }

      .page-header {
        margin: 1rem;
        padding: 1.5rem;
      }

      .action-buttons {
        flex-direction: column;
        align-items: stretch;
      }
    }

    /* Animation Classes */
    .fade-in {
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .slide-in {
      animation: slideIn 0.8s ease-out;
    }

    @keyframes slideIn {
      from { transform: translateX(-50px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Include Sidebar -->
  <?php include './sidebar.php'; ?>
  
  <!-- Main content -->
  <div class="main-content flex-grow-1">
    <!-- Top Navbar -->
    <nav class="top-navbar">
      <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between">
          <!-- Sidebar toggle (mobile) -->
          <button class="btn btn-primary d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
            <i class="fas fa-bars"></i>
          </button>

          <a href="./add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Add Blog
          </a>

          <form class="d-none d-md-flex ms-auto">
            <input class="form-control" type="search" placeholder="Search blogs..." aria-label="Search" style="width: 300px;">
          </form>
        </div>
      </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header fade-in">
      <h1><i class="fas fa-blog me-3"></i>Blog Management</h1>
      <p>Manage all your blog posts, edit content, and track performance</p>
    </div>

    <!-- Table Container -->
    <div class="table-container slide-in">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th><i class="fas fa-hashtag me-2"></i>#</th>
              <th><i class="fas fa-heading me-2"></i>Title</th>
              <th><i class="fas fa-align-left me-2"></i>Description</th>
              <th><i class="fas fa-user me-2"></i>Author</th>
              <th><i class="fas fa-calendar me-2"></i>Date</th>
              <th><i class="fas fa-image me-2"></i>Image</th>
              <th><i class="fas fa-cogs me-2"></i>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM blog";
            $result = $conn->query($sql);
            $i = 1;
            while($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><span class="fw-bold text-primary"><?php echo $i ?></span></td>
              <td>
                <div class="text-truncate-custom fw-semibold" title="<?php echo htmlspecialchars($row['title']) ?>">
                  <?php echo htmlspecialchars($row['title']) ?>
                </div>
              </td>
              <td>
                <div class="text-truncate-custom text-muted" title="<?php echo htmlspecialchars($row['description']) ?>">
                  <?php echo htmlspecialchars($row['description']) ?>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="fas fa-user-circle me-2 text-secondary"></i>
                  <span class="fw-medium"><?php echo htmlspecialchars($row['author']) ?></span>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="fas fa-clock me-2 text-secondary"></i>
                  <span><?php echo date('M d, Y', strtotime($row['date'])) ?></span>
                </div>
              </td>
              <td>
                <img src="<?php echo htmlspecialchars($row['image']) ?>" class="blog-image" alt="Blog image">
              </td>
              <td>
                <div class="action-buttons">
                  <button class="btn btn-warning btn-sm">
                    <a href="./edit.php?id=<?=$row['id']?>">
                      <i class="fas fa-edit me-1"></i>Edit
                    </a>
                  </button>
                  <button class="btn btn-danger btn-sm">
                    <a href="./delete.php?id=<?=$row['id']?>" onclick="return confirm('Are you sure you want to delete this blog?')">
                      <i class="fas fa-trash me-1"></i>Delete
                    </a>
                  </button>
                </div>
              </td>
            </tr>
            <?php 
            $i++;
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Enhanced mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
  const sidebarToggle = document.querySelector('[data-bs-target="#sidebarMenu"]');
  const sidebar = document.getElementById('sidebarMenu');
  
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
      sidebar.classList.toggle('show');
    });
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
      if (window.innerWidth < 992) {
        if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
          sidebar.classList.remove('show');
        }
      }
    });
  }
});
</script>

</body>
</html>