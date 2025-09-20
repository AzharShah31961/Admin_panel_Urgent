<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; }
    .sidebar { min-height: 100vh; background: #343a40; color: #fff; }
    .sidebar a { color: #fff; text-decoration: none; }
    .sidebar .nav-link.active { background: #495057; border-radius: 5px; }
    .content { padding: 20px; margin-top: 70px; }
    @media (max-width: 991px) {
      .sidebar { position: fixed; left: -250px; width: 250px; transition: 0.3s; z-index: 1000; }
      .sidebar.show { left: 0; }
      .content { margin-top: 70px; }
    }
  </style>
</head>
<body>

<!-- Topbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <button class="btn btn-dark d-lg-none me-2" id="menu-toggle"><i class="fa fa-bars"></i></button>
    <a class="navbar-brand" href="#">Admin Panel</a>
    <div class="dropdown ms-auto">
      <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="https://via.placeholder.com/35" alt="" class="rounded-circle me-2">
        <strong>Admin User</strong>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
        <li><a class="dropdown-item" href="#">Update Profile</a></li>
        <li><a class="dropdown-item" href="#">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-lg-2 d-lg-block sidebar p-3 collapse" id="sidebarMenu">
      <h5 class="mb-3">Menu</h5>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php"><i class="fa fa-home me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-toggle="collapse" href="#dropdown1" role="button" aria-expanded="false">
            <i class="fa fa-cog me-2"></i> Settings
          </a>
          <div class="collapse" id="dropdown1">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ms-3">
              <li><a href="#" class="nav-link">General</a></li>
              <li><a href="#" class="nav-link">Security</a></li>
              <li><a href="#" class="nav-link">Notifications</a></li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-toggle="collapse" href="#dropdown2" role="button" aria-expanded="false">
            <i class="fa fa-folder me-2"></i> Customers
          </a>
          <div class="collapse" id="dropdown2">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ms-3">
              <li><a href="customer-details.php" class="nav-link">View Customers</a></li>
            </ul>
          </div>
        </li>

        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-toggle="collapse" href="#dropdown3" role="button" aria-expanded="false">
            <i class="fa fa-folder me-2"></i> Contact
          </a>
          <div class="collapse" id="dropdown3">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ms-3">
              <li><a href="contact.php" class="nav-link">View Contact</a></li>
            </ul>
          </div>
        </li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-lg-10 ms-sm-auto content">
 