<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 bg-white p-4 rounded shadow">
        <h3 class="mb-4">Register</h3>
        <form id="registerForm">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required minlength="3" />
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" required />
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required minlength="6" />
          </div>
          <div class="mb-3">
            <label for="captcha" class="form-label">Enter Captcha Code</label>
            <input type="text" class="form-control" id="captcha" name="captcha" required />
            <img src="../../BE/auth/captcha.php" alt="captcha">
          </div>
          <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <div class="mt-3 text-center">
            <button id="goLogin" class="btn btn-link">Already have an account? Login here</button>
        </div>
        <div id="message" class="mt-3"></div>
      </div>
    </div>
  </div>

  <script>
    $('#goLogin').click(function() {
        window.location.href = 'loginView.php';
    });
    $('#registerForm').submit(function(e) {
      e.preventDefault();

      const username = $('#username').val().trim();
      const email = $('#email').val().trim();
      const password = $('#password').val();
      const captcha = $('#captcha').val().trim();

      $.ajax({
        url: '../../BE/auth/register.php',  
        method: 'POST',
        dataType: 'json',
        data: { username, email, password,captcha },
        success: function(response) {
          if(response.success) {
            $('#message').html('<div class="alert alert-success">' + response.message + '</div>');
            $('#registerForm')[0].reset();
             setTimeout(function() {
                window.location.href = 'loginView.php';  
             }, 3000);
          } else {
            $('#message').html('<div class="alert alert-danger">' + response.message + '</div>');
          }
        },
        error: function() {
          $('#message').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
        }
      });
    });
  </script>
</body>
</html>
