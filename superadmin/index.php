<?php
// superadmin/index.php - MAIN DASHBOARD
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Super Admin Dashboard</title>
  <link rel="stylesheet" href="dashboard-superadmin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <!-- =================== MAIN DASHBOARD SIDEBAR =================== -->
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <i class="fas fa-building"></i> Condo System
    </div>
    <nav class="sidebar-menu">
      <ul>
        <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="users/users.php"><i class="fas fa-users"></i> Users</a></li>
        <li><a href="properties/properties.php"><i class="fas fa-city"></i> Properties</a></li>
        <li><a href="listing-management/listing-management.php"><i class="fas fa-list"></i> Listings</a></li>
        <li><a href="manage-branches/manage-branches.php"><i class="fas fa-wallet"></i> Manage Branches</a></li>
        <li><a href="report-analytics/report-analytics.php"><i class="fas fa-chart-line"></i> Reports</a></li>
        <li><a href="settings/settings.php"><i class="fas fa-cog"></i> Settings</a></li>
      </ul>
    </nav>
  </aside>

  <!-- =================== DASHBOARD CONTENT =================== -->
  <main class="content">
    <h1>Welcome to the Super Admin Dashboard</h1>
    <p>Select a section from the sidebar to view its contents.</p>
    
    <!-- Dashboard Stats -->
    <div class="cards-grid">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Total Users</div>
          <div class="card-icon" style="background-color: var(--primary);">
            <i class="fas fa-users"></i>
          </div>
        </div>
        <div class="card-value">2,847</div>
        <div class="card-change">+3.2% growth</div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">Active Listings</div>
          <div class="card-icon" style="background-color: var(--success);">
            <i class="fas fa-home"></i>
          </div>
        </div>
        <div class="card-value">156</div>
        <div class="card-change">+8 new this week</div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">Total Revenue</div>
          <div class="card-icon" style="background-color: var(--warning);">
            <i class="fas fa-dollar-sign"></i>
          </div>
        </div>
        <div class="card-value">$45,678</div>
        <div class="card-change">+12.5% from last month</div>
      </div>
    </div>
  </main>

  <script src="dashboard-superadmin.js"></script>
</body>
</html>