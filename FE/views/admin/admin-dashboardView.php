<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

  <?php include 'nav-admin.php'?>
  <div class="container mt-4">
    <h1>Welcome, Admin!</h1>
    <p>Select a management area:</p>

    <div class="row g-3">
      <div class="col-md-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title">Category Management</h5>
            <p class="card-text">Add, edit or delete categories.</p>
            <a href="manageCategoriesView.php" class="btn btn-primary">Go</a>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title">Product Management</h5>
            <p class="card-text">Manage your products inventory.</p>
            <a href="manageProductView.php" class="btn btn-primary">Go</a>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title">User Management</h5>
            <p class="card-text">View and manage users.</p>
            <a href="manageUsersView.php" class="btn btn-primary">Go</a>
          </div>
        </div>
      </div>
      
      
      <div class="col-md-3">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title">Orders Management</h5>
            <p class="card-text">Track and manage orders.</p>
            <a href="manageOrdersView.php" class="btn btn-primary">Go</a>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
