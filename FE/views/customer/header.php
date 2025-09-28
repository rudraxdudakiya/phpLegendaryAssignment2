<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <title>Navbar</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">My Store Dashboard</a>
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarNavAltMarkup"
      aria-controls="navbarNavAltMarkup"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavAltMarkup">
      <div class="navbar-nav align-items-center">
        <button id="productsBtn" class="btn btn-outline-secondary me-3">Products</button>
        <button id="cartBtn" class="btn btn-outline-primary me-3">
          Cart 
        </button>
        <button id="logoutBtn" class="btn btn-danger">Logout</button>
      </div>
    </div>
  </div>
</nav>

<script>
$(function () {
  $('#productsBtn').on('click', function () {
    window.location.href = 'dashboard.php'; 
  });

  $('#cartBtn').on('click', function () {
    window.location.href = 'cart.php'; 
  });

  $('#logoutBtn').on('click', function () {
    $.ajax({
      url: '../../../BE/auth/logout.php',
      method: 'POST',
      dataType: 'json'
    })
      .done(function (res) {
        if (res.success) {
          window.location.href = '../loginView.php'; 
        } else {
          alert('Logout failed: ' + (res.message || 'Unknown error'));
        }
      })
      .fail(function () {
        alert('Network or server error during logout.');
      });
  });
});
</script>
</body>
</html>
