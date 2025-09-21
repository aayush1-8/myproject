<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ./form.php');
    exit;
}
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'ID not found';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BookNest Dashboard</title>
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

    /* Enhanced Sidebar Styles */
    .sidebar {
      width: 280px;
      background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
      box-shadow: 0 0 30px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="80" cy="40" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.04)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
      pointer-events: none;
    }

    .sidebar .brand {
      padding: 1.5rem;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      position: relative;
      z-index: 2;
    }

    .sidebar .brand .brand-text {
      color: #ffffff;
      font-size: 1.5rem;
      font-weight: 700;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .sidebar .brand .brand-icon {
      font-size: 1.8rem;
      background: linear-gradient(45deg, #3498db, #e74c3c);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Enhanced Search */
    .sidebar .search-box {
      padding: 1rem 1.5rem;
      position: relative;
      z-index: 2;
    }

    .sidebar .search-box .form-control {
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      color: #ffffff;
      border-radius: 25px;
      padding: 0.75rem 1rem 0.75rem 2.5rem;
      transition: all 0.3s ease;
    }

    .sidebar .search-box .form-control:focus {
      background: rgba(255,255,255,0.15);
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
      color: #ffffff;
    }

    .sidebar .search-box .form-control::placeholder {
      color: rgba(255,255,255,0.7);
    }

    .sidebar .search-box::before {
      content: '\f002';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      left: 2.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255,255,255,0.7);
      z-index: 3;
    }

    /* Enhanced Navigation */
    .sidebar .nav {
      padding: 1rem 0;
      position: relative;
      z-index: 2;
    }

    .sidebar .nav-link {
      color: rgba(255,255,255,0.8);
      padding: 0.875rem 1.5rem;
      margin: 0.25rem 1rem;
      border-radius: 12px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      position: relative;
      overflow: hidden;
    }

    .sidebar .nav-link::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: linear-gradient(45deg, #3498db, #e74c3c);
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: rgba(255,255,255,0.1);
      color: #ffffff;
      transform: translateX(5px);
    }

    .sidebar .nav-link:hover::before,
    .sidebar .nav-link.active::before {
      transform: scaleY(1);
    }

    .sidebar .nav-link.active {
      background: linear-gradient(45deg, rgba(52, 152, 219, 0.2), rgba(231, 76, 60, 0.2));
    }

    /* Enhanced User Profile Section */
    .sidebar .user-profile {
      position: relative;
      z-index: 2;
      padding: 1.5rem;
      margin-top: auto;
      border-top: 1px solid rgba(255,255,255,0.1);
      background: rgba(0,0,0,0.1);
    }

    .sidebar .user-profile .profile-img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      border: 3px solid rgba(255,255,255,0.2);
      transition: all 0.3s ease;
    }

    .sidebar .user-profile .profile-img:hover {
      border-color: #3498db;
      transform: scale(1.05);
    }

    .sidebar .user-info small {
      color: rgba(255,255,255,0.7);
      line-height: 1.4;
    }

    .sidebar .btn-outline-danger {
      border-color: #e74c3c;
      color: #e74c3c;
      font-size: 0.875rem;
      padding: 0.375rem 0.75rem;
      border-radius: 20px;
      transition: all 0.3s ease;
    }

    .sidebar .btn-outline-danger:hover {
      background: #e74c3c;
      border-color: #e74c3c;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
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
      border-radius: 10px;
      font-size: 1.2rem;
      padding: 0.5rem 0.75rem;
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

    .top-navbar .btn-link {
      color: #666;
      font-size: 1.2rem;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .top-navbar .btn-link:hover {
      background: rgba(52, 152, 219, 0.1);
      color: #3498db;
    }

    /* Enhanced Cards */
    .stat-card {
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      border: none;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(45deg, #3498db, #e74c3c, #f39c12, #27ae60);
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .stat-card .card-body {
      padding: 1.5rem;
    }

    .stat-card h6 {
      color: #666;
      font-weight: 600;
      margin-bottom: 0.5rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.8rem;
    }

    .stat-card h3 {
      color: #2c3e50;
      font-weight: 700;
      margin: 0;
      font-size: 2rem;
    }

    /* Enhanced Table */
    .activity-card {
      background: #ffffff;
      border: none;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    .activity-card .card-header {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-bottom: 1px solid rgba(0,0,0,0.05);
      padding: 1.25rem 1.5rem;
      font-weight: 600;
      color: #2c3e50;
      font-size: 1.1rem;
    }

    .table-hover tbody tr:hover {
      background-color: rgba(52, 152, 219, 0.05);
    }

    .badge {
      padding: 0.5rem 0.75rem;
      border-radius: 20px;
      font-weight: 500;
      font-size: 0.75rem;
    }

    /* Responsive Enhancements */
    @media (max-width: 991.98px) {
      .sidebar {
        position: fixed;
        left: -280px;
        top: 0;
        height: 100vh;
        z-index: 1050;
        transition: left 0.3s ease;
      }
      
      .sidebar.show {
        left: 0;
      }
      
      .main-content {
        border-radius: 0;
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
  <!-- Enhanced Sidebar -->
  <div class="sidebar d-flex flex-column collapse d-lg-flex" id="sidebarMenu">
    <div class="brand">
      <a href="#" class="brand-text">
        <i class="fas fa-book brand-icon"></i>
        BookNest
      </a>
    </div>

    <div class="search-box">
      <input class="form-control" type="search" placeholder="Search..." aria-label="Search">
    </div>

    <ul class="nav nav-pills flex-column flex-grow-1">
      <li class="nav-item">
        <a href="#" class="nav-link active" aria-current="page">
          <i class="fas fa-tachometer-alt"></i>
          Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a href="./blogs/index.php" class="nav-link">
          <i class="fas fa-blog"></i>
          Blogs
        </a>
      </li>
    </ul>

    <div class="user-profile">
      <div class="d-flex align-items-center">
        <a href="./pro/profile.php">
          <img src="./user.png" alt="profile" class="profile-img me-3">
        </a>
        <div class="flex-grow-1 user-info">
          <small class="d-block fw-bold">Administrator</small>
          <small>ID: <?php echo htmlspecialchars($user_id); ?></small>
        </div>
        <a href="logout.php" class="btn btn-sm btn-outline-danger">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Enhanced Main Content -->
  <div class="main-content flex-grow-1">
    <!-- Enhanced Top Navigation -->
    <nav class="top-navbar">
      <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between">
          <button class="btn btn-primary d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
            <i class="fas fa-bars"></i>
          </button>

          <form class="d-none d-md-flex ms-auto me-3">
            <input class="form-control" type="search" placeholder="Search..." aria-label="Search" style="width: 300px;">
          </form>

          <div class="d-flex align-items-center gap-2">
            <button class="btn btn-link">
              <i class="fas fa-bell"></i>
            </button>
            <a href="./pro/profile.php">
              <img src="./user.png" alt="profile" width="35" height="35" class="rounded-circle">
            </a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Enhanced Dashboard Content -->
    <div class="container-fluid p-4">
      <!-- Enhanced Stats Cards -->
      <div class="row g-4 mb-4 fade-in">
        <div class="col-md-3">
          <div class="card stat-card">
            <div class="card-body text-center">
              <h6>Total Users</h6>
              <h3>1,234</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card stat-card">
            <div class="card-body text-center">
              <h6>Blogs</h6>
              <h3>21</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card stat-card">
            <div class="card-body text-center">
              <h6>Revenue Generated</h6>
              <h3>₨ 75,000</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card stat-card">
            <div class="card-body text-center">
              <h6>Reviews</h6>
              <h3>512</h3>
            </div>
          </div>
        </div>
      </div>

      <!-- Enhanced Activity Table -->
      <div class="card activity-card slide-in">
        <div class="card-header d-flex justify-content-center align-items-center">
          <i class="fas fa-chart-line me-2"></i>
          Recent User Activities
        </div>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th><i class="fas fa-user me-2"></i>User</th>
                <th><i class="fas fa-star me-2"></i>Best Blog</th>
                <th><i class="fas fa-calendar me-2"></i>Date</th>
                <th><i class="fas fa-flag me-2"></i>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>John Doe</td>
                <td>Burry OUT</td>
                <td>2025-09-01</td>
                <td><span class="badge bg-success">Completed</span></td>
              </tr>
              <tr>
                <td>Jane Smith</td>
                <td>Networking Basics</td>
                <td>2025-09-03</td>
                <td><span class="badge bg-primary">On Time</span></td>
              </tr>
              <tr>
                <td>Alex</td>
                <td>Data Science</td>
                <td>2025-09-05</td>
                <td><span class="badge bg-warning">Pending</span></td>
              </tr>
            </tbody>
          </table>
        </div>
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