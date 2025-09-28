<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Nav</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid justify-content-between">
        <a class="navbar-brand" href="admin-dashboardView.php">Admin Dashboard</a>

        <div class="d-flex mx-auto gap-5">
          <a href="manageProductView.php" class="btn btn-outline-light">Products</a>
          <a href="manageUsersView.php" class="btn btn-outline-light">Users</a>
          <a href="manageOrdersView.php" class="btn btn-outline-light">Orders</a>
        </div>

        <a href="../loginView.php" class="btn btn-danger">Logout</a>
    </div>
    </nav>
</body>