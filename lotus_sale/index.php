<?php 
session_start();
if(isset($_SESSION['username']))
{
  header("Location: mis_report.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - lotusleaf</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: url('assets/img/sale.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.2); /* Transparent */
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      width: 100%;
      max-width: 400px;
      backdrop-filter: blur(10px); /* Glass effect */
      margin: 16px;
    }

    .login-card .form-control {
      border-radius: 8px;
      padding: 12px 15px;
      background: rgba(255,255,255,0.85);
    }

    .login-card .btn-primary {
      border-radius: 8px;
      padding: 10px;
      font-size: 16px;
      background-color: #5D3A00; /* Dark Brown */
      border: none;
    }

    .login-card .btn-primary:hover {
      background-color: #4b2f00; /* Darker on hover */
    }

    .login-card h2 {
      margin-bottom: 30px;
      text-align: center;
      font-weight: 700;
      color: #fff; /* White for better contrast */
    }

    .input-icon {
      position: relative;
    }

    .input-icon i {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-60%);
      color: #aaa;
    }

    .input-icon input {
      padding-left: 50px;
    }

    .alert {
      font-size: 14px;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h2>User Login</h2>

    <!-- Error Alert -->
    <?php if(isset($_GET['error'])): ?>
      <div class="alert alert-danger text-center">
        Please check your username or password.
      </div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
      <div class="mb-3 input-icon"> 
        <input type="text" class="form-control" name="username" placeholder="Username" required>
      </div>

      <div class="mb-3 input-icon">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
        <label class="form-check-label text-white" for="remember">
          Remember Me
        </label>
      </div>

      <button type="submit" class="btn btn-primary w-100">
        Login <i class="fa fa-arrow-right"></i>
      </button>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
