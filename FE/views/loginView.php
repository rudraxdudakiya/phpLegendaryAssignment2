<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body class="bg-light">
  <div id="mainContent" class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 bg-white p-4 rounded shadow">
        <h3>Login</h3>
          <form id="loginForm">
            <input type="email" id="email" class="form-control mb-2" placeholder="Email" required />
            <input type="password" id="password" class="form-control mb-2" placeholder="Password" required />
            <div class="form-check mb-3">
              <input type="checkbox" id="rememberMe" class="form-check-input" />
              <label class="form-check-label" for="rememberMe">Remember Me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>
          <div class="mt-3 text-center">
            <button id="goRegister" class="btn btn-link">Don't have an account? Register here</button>
          </div>
          <div id="msg" class="mt-3"></div>
        </div>
    </div>
  </div>

  <script>
    $('#goRegister').click(function() {
      window.location.href = 'registerView.php'; 
    });
    $(document).ready(function() {
      if(localStorage.getItem('rememberMe') === 'true') {
        $('#email').val(localStorage.getItem('email'));
        $('#rememberMe').prop('checked', true);
      }

      $('#loginForm').submit(function(e) {
        e.preventDefault();
        const email = $('#email').val();
        const password = $('#password').val();
        const remember = $('#rememberMe').is(':checked');

        $.ajax({
          url: '../../BE/auth/login.php', 
          method: 'POST',
          data: { email, password },
          dataType: 'json',
          success: function(res) {
            if(res.success) {
              if(remember) {
                localStorage.setItem('email', email);
                localStorage.setItem('rememberMe', 'true');
              } else {
                localStorage.removeItem('email');
                localStorage.removeItem('rememberMe');
              }
              localStorage.setItem('user_id', res.user_id);


              if(res.role === 'admin'){
                window.location.href = 'admin/admin-dashboardView.php';
              } else {
                window.location.href = 'customer/dashboard.php';
              }
            } else {
              $('#msg').html('<div class="alert alert-danger">' + res.message + '</div>');
            }
          }
        });
      });
    });
  </script>
</body>
</html>
