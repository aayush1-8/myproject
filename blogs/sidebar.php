<?php
// Get user ID from session if available
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'ID not found';

// Determine current page for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<!-- Enhanced Sidebar -->
<div class="sidebar d-flex flex-column collapse d-lg-flex" id="sidebarMenu">
  <div class="brand">
    <a href="<?php echo ($current_dir == 'blogs') ? '../dashboard.php' : '#'; ?>" class="brand-text">
      <i class="fas fa-book brand-icon"></i>
      BookNest
    </a>
  </div>

  <div class="search-box">
    <input class="form-control" type="search" placeholder="Search..." aria-label="Search">
  </div>

  <ul class="nav nav-pills flex-column flex-grow-1">
    <li class="nav-item">
      <a href="<?php echo ($current_dir == 'blogs') ? '../dashboard.php' : './dashboard.php'; ?>" 
         class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" 
         <?php echo ($current_page == 'dashboard.php') ? 'aria-current="page"' : ''; ?>>
        <i class="fas fa-tachometer-alt"></i>
        Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a href="<?php echo ($current_dir == 'blogs') ? './index.php' : './blogs/index.php'; ?>" 
         class="nav-link <?php echo ($current_page == 'index.php' && $current_dir == 'blogs') ? 'active' : ''; ?>">
        <i class="fas fa-blog"></i>
        Blogs
      </a>
    </li>
  </ul>

  <div class="user-profile">
    <div class="d-flex align-items-center">
      <a href="<?php echo ($current_dir == 'blogs') ? '../pro/profile.php' : './pro/profile.php'; ?>">
        <img src="<?php echo ($current_dir == 'blogs') ? '../user.png' : './user.png'; ?>" 
             alt="profile" class="profile-img me-3">
      </a>
      <div class="flex-grow-1 user-info">
        <small class="d-block fw-bold">Administrator</small>
        <small>ID: <?php echo htmlspecialchars($user_id); ?></small>
      </div>
      <a href="<?php echo ($current_dir == 'blogs') ? '../logout.php' : 'logout.php'; ?>" 
         class="btn btn-sm btn-outline-danger">
        <i class="fas fa-sign-out-alt"></i>
      </a>
    </div>
  </div>
</div>

<style>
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
}
</style>